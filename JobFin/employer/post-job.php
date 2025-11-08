<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireEmployer();

$db = new Database();
$user_id = getUserId();

// Get employer profile
$stmt = $db->query("SELECT * FROM employer_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

// Get categories
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Get all skills
$skills = $db->query("SELECT * FROM skills ORDER BY category, name")->fetchAll();
$skills_by_category = [];
foreach ($skills as $skill) {
    $skills_by_category[$skill['category']][] = $skill;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $category_id = $_POST['category_id'];
    $description = sanitizeInput($_POST['description']);
    $requirements = sanitizeInput($_POST['requirements']);
    $responsibilities = sanitizeInput($_POST['responsibilities']);
    $experience_level = $_POST['experience_level'];
    $employment_type = $_POST['employment_type'];
    $location = sanitizeInput($_POST['location']);
    $remote_option = $_POST['remote_option'];
    $salary_min = $_POST['salary_min'];
    $salary_max = $_POST['salary_max'];
    $benefits = sanitizeInput($_POST['benefits']);
    $application_deadline = $_POST['application_deadline'];
    $positions_available = $_POST['positions_available'] ?: 1;
    $status = $_POST['status'] ?: 'active';
    $selected_skills = $_POST['skills'] ?? [];
    
    // Validation
    if (empty($title) || empty($description) || empty($experience_level)) {
        $error = 'Please fill in all required fields';
    } elseif (empty($selected_skills)) {
        $error = 'Please select at least one required skill';
    } else {
        // Insert job
        $query = "INSERT INTO jobs (employer_id, category_id, title, description, requirements, 
                  responsibilities, experience_level, employment_type, location, remote_option, 
                  salary_min, salary_max, benefits, application_deadline, positions_available, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $db->query($query, [
            $profile['id'], $category_id, $title, $description, $requirements, $responsibilities,
            $experience_level, $employment_type, $location, $remote_option, $salary_min, $salary_max,
            $benefits, $application_deadline, $positions_available, $status
        ]);
        
        if ($stmt) {
            $job_id = $db->lastInsertId();
            
            // Insert job skills
            foreach ($selected_skills as $skill_id) {
                $is_required = isset($_POST['required_' . $skill_id]) ? 1 : 0;
                $min_proficiency = $_POST['min_proficiency_' . $skill_id] ?? 'intermediate';
                
                $db->query(
                    "INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES (?, ?, ?, ?)",
                    [$job_id, $skill_id, $is_required, $min_proficiency]
                );
            }
            
            $success = 'Job posted successfully!';
            // Redirect to job view
            header("Location: view-job.php?id=" . $job_id);
            exit();
        } else {
            $error = 'Failed to post job. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Job - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include '../includes/employer_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Post a New Job</h1>
                <p class="text-gray-600">Fill in the details to attract the right candidates</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                    <p class="text-red-700"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="bg-white rounded-xl shadow-md p-8">
                <!-- Basic Information -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-info-circle text-indigo-600"></i> Basic Information
                    </h2>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Job Title *</label>
                        <input type="text" name="title" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                               placeholder="e.g., Senior PHP Developer">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Category</label>
                            <select name="category_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Experience Level *</label>
                            <select name="experience_level" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                <option value="entry">Entry Level</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="senior">Senior</option>
                                <option value="expert">Expert</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Job Description *</label>
                        <textarea name="description" rows="5" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                  placeholder="Describe the job role, company culture, and what makes this opportunity great..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Requirements</label>
                        <textarea name="requirements" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                  placeholder="List the qualifications, certifications, or experience required..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Responsibilities</label>
                        <textarea name="responsibilities" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                  placeholder="What will the candidate be doing day-to-day?"></textarea>
                    </div>
                </div>

                <!-- Employment Details -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-briefcase text-indigo-600"></i> Employment Details
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Employment Type</label>
                            <select name="employment_type"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                <option value="full-time">Full-time</option>
                                <option value="part-time">Part-time</option>
                                <option value="contract">Contract</option>
                                <option value="freelance">Freelance</option>
                                <option value="internship">Internship</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Work Location</label>
                            <select name="remote_option"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                <option value="on-site">On-site</option>
                                <option value="remote">Remote</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Location</label>
                        <input type="text" name="location"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                               placeholder="City, Country">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Salary Min (₱ PHP)</label>
                            <input type="number" name="salary_min"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                   placeholder="50000">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Salary Max (₱ PHP)</label>
                            <input type="number" name="salary_max"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                   placeholder="80000">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Positions</label>
                            <input type="number" name="positions_available" value="1" min="1"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Application Deadline</label>
                            <input type="date" name="application_deadline"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Status</label>
                            <select name="status"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                <option value="active">Active</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Benefits</label>
                        <textarea name="benefits" rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                  placeholder="Health insurance, 401k, remote work, flexible hours, etc."></textarea>
                    </div>
                </div>

                <!-- Required Skills -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-code text-indigo-600"></i> Required Skills *
                    </h2>
                    <p class="text-sm text-gray-600 mb-4">Select the skills required for this position. This helps match qualified candidates.</p>

                    <div class="space-y-4">
                        <?php foreach ($skills_by_category as $category => $category_skills): ?>
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h3 class="font-bold text-gray-800 mb-3"><?php echo $category; ?></h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <?php foreach ($category_skills as $skill): ?>
                                        <div class="flex items-center space-x-2">
                                            <label class="flex items-center flex-1 cursor-pointer">
                                                <input type="checkbox" name="skills[]" value="<?php echo $skill['id']; ?>"
                                                       class="mr-2 w-5 h-5 text-indigo-600 rounded">
                                                <span class="text-gray-700"><?php echo $skill['name']; ?></span>
                                            </label>
                                            <label class="flex items-center text-sm">
                                                <input type="checkbox" name="required_<?php echo $skill['id']; ?>" value="1"
                                                       class="mr-1 w-4 h-4" title="Required">
                                                <span class="text-gray-600">Req</span>
                                            </label>
                                            <select name="min_proficiency_<?php echo $skill['id']; ?>"
                                                    class="text-xs px-2 py-1 border border-gray-300 rounded">
                                                <option value="beginner">Beginner</option>
                                                <option value="intermediate" selected>Intermediate</option>
                                                <option value="advanced">Advanced</option>
                                                <option value="expert">Expert</option>
                                            </select>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex gap-4">
                    <button type="submit"
                            class="flex-1 bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                        <i class="fas fa-check"></i> Post Job
                    </button>
                    <a href="dashboard.php"
                       class="px-8 py-3 bg-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-400 transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
