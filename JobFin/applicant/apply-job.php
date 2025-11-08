<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireApplicant();

$db = new Database();
$user_id = getUserId();
$job_id = $_GET['id'] ?? 0;

// Get applicant profile
$stmt = $db->query("SELECT * FROM applicant_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

// Get job details
$job_query = "
    SELECT j.*, ep.company_name
    FROM jobs j
    JOIN employer_profiles ep ON j.employer_id = ep.id
    WHERE j.id = ? AND j.status = 'active'
";
$job = $db->query($job_query, [$job_id])->fetch();

if (!$job) {
    redirect('browse-jobs.php');
}

// Check if already applied
$applied_stmt = $db->query("SELECT * FROM applications WHERE job_id = ? AND applicant_id = ?", [$job_id, $profile['id']]);
if ($applied_stmt->fetch()) {
    redirect('view-job.php?id=' . $job_id);
}

// Check if applicant already has an accepted job offer
$accepted_check = $db->query("SELECT a.*, j.title as job_title, ep.company_name 
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN employer_profiles ep ON j.employer_id = ep.id
    WHERE a.applicant_id = ? AND a.status = 'accepted'
    LIMIT 1", [$profile['id']])->fetch();

if ($accepted_check) {
    $_SESSION['error_message'] = 'You cannot apply to new jobs because you have already been accepted for the position of "' . $accepted_check['job_title'] . '" at ' . $accepted_check['company_name'] . '. Please complete your onboarding process first.';
    redirect('my-applications.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cover_letter = sanitizeInput($_POST['cover_letter']);
    $use_profile_resume = isset($_POST['use_profile_resume']);
    
    $resume_path = '';
    
    // Handle resume upload
    if (!$use_profile_resume && isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $upload_result = uploadFile($_FILES['resume'], 'resumes', ['pdf', 'doc', 'docx']);
        if ($upload_result['success']) {
            $resume_path = 'resumes/' . $upload_result['filename'];
        } else {
            $error = $upload_result['message'];
        }
    } elseif ($use_profile_resume && $profile['resume_path']) {
        $resume_path = $profile['resume_path'];
    }
    
    // Validate that a resume is provided
    if (empty($resume_path)) {
        $error = 'Resume is required. Please upload a resume or use your profile resume.';
    }
    
    if (empty($error)) {
        // Submit application
        $stmt = $db->query(
            "INSERT INTO applications (job_id, applicant_id, cover_letter, resume_path, status) VALUES (?, ?, ?, ?, 'pending')",
            [$job_id, $profile['id'], $cover_letter, $resume_path]
        );
        
        if ($stmt) {
            // Create notification for employer
            $employer_query = "SELECT ep.user_id FROM jobs j JOIN employer_profiles ep ON j.employer_id = ep.id WHERE j.id = ?";
            $employer = $db->query($employer_query, [$job_id])->fetch();
            
            if ($employer) {
                $db->query(
                    "INSERT INTO notifications (user_id, type, title, message, link) VALUES (?, 'application', ?, ?, ?)",
                    [
                        $employer['user_id'],
                        'New Application Received',
                        $profile['first_name'] . ' ' . $profile['last_name'] . ' applied for ' . $job['title'],
                        BASE_URL . '/employer/view-application.php?id=' . $db->lastInsertId()
                    ]
                );
            }
            
            $success = 'Application submitted successfully!';
            header("Location: my-applications.php");
            exit();
        } else {
            $error = 'Failed to submit application. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for <?php echo htmlspecialchars($job['title']); ?> - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/applicant_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <a href="view-job.php?id=<?php echo $job_id; ?>" class="inline-block mb-4 text-indigo-600 hover:underline">
                    <i class="fas fa-arrow-left"></i> Back to Job Details
                </a>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Apply for Position</h1>
                <p class="text-xl text-gray-600"><?php echo htmlspecialchars($job['title']); ?> at <?php echo htmlspecialchars($job['company_name']); ?></p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                    <p class="text-red-700"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data" class="bg-white rounded-xl shadow-md p-8">
                <!-- Applicant Info Summary -->
                <div class="mb-8 p-4 bg-indigo-50 rounded-lg">
                    <h3 class="font-bold text-gray-800 mb-2">Your Information</h3>
                    <p class="text-gray-700">
                        <strong>Name:</strong> <?php echo htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']); ?>
                    </p>
                    <?php if (isset($_SESSION['email'])): ?>
                        <p class="text-gray-700">
                            <strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($profile['phone']): ?>
                        <p class="text-gray-700">
                            <strong>Phone:</strong> <?php echo htmlspecialchars($profile['phone']); ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($profile['location']): ?>
                        <p class="text-gray-700">
                            <strong>Location:</strong> <?php echo htmlspecialchars($profile['location']); ?>
                        </p>
                    <?php endif; ?>
                    <a href="profile.php" class="text-indigo-600 hover:underline text-sm mt-2 inline-block">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                </div>

                <!-- Cover Letter -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-file-alt"></i> Cover Letter *
                    </label>
                    <textarea name="cover_letter" rows="10" required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                              placeholder="Tell the employer why you're a great fit for this position..."><?php echo isset($_POST['cover_letter']) ? htmlspecialchars($_POST['cover_letter']) : ''; ?></textarea>
                    <p class="text-sm text-gray-500 mt-1">Tip: Highlight your relevant skills and experience that match the job requirements.</p>
                </div>

                <!-- Resume Upload -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-file-pdf"></i> Resume/CV * <span class="text-red-600">(Required)</span>
                    </label>
                    
                    <?php if ($profile['resume_path']): ?>
                        <div class="mb-3">
                            <label class="flex items-center p-4 border-2 border-indigo-500 bg-indigo-50 rounded-lg cursor-pointer">
                                <input type="checkbox" name="use_profile_resume" value="1" checked class="mr-3 w-5 h-5">
                                <div>
                                    <p class="font-semibold text-gray-800">Use my profile resume</p>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-file-pdf text-red-500"></i> <?php echo basename($profile['resume_path']); ?>
                                    </p>
                                </div>
                            </label>
                        </div>
                        <p class="text-center text-gray-600 mb-2">- OR -</p>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-500 transition">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                            <p class="text-gray-600 mb-2">Upload a different resume for this application</p>
                            <input type="file" name="resume" accept=".pdf,.doc,.docx" 
                                   class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="text-xs text-gray-500 mt-2">Accepted formats: PDF, DOC, DOCX (Max 5MB)</p>
                        </div>
                    <?php else: ?>
                        <!-- No profile resume - must upload -->
                        <div class="mb-3 p-4 bg-red-50 border-l-4 border-red-500">
                            <p class="text-red-700 font-semibold">
                                <i class="fas fa-exclamation-triangle"></i> You must upload a resume to apply for this job.
                            </p>
                            <p class="text-sm text-red-600 mt-1">
                                You don't have a resume in your profile. Please upload one below or 
                                <a href="profile.php" class="underline font-semibold">add one to your profile</a> first.
                            </p>
                        </div>
                        <div class="border-2 border-dashed border-red-300 rounded-lg p-6 text-center hover:border-red-500 transition">
                            <i class="fas fa-cloud-upload-alt text-4xl text-red-400 mb-3"></i>
                            <p class="text-gray-700 font-semibold mb-2">Upload your resume *</p>
                            <input type="file" name="resume" accept=".pdf,.doc,.docx" required
                                   class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                            <p class="text-xs text-gray-500 mt-2">Accepted formats: PDF, DOC, DOCX (Max 5MB)</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Additional Notes -->
                <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-500">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Note:</strong> Make sure your profile is complete with all relevant information. 
                        Employers will review your profile along with this application.
                    </p>
                </div>

                <!-- Submit Buttons -->
                <div class="flex gap-4">
                    <button type="submit"
                            class="flex-1 bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                        <i class="fas fa-paper-plane"></i> Submit Application
                    </button>
                    <a href="view-job.php?id=<?php echo $job_id; ?>"
                       class="px-8 py-3 bg-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-400 transition text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
