<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireEmployer();

$db = new Database();
$user_id = getUserId();
$job_id = $_GET['id'] ?? 0;

// Get employer profile
$employer = $db->query("SELECT * FROM employer_profiles WHERE user_id = ?", [$user_id])->fetch();

// Get job details (ensure it belongs to this employer)
$job = $db->query("
    SELECT * FROM jobs 
    WHERE id = ? AND employer_id = ?
", [$job_id, $employer['id']])->fetch();

if (!$job) {
    redirect('employer/dashboard.php');
}

// Get categories
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Get all skills
$skills = $db->query("SELECT * FROM skills ORDER BY category, name")->fetchAll();
$skills_by_category = [];
foreach ($skills as $skill) {
    $skills_by_category[$skill['category']][] = $skill;
}

// Get current job skills
$current_skills = $db->query("
    SELECT skill_id, is_required, minimum_proficiency
    FROM job_skills 
    WHERE job_id = ?
", [$job_id])->fetchAll();

$job_skill_ids = array_column($current_skills, 'skill_id');
$job_skills_data = [];
foreach ($current_skills as $js) {
    $job_skills_data[$js['skill_id']] = $js;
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
    $application_deadline = $_POST['application_deadline'] ?: null;
    $positions_available = $_POST['positions_available'] ?: 1;
    $status = $_POST['status'];
    $selected_skills = $_POST['skills'] ?? [];
    
    // Validation
    if (empty($title) || empty($description) || empty($experience_level)) {
        $error = 'Please fill in all required fields';
    } elseif (empty($selected_skills)) {
        $error = 'Please select at least one required skill';
    } else {
        // Update job
        $query = "UPDATE jobs SET 
                  category_id = ?, title = ?, description = ?, requirements = ?, 
                  responsibilities = ?, experience_level = ?, employment_type = ?, 
                  location = ?, remote_option = ?, salary_min = ?, salary_max = ?, 
                  benefits = ?, application_deadline = ?, positions_available = ?, 
                  status = ?, updated_at = NOW()
                  WHERE id = ? AND employer_id = ?";
        
        $stmt = $db->query($query, [
            $category_id, $title, $description, $requirements, $responsibilities,
            $experience_level, $employment_type, $location, $remote_option, 
            $salary_min, $salary_max, $benefits, $application_deadline, 
            $positions_available, $status, $job_id, $employer['id']
        ]);
        
        if ($stmt) {
            // Delete old job skills
            $db->query("DELETE FROM job_skills WHERE job_id = ?", [$job_id]);
            
            // Insert updated job skills
            foreach ($selected_skills as $skill_id) {
                $is_required = isset($_POST['required_' . $skill_id]) ? 1 : 0;
                $min_proficiency = $_POST['min_proficiency_' . $skill_id] ?? 'intermediate';
                
                $db->query(
                    "INSERT INTO job_skills (job_id, skill_id, is_required, minimum_proficiency) VALUES (?, ?, ?, ?)",
                    [$job_id, $skill_id, $is_required, $min_proficiency]
                );
            }
            
            $success = 'Job updated successfully!';
            // Redirect to job view
            header("Location: view-job.php?id=" . $job_id);
            exit();
        } else {
            $error = 'Failed to update job. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/employer_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="view-job.php?id=<?php echo $job_id; ?>" class="text-indigo-600 hover:text-indigo-800">
                <i class="fas fa-arrow-left"></i> Back to Job Details
            </a>
        </div>

        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-xl shadow-md p-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Job Posting</h1>
                <p class="text-gray-600 mb-8">Update your job posting information</p>

                <?php if ($error): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                        <p class="text-red-700"><?php echo $error; ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                        <p class="text-green-700"><?php echo $success; ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="space-y-6">
                    <!-- Basic Information -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Basic Information</h2>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Job Title *</label>
                            <input type="text" name="title" required
                                   value="<?php echo htmlspecialchars($job['title']); ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                   placeholder="e.g. Senior PHP Developer">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Category</label>
                            <select name="category_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo $job['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Job Description *</label>
                            <textarea name="description" required rows="6"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                      placeholder="Describe the role and what you're looking for..."><?php echo htmlspecialchars($job['description']); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Requirements</label>
                            <textarea name="requirements" rows="6"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                      placeholder="List the requirements for this position..."><?php echo htmlspecialchars($job['requirements']); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Responsibilities</label>
                            <textarea name="responsibilities" rows="6"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                      placeholder="What will the person be responsible for?"><?php echo htmlspecialchars($job['responsibilities']); ?></textarea>
                        </div>
                    </div>

                    <!-- Job Details -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Job Details</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Experience Level *</label>
                                <select name="experience_level" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                    <option value="entry" <?php echo $job['experience_level'] == 'entry' ? 'selected' : ''; ?>>Entry Level</option>
                                    <option value="intermediate" <?php echo $job['experience_level'] == 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                    <option value="senior" <?php echo $job['experience_level'] == 'senior' ? 'selected' : ''; ?>>Senior</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Employment Type</label>
                                <select name="employment_type"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                    <option value="full-time" <?php echo $job['employment_type'] == 'full-time' ? 'selected' : ''; ?>>Full-time</option>
                                    <option value="part-time" <?php echo $job['employment_type'] == 'part-time' ? 'selected' : ''; ?>>Part-time</option>
                                    <option value="contract" <?php echo $job['employment_type'] == 'contract' ? 'selected' : ''; ?>>Contract</option>
                                    <option value="freelance" <?php echo $job['employment_type'] == 'freelance' ? 'selected' : ''; ?>>Freelance</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Location</label>
                            <input type="text" name="location"
                                   value="<?php echo htmlspecialchars($job['location']); ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                   placeholder="City, Country">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Salary Min (₱ PHP)</label>
                                <input type="number" name="salary_min"
                                       value="<?php echo $job['salary_min']; ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                       placeholder="50000">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Salary Max (₱ PHP)</label>
                                <input type="number" name="salary_max"
                                       value="<?php echo $job['salary_max']; ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                       placeholder="80000">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Positions</label>
                                <input type="number" name="positions_available" min="1"
                                       value="<?php echo $job['positions_available']; ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Remote Option</label>
                                <select name="remote_option"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                    <option value="on-site" <?php echo $job['remote_option'] == 'on-site' ? 'selected' : ''; ?>>On-site</option>
                                    <option value="remote" <?php echo $job['remote_option'] == 'remote' ? 'selected' : ''; ?>>Remote</option>
                                    <option value="hybrid" <?php echo $job['remote_option'] == 'hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Application Deadline</label>
                                <input type="date" name="application_deadline"
                                       value="<?php echo $job['application_deadline']; ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Benefits</label>
                            <textarea name="benefits" rows="4"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                      placeholder="List the benefits and perks..."><?php echo htmlspecialchars($job['benefits']); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Job Status</label>
                            <select name="status"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                <option value="active" <?php echo $job['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="draft" <?php echo $job['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                                <option value="closed" <?php echo $job['status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                                <option value="filled" <?php echo $job['status'] == 'filled' ? 'selected' : ''; ?>>Filled</option>
                            </select>
                        </div>
                    </div>

                    <!-- Required Skills -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Required Skills *</h2>
                        <p class="text-gray-600 mb-4">Select the skills required for this position</p>
                        
                        <div class="space-y-6">
                            <?php foreach ($skills_by_category as $category => $category_skills): ?>
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <h3 class="font-bold text-gray-800 mb-3"><?php echo htmlspecialchars($category); ?></h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        <?php foreach ($category_skills as $skill): ?>
                                            <div class="flex items-start gap-2">
                                                <input type="checkbox" name="skills[]" value="<?php echo $skill['id']; ?>"
                                                       id="skill_<?php echo $skill['id']; ?>"
                                                       <?php echo in_array($skill['id'], $job_skill_ids) ? 'checked' : ''; ?>
                                                       class="mt-1">
                                                <div class="flex-1">
                                                    <label for="skill_<?php echo $skill['id']; ?>" class="font-medium text-gray-800 cursor-pointer">
                                                        <?php echo htmlspecialchars($skill['name']); ?>
                                                    </label>
                                                    <div class="flex items-center gap-3 mt-1 text-sm">
                                                        <label class="flex items-center gap-1">
                                                            <input type="checkbox" name="required_<?php echo $skill['id']; ?>"
                                                                   <?php echo (isset($job_skills_data[$skill['id']]) && $job_skills_data[$skill['id']]['is_required']) ? 'checked' : ''; ?>>
                                                            <span class="text-gray-600">Required</span>
                                                        </label>
                                                        <select name="min_proficiency_<?php echo $skill['id']; ?>" class="text-xs border border-gray-300 rounded px-2 py-1">
                                                            <option value="beginner" <?php echo (isset($job_skills_data[$skill['id']]) && $job_skills_data[$skill['id']]['minimum_proficiency'] == 'beginner') ? 'selected' : ''; ?>>Beginner</option>
                                                            <option value="intermediate" <?php echo (!isset($job_skills_data[$skill['id']]) || $job_skills_data[$skill['id']]['minimum_proficiency'] == 'intermediate') ? 'selected' : ''; ?>>Intermediate</option>
                                                            <option value="advanced" <?php echo (isset($job_skills_data[$skill['id']]) && $job_skills_data[$skill['id']]['minimum_proficiency'] == 'advanced') ? 'selected' : ''; ?>>Advanced</option>
                                                            <option value="expert" <?php echo (isset($job_skills_data[$skill['id']]) && $job_skills_data[$skill['id']]['minimum_proficiency'] == 'expert') ? 'selected' : ''; ?>>Expert</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex gap-4 pt-6">
                        <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                            <i class="fas fa-save"></i> Update Job
                        </button>
                        <a href="view-job.php?id=<?php echo $job_id; ?>" class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition font-semibold">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
