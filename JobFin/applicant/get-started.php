<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireApplicant();

$db = new Database();
$user_id = getUserId();

// Get applicant profile
$stmt = $db->query("SELECT * FROM applicant_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

// Get all available skills
$skills_stmt = $db->query("SELECT * FROM skills ORDER BY category, name");
$all_skills = $skills_stmt->fetchAll();

// Group skills by category
$skills_by_category = [];
foreach ($all_skills as $skill) {
    $skills_by_category[$skill['category']][] = $skill;
}

$error = '';
$success = '';
$step = $_GET['step'] ?? 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['step1'])) {
        // Step 1: Basic Information
        $first_name = sanitizeInput($_POST['first_name']);
        $last_name = sanitizeInput($_POST['last_name']);
        $phone = sanitizeInput($_POST['phone']);
        $location = sanitizeInput($_POST['location']);
        $bio = sanitizeInput($_POST['bio']);
        
        if (empty($first_name) || empty($last_name)) {
            $error = 'First name and last name are required';
        } else {
            $stmt = $db->query(
                "UPDATE applicant_profiles SET first_name = ?, last_name = ?, phone = ?, location = ?, bio = ? WHERE user_id = ?",
                [$first_name, $last_name, $phone, $location, $bio, $user_id]
            );
            
            if ($stmt) {
                redirect('applicant/get-started.php?step=2');
            } else {
                $error = 'Failed to update profile';
            }
        }
    } elseif (isset($_POST['step2'])) {
        // Step 2: Experience & Preferences
        $experience_level = $_POST['experience_level'];
        $availability = $_POST['availability'];
        $expected_salary_min = $_POST['expected_salary_min'];
        $expected_salary_max = $_POST['expected_salary_max'];
        
        $stmt = $db->query(
            "UPDATE applicant_profiles SET experience_level = ?, availability = ?, expected_salary_min = ?, expected_salary_max = ? WHERE user_id = ?",
            [$experience_level, $availability, $expected_salary_min, $expected_salary_max, $user_id]
        );
        
        if ($stmt) {
            redirect('applicant/get-started.php?step=3');
        } else {
            $error = 'Failed to update preferences';
        }
    } elseif (isset($_POST['step3'])) {
        // Step 3: Skills Selection
        $selected_skills = $_POST['skills'] ?? [];
        
        if (empty($selected_skills)) {
            $error = 'Please select at least one skill';
        } else {
            // Delete existing skills
            $db->query("DELETE FROM applicant_skills WHERE applicant_id = ?", [$profile['id']]);
            
            // Insert selected skills
            foreach ($selected_skills as $skill_id) {
                $proficiency = $_POST['proficiency_' . $skill_id] ?? 'intermediate';
                $db->query(
                    "INSERT INTO applicant_skills (applicant_id, skill_id, proficiency_level) VALUES (?, ?, ?)",
                    [$profile['id'], $skill_id, $proficiency]
                );
            }
            
            // Mark profile as completed
            $db->query("UPDATE users SET profile_completed = 1 WHERE id = ?", [$user_id]);
            
            redirect('applicant/get-started.php?step=4');
        }
    }
}

// Refresh profile data
$stmt = $db->query("SELECT * FROM applicant_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Started - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Complete Your Profile</h1>
                <p class="text-gray-600">Let's set up your profile to match you with relevant jobs</p>
            </div>

            <!-- Progress Steps -->
            <div class="mb-8">
                <div class="flex justify-between items-center">
                    <?php
                    $steps = [
                        1 => ['icon' => 'user', 'title' => 'Basic Info'],
                        2 => ['icon' => 'briefcase', 'title' => 'Experience'],
                        3 => ['icon' => 'code', 'title' => 'Skills'],
                        4 => ['icon' => 'check-circle', 'title' => 'Complete']
                    ];
                    
                    foreach ($steps as $num => $step_info):
                        $is_active = $step == $num;
                        $is_completed = $step > $num;
                    ?>
                        <div class="flex-1 <?php echo $num < 4 ? 'relative' : ''; ?>">
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center mb-2 <?php 
                                    echo $is_completed ? 'bg-green-500 text-white' : 
                                        ($is_active ? 'bg-indigo-600 text-white' : 'bg-gray-300 text-gray-600'); 
                                ?>">
                                    <i class="fas fa-<?php echo $step_info['icon']; ?>"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-600"><?php echo $step_info['title']; ?></span>
                            </div>
                            <?php if ($num < 4): ?>
                                <div class="absolute top-6 left-1/2 w-full h-0.5 <?php echo $is_completed ? 'bg-green-500' : 'bg-gray-300'; ?> -z-10"></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                    <p class="text-red-700"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <!-- Step Content -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <?php if ($step == 1): ?>
                    <!-- Step 1: Basic Information -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-user text-indigo-600"></i> Basic Information
                    </h2>
                    
                    <form method="POST" action="">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">First Name *</label>
                                <input type="text" name="first_name" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                       value="<?php echo htmlspecialchars($profile['first_name']); ?>">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Last Name *</label>
                                <input type="text" name="last_name" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                       value="<?php echo htmlspecialchars($profile['last_name']); ?>">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Phone</label>
                                <input type="tel" name="phone"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                       value="<?php echo htmlspecialchars($profile['phone']); ?>">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Location</label>
                                <input type="text" name="location"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                       placeholder="City, Country"
                                       value="<?php echo htmlspecialchars($profile['location']); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">About Me</label>
                            <textarea name="bio" rows="4"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                      placeholder="Tell us about yourself, your career goals, and what you're looking for..."><?php echo htmlspecialchars($profile['bio']); ?></textarea>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" name="step1"
                                    class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                                Next Step <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </form>

                <?php elseif ($step == 2): ?>
                    <!-- Step 2: Experience & Preferences -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-briefcase text-indigo-600"></i> Experience & Preferences
                    </h2>
                    
                    <form method="POST" action="">
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">Experience Level *</label>
                            <select name="experience_level" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none">
                                <option value="entry" <?php echo $profile['experience_level'] == 'entry' ? 'selected' : ''; ?>>Entry Level (0-2 years)</option>
                                <option value="intermediate" <?php echo $profile['experience_level'] == 'intermediate' ? 'selected' : ''; ?>>Intermediate (2-5 years)</option>
                                <option value="senior" <?php echo $profile['experience_level'] == 'senior' ? 'selected' : ''; ?>>Senior (5-10 years)</option>
                                <option value="expert" <?php echo $profile['experience_level'] == 'expert' ? 'selected' : ''; ?>>Expert (10+ years)</option>
                            </select>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">Availability *</label>
                            <select name="availability" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none">
                                <option value="immediate" <?php echo $profile['availability'] == 'immediate' ? 'selected' : ''; ?>>Immediate</option>
                                <option value="two_weeks" <?php echo $profile['availability'] == 'two_weeks' ? 'selected' : ''; ?>>Within 2 weeks</option>
                                <option value="one_month" <?php echo $profile['availability'] == 'one_month' ? 'selected' : ''; ?>>Within 1 month</option>
                                <option value="flexible" <?php echo $profile['availability'] == 'flexible' ? 'selected' : ''; ?>>Flexible</option>
                            </select>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-3">Expected Salary Range (₱ PHP)</label>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <input type="number" name="expected_salary_min" placeholder="Min"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                           value="<?php echo $profile['expected_salary_min']; ?>">
                                </div>
                                <div>
                                    <input type="number" name="expected_salary_max" placeholder="Max"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                           value="<?php echo $profile['expected_salary_max']; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-between">
                            <a href="get-started.php?step=1"
                               class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-400 transition">
                                <i class="fas fa-arrow-left mr-2"></i> Back
                            </a>
                            <button type="submit" name="step2"
                                    class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                                Next Step <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </form>

                <?php elseif ($step == 3): ?>
                    <!-- Step 3: Skills Selection -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">
                        <i class="fas fa-code text-indigo-600"></i> Your Skills
                    </h2>
                    <p class="text-gray-600 mb-6">Select your skills to help us match you with relevant jobs</p>
                    
                    <form method="POST" action="">
                        <div class="space-y-6 mb-6">
                            <?php foreach ($skills_by_category as $category => $skills): ?>
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <h3 class="font-bold text-gray-800 mb-3"><?php echo $category; ?></h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        <?php foreach ($skills as $skill): ?>
                                            <div class="flex items-center space-x-3">
                                                <label class="flex items-center flex-1 cursor-pointer">
                                                    <input type="checkbox" name="skills[]" value="<?php echo $skill['id']; ?>"
                                                           class="mr-2 w-5 h-5 text-indigo-600 rounded">
                                                    <span class="text-gray-700"><?php echo $skill['name']; ?></span>
                                                </label>
                                                <select name="proficiency_<?php echo $skill['id']; ?>"
                                                        class="text-sm px-2 py-1 border border-gray-300 rounded">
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
                        
                        <div class="flex justify-between">
                            <a href="get-started.php?step=2"
                               class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-400 transition">
                                <i class="fas fa-arrow-left mr-2"></i> Back
                            </a>
                            <button type="submit" name="step3"
                                    class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                                Complete Profile <i class="fas fa-check ml-2"></i>
                            </button>
                        </div>
                    </form>

                <?php elseif ($step == 4): ?>
                    <!-- Step 4: Completion -->
                    <div class="text-center py-8">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-check-circle text-5xl text-green-600"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-800 mb-4">Profile Complete!</h2>
                        <p class="text-gray-600 mb-8">Your profile is now set up. You can start browsing jobs that match your skills.</p>
                        
                        <div class="flex justify-center space-x-4">
                            <a href="dashboard.php"
                               class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                                <i class="fas fa-home mr-2"></i> Go to Dashboard
                            </a>
                            <a href="profile.php"
                               class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-400 transition">
                                <i class="fas fa-user mr-2"></i> View Profile
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Show/hide proficiency selector based on checkbox
        document.querySelectorAll('input[type="checkbox"][name="skills[]"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const proficiencySelect = this.closest('div').querySelector('select');
                if (proficiencySelect) {
                    proficiencySelect.disabled = !this.checked;
                    proficiencySelect.style.opacity = this.checked ? '1' : '0.5';
                }
            });
        });
    </script>
</body>
</html>
