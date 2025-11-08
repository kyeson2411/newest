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
    SELECT j.*, 
           c.name as category_name,
           ep.company_name, ep.company_description, ep.company_website, 
           ep.company_size, ep.industry, ep.logo_path,
           (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as total_applications
    FROM jobs j
    JOIN employer_profiles ep ON j.employer_id = ep.id
    LEFT JOIN categories c ON j.category_id = c.id
    WHERE j.id = ?
";
$job = $db->query($job_query, [$job_id])->fetch();

if (!$job) {
    redirect('browse-jobs.php');
}

// Get job skills
$job_skills_query = "
    SELECT js.*, s.name as skill_name, s.category,
           aps.proficiency_level as applicant_proficiency
    FROM job_skills js
    JOIN skills s ON js.skill_id = s.id
    LEFT JOIN applicant_skills aps ON js.skill_id = aps.skill_id AND aps.applicant_id = ?
    WHERE js.job_id = ?
";
$job_skills = $db->query($job_skills_query, [$profile['id'], $job_id])->fetchAll();

// Check if already applied
$applied_stmt = $db->query("SELECT * FROM applications WHERE job_id = ? AND applicant_id = ?", [$job_id, $profile['id']]);
$already_applied = $applied_stmt->fetch();

// Check if applicant already has an accepted job offer
$accepted_check = $db->query("SELECT a.*, j.title as job_title, ep.company_name 
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN employer_profiles ep ON j.employer_id = ep.id
    WHERE a.applicant_id = ? AND a.status = 'accepted'
    LIMIT 1", [$profile['id']])->fetch();

// Check if saved
$saved_stmt = $db->query("SELECT * FROM saved_jobs WHERE job_id = ? AND applicant_id = ?", [$job_id, $profile['id']]);
$is_saved = $saved_stmt->fetch();

// Calculate match
$matched_skills = array_filter($job_skills, function($skill) {
    return $skill['applicant_proficiency'] !== null;
});
$match_percentage = count($job_skills) > 0 ? round((count($matched_skills) / count($job_skills)) * 100) : 0;

// Increment view count
$db->query("UPDATE jobs SET views_count = views_count + 1 WHERE id = ?", [$job_id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($job['title']); ?> - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/applicant_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-5xl mx-auto">
            <!-- Back Button -->
            <a href="browse-jobs.php" class="inline-block mb-6 text-indigo-600 hover:underline">
                <i class="fas fa-arrow-left"></i> Back to Jobs
            </a>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-md p-8">
                        <!-- Job Header -->
                        <div class="mb-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h1 class="text-3xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($job['title']); ?></h1>
                                    <p class="text-xl text-indigo-600 font-semibold mb-3"><?php echo htmlspecialchars($job['company_name']); ?></p>
                                </div>
                                <?php if ($match_percentage > 0): ?>
                                    <div class="text-center">
                                        <div class="w-20 h-20 rounded-full border-4 flex items-center justify-center <?php 
                                            echo $match_percentage >= 70 ? 'border-green-500 bg-green-50' : 
                                                ($match_percentage >= 40 ? 'border-yellow-500 bg-yellow-50' : 'border-gray-400 bg-gray-50');
                                        ?>">
                                            <span class="text-2xl font-bold <?php 
                                                echo $match_percentage >= 70 ? 'text-green-700' : 
                                                    ($match_percentage >= 40 ? 'text-yellow-700' : 'text-gray-700');
                                            ?>"><?php echo $match_percentage; ?>%</span>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-1">Match</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="flex flex-wrap gap-4 text-gray-600 mb-4">
                                <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                                <span><i class="fas fa-briefcase"></i> <?php echo ucfirst(str_replace('-', ' ', $job['employment_type'])); ?></span>
                                <span><i class="fas fa-signal"></i> <?php echo ucfirst($job['experience_level']); ?></span>
                                <span><i class="fas fa-home"></i> <?php echo ucfirst($job['remote_option']); ?></span>
                                <span><i class="fas fa-eye"></i> <?php echo $job['views_count']; ?> views</span>
                                <span><i class="fas fa-users"></i> <?php echo $job['total_applications']; ?> applicants</span>
                            </div>

                            <?php if ($job['salary_min'] || $job['salary_max']): ?>
                                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4">
                                    <p class="text-green-800 font-bold text-lg">
                                        💰 <?php echo formatSalary($job['salary_min'], $job['salary_max']); ?> per year
                                    </p>
                                </div>
                            <?php endif; ?>

                            <!-- No Resume Warning -->
                            <?php if (!$already_applied && !$profile['resume_path']): ?>
                                <div class="mb-3 p-4 bg-amber-50 border-l-4 border-amber-500">
                                    <p class="text-amber-800 font-semibold text-sm">
                                        <i class="fas fa-exclamation-triangle"></i> Resume Required
                                    </p>
                                    <p class="text-amber-700 text-xs mt-1">
                                        You need to upload a resume to apply. You can add it to your 
                                        <a href="profile.php" class="underline font-semibold">profile</a> or upload during application.
                                    </p>
                                </div>
                            <?php endif; ?>

                            <?php if ($accepted_check): ?>
                                <div class="mb-4 p-4 bg-orange-50 border-l-4 border-orange-500">
                                    <p class="text-sm font-semibold text-orange-800 mb-1">
                                        <i class="fas fa-exclamation-triangle"></i> Cannot Apply
                                    </p>
                                    <p class="text-sm text-orange-700">
                                        You cannot apply to new jobs because you have already been accepted for <strong><?php echo htmlspecialchars($accepted_check['job_title']); ?></strong> at <?php echo htmlspecialchars($accepted_check['company_name']); ?>. Please complete your onboarding process first.
                                    </p>
                                </div>
                            <?php endif; ?>

                            <div class="flex gap-3">
                                <?php if ($accepted_check): ?>
                                    <button disabled class="flex-1 bg-gray-400 text-white py-3 rounded-lg font-semibold cursor-not-allowed">
                                        <i class="fas fa-ban"></i> Applications Closed
                                    </button>
                                <?php elseif ($already_applied): ?>
                                    <button disabled class="flex-1 bg-gray-400 text-white py-3 rounded-lg font-semibold cursor-not-allowed">
                                        <i class="fas fa-check"></i> Already Applied
                                    </button>
                                <?php else: ?>
                                    <a href="apply-job.php?id=<?php echo $job_id; ?>" 
                                       class="flex-1 bg-indigo-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                                        <i class="fas fa-paper-plane"></i> Apply Now
                                    </a>
                                <?php endif; ?>
                                
                                <button onclick="<?php echo $is_saved ? 'unsaveJob()' : 'saveJob()'; ?>" 
                                        class="px-6 py-3 border-2 <?php echo $is_saved ? 'border-indigo-500 text-indigo-600' : 'border-gray-300 text-gray-600'; ?> rounded-lg hover:border-indigo-500 hover:text-indigo-600 transition">
                                    <i class="fas fa-bookmark"></i> <?php echo $is_saved ? 'Saved' : 'Save'; ?>
                                </button>
                            </div>
                        </div>

                        <!-- Job Description -->
                        <div class="mb-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-3 border-b pb-2">
                                <i class="fas fa-info-circle text-indigo-600"></i> Job Description
                            </h2>
                            <p class="text-gray-700 whitespace-pre-line"><?php echo htmlspecialchars($job['description']); ?></p>
                        </div>

                        <?php if ($job['responsibilities']): ?>
                            <div class="mb-6">
                                <h2 class="text-xl font-bold text-gray-800 mb-3 border-b pb-2">
                                    <i class="fas fa-tasks text-indigo-600"></i> Responsibilities
                                </h2>
                                <p class="text-gray-700 whitespace-pre-line"><?php echo htmlspecialchars($job['responsibilities']); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if ($job['requirements']): ?>
                            <div class="mb-6">
                                <h2 class="text-xl font-bold text-gray-800 mb-3 border-b pb-2">
                                    <i class="fas fa-clipboard-list text-indigo-600"></i> Requirements
                                </h2>
                                <p class="text-gray-700 whitespace-pre-line"><?php echo htmlspecialchars($job['requirements']); ?></p>
                            </div>
                        <?php endif; ?>

                        <!-- Required Skills -->
                        <div class="mb-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-3 border-b pb-2">
                                <i class="fas fa-code text-indigo-600"></i> Required Skills
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <?php foreach ($job_skills as $skill): ?>
                                    <div class="flex items-center justify-between p-3 rounded-lg <?php 
                                        echo $skill['applicant_proficiency'] ? 'bg-green-50 border border-green-200' : 'bg-gray-50 border border-gray-200';
                                    ?>">
                                        <div class="flex items-center gap-2">
                                            <?php if ($skill['applicant_proficiency']): ?>
                                                <i class="fas fa-check-circle text-green-600"></i>
                                            <?php else: ?>
                                                <i class="fas fa-times-circle text-gray-400"></i>
                                            <?php endif; ?>
                                            <span class="font-semibold <?php echo $skill['applicant_proficiency'] ? 'text-green-800' : 'text-gray-700'; ?>">
                                                <?php echo htmlspecialchars($skill['skill_name']); ?>
                                            </span>
                                            <?php if ($skill['is_required']): ?>
                                                <span class="text-xs px-2 py-1 bg-red-100 text-red-700 rounded">Required</span>
                                            <?php endif; ?>
                                        </div>
                                        <span class="text-xs text-gray-600">
                                            Min: <?php echo ucfirst($skill['minimum_proficiency']); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <?php if ($job['benefits']): ?>
                            <div class="mb-6">
                                <h2 class="text-xl font-bold text-gray-800 mb-3 border-b pb-2">
                                    <i class="fas fa-gift text-indigo-600"></i> Benefits
                                </h2>
                                <p class="text-gray-700 whitespace-pre-line"><?php echo htmlspecialchars($job['benefits']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-md p-6 sticky top-4">
                        <!-- Company Info -->
                        <h3 class="font-bold text-gray-800 mb-4">
                            <i class="fas fa-building text-indigo-600"></i> About Company
                        </h3>
                        
                        <div class="mb-4">
                            <p class="font-semibold text-lg text-gray-800 mb-2"><?php echo htmlspecialchars($job['company_name']); ?></p>
                            <?php if ($job['company_description']): ?>
                                <p class="text-gray-600 text-sm mb-3"><?php echo htmlspecialchars($job['company_description']); ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="space-y-2 text-sm text-gray-600 mb-4">
                            <?php if ($job['industry']): ?>
                                <p><i class="fas fa-industry w-5"></i> <?php echo htmlspecialchars($job['industry']); ?></p>
                            <?php endif; ?>
                            <?php if ($job['company_size']): ?>
                                <p><i class="fas fa-users w-5"></i> <?php echo $job['company_size']; ?> employees</p>
                            <?php endif; ?>
                            <?php if ($job['company_website']): ?>
                                <p><i class="fas fa-globe w-5"></i> <a href="<?php echo htmlspecialchars($job['company_website']); ?>" target="_blank" class="text-indigo-600 hover:underline">Website</a></p>
                            <?php endif; ?>
                        </div>

                        <!-- Job Details -->
                        <h3 class="font-bold text-gray-800 mb-3 mt-6 pt-6 border-t">
                            <i class="fas fa-info-circle text-indigo-600"></i> Job Details
                        </h3>
                        
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Posted:</span>
                                <span class="font-semibold text-gray-800"><?php echo timeAgo($job['created_at']); ?></span>
                            </div>
                            <?php if ($job['application_deadline']): ?>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Deadline:</span>
                                    <span class="font-semibold text-gray-800"><?php echo formatDate($job['application_deadline']); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Positions:</span>
                                <span class="font-semibold text-gray-800"><?php echo $job['positions_available']; ?></span>
                            </div>
                            <?php if ($job['category_name']): ?>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Category:</span>
                                    <span class="font-semibold text-gray-800"><?php echo $job['category_name']; ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Apply Button (Sticky) -->
                        <?php if ($accepted_check): ?>
                            <button disabled class="block w-full bg-gray-400 text-white py-3 rounded-lg font-semibold cursor-not-allowed mt-6">
                                <i class="fas fa-ban"></i> Applications Closed
                            </button>
                        <?php elseif (!$already_applied): ?>
                            <a href="apply-job.php?id=<?php echo $job_id; ?>" 
                               class="block w-full bg-indigo-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-indigo-700 transition mt-6">
                                <i class="fas fa-paper-plane"></i> Apply Now
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function saveJob() {
            fetch('<?php echo BASE_URL; ?>/api/save-job.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({job_id: <?php echo $job_id; ?>})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Job saved successfully!');
                    location.reload();
                } else {
                    alert(data.message || 'Failed to save job');
                }
            });
        }

        function unsaveJob() {
            fetch('<?php echo BASE_URL; ?>/api/unsave-job.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({job_id: <?php echo $job_id; ?>})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Job removed from saved!');
                    location.reload();
                } else {
                    alert(data.message || 'Failed to unsave job');
                }
            });
        }
    </script>
</body>
</html>
