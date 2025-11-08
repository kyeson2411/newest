<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireEmployer();

$db = new Database();
$user_id = getUserId();

// Get employer profile
$stmt = $db->query("SELECT * FROM employer_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

$error = '';
$success = '';
$step = $_GET['step'] ?? 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['step1'])) {
        // Step 1: Company Information
        $company_name = sanitizeInput($_POST['company_name']);
        $industry = sanitizeInput($_POST['industry']);
        $company_size = sanitizeInput($_POST['company_size']);
        $location = sanitizeInput($_POST['location']);
        
        if (empty($company_name)) {
            $error = 'Company name is required';
        } else {
            $stmt = $db->query(
                "UPDATE employer_profiles SET company_name = ?, industry = ?, company_size = ?, location = ? WHERE user_id = ?",
                [$company_name, $industry, $company_size, $location, $user_id]
            );
            
            if ($stmt) {
                redirect('employer/get-started.php?step=2');
            } else {
                $error = 'Failed to update company information';
            }
        }
    } elseif (isset($_POST['step2'])) {
        // Step 2: Company Details
        $company_website = sanitizeInput($_POST['company_website']);
        $company_description = sanitizeInput($_POST['company_description']);
        
        $logo_path = $profile['logo_path'];
        
        // Handle logo upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $upload_result = uploadFile($_FILES['logo'], 'logos', ['jpg', 'jpeg', 'png', 'gif']);
            if ($upload_result['success']) {
                $logo_path = 'logos/' . $upload_result['filename'];
                // Delete old logo if exists
                if ($profile['logo_path'] && file_exists('../uploads/' . $profile['logo_path'])) {
                    unlink('../uploads/' . $profile['logo_path']);
                }
            } else {
                $error = $upload_result['message'];
            }
        }
        
        if (!$error) {
            $stmt = $db->query(
                "UPDATE employer_profiles SET company_website = ?, company_description = ?, logo_path = ? WHERE user_id = ?",
                [$company_website, $company_description, $logo_path, $user_id]
            );
            
            if ($stmt) {
                // Mark profile as completed
                $db->query("UPDATE users SET profile_completed = 1 WHERE id = ?", [$user_id]);
                redirect('employer/get-started.php?step=3');
            } else {
                $error = 'Failed to update company details';
            }
        }
    }
}

// Refresh profile data
$stmt = $db->query("SELECT * FROM employer_profiles WHERE user_id = ?", [$user_id]);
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
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Complete Your Company Profile</h1>
                <p class="text-gray-600">Let's set up your company profile to attract top talent</p>
            </div>

            <!-- Progress Steps -->
            <div class="mb-8">
                <div class="flex justify-between items-center">
                    <?php
                    $steps = [
                        1 => ['icon' => 'building', 'title' => 'Company Info'],
                        2 => ['icon' => 'file-alt', 'title' => 'Details'],
                        3 => ['icon' => 'check-circle', 'title' => 'Complete']
                    ];
                    
                    foreach ($steps as $num => $step_info):
                        $is_active = $step == $num;
                        $is_completed = $step > $num;
                    ?>
                        <div class="flex-1 <?php echo $num < 3 ? 'relative' : ''; ?>">
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center mb-2 <?php 
                                    echo $is_completed ? 'bg-green-500 text-white' : 
                                        ($is_active ? 'bg-indigo-600 text-white' : 'bg-gray-300 text-gray-600'); 
                                ?>">
                                    <i class="fas fa-<?php echo $step_info['icon']; ?>"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-600"><?php echo $step_info['title']; ?></span>
                            </div>
                            <?php if ($num < 3): ?>
                                <div class="absolute top-6 left-1/2 w-full h-0.5 <?php echo $is_completed ? 'bg-green-500' : 'bg-gray-300'; ?> -z-10"></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                    <p class="text-red-700"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <!-- Step Content -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <?php if ($step == 1): ?>
                    <!-- Step 1: Company Information -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-building text-indigo-600"></i> Company Information
                    </h2>
                    
                    <form method="POST" action="">
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">Company Name *</label>
                            <input type="text" name="company_name" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                   placeholder="e.g., TechHub Polomolok"
                                   value="<?php echo htmlspecialchars($profile['company_name'] ?? ''); ?>">
                            <p class="text-sm text-gray-500 mt-1">This will be displayed to applicants</p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Industry</label>
                                <input type="text" name="industry"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                       placeholder="e.g., Information Technology"
                                       value="<?php echo htmlspecialchars($profile['industry'] ?? ''); ?>">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Company Size</label>
                                <select name="company_size"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none">
                                    <option value="">Select size...</option>
                                    <option value="1-10" <?php echo ($profile['company_size'] ?? '') === '1-10' ? 'selected' : ''; ?>>1-10 employees</option>
                                    <option value="11-50" <?php echo ($profile['company_size'] ?? '') === '11-50' ? 'selected' : ''; ?>>11-50 employees</option>
                                    <option value="51-200" <?php echo ($profile['company_size'] ?? '') === '51-200' ? 'selected' : ''; ?>>51-200 employees</option>
                                    <option value="201-500" <?php echo ($profile['company_size'] ?? '') === '201-500' ? 'selected' : ''; ?>>201-500 employees</option>
                                    <option value="501+" <?php echo ($profile['company_size'] ?? '') === '501+' ? 'selected' : ''; ?>>501+ employees</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">Location</label>
                            <input type="text" name="location"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                   placeholder="e.g., Polomolok, South Cotabato, Philippines"
                                   value="<?php echo htmlspecialchars($profile['location'] ?? ''); ?>">
                            <p class="text-sm text-gray-500 mt-1">Where is your company located?</p>
                        </div>
                        
                        <div class="flex justify-between">
                            <a href="dashboard.php" class="bg-gray-100 border border-gray-300 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-200 transition">
                                <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
                            </a>
                            <button type="submit" name="step1"
                                    class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                                Next Step <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </form>

                <?php elseif ($step == 2): ?>
                    <!-- Step 2: Company Details -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-file-alt text-indigo-600"></i> Company Details
                    </h2>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <!-- Company Logo -->
                        <div class="mb-6 pb-6 border-b">
                            <label class="block text-gray-700 font-semibold mb-3">
                                <i class="fas fa-image text-indigo-600"></i> Company Logo
                            </label>
                            <div class="flex items-center gap-6">
                                <?php if ($profile['logo_path']): ?>
                                    <img src="<?php echo BASE_URL; ?>/uploads/<?php echo htmlspecialchars($profile['logo_path']); ?>" 
                                         alt="Company Logo" 
                                         class="w-24 h-24 object-contain border rounded-lg">
                                <?php else: ?>
                                    <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-building text-gray-400 text-3xl"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="flex-1">
                                    <input type="file" name="logo" accept="image/*" 
                                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                    <p class="text-xs text-gray-500 mt-2">JPG, PNG, or GIF. Max 2MB. Recommended: Square image, at least 200x200px</p>
                                </div>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">Company Website</label>
                            <input type="url" name="company_website"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                   placeholder="https://www.yourcompany.com"
                                   value="<?php echo htmlspecialchars($profile['company_website'] ?? ''); ?>">
                            <p class="text-sm text-gray-500 mt-1">Optional - Link to your company website</p>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">
                                <i class="fas fa-align-left text-indigo-600"></i> Company Description
                            </label>
                            <textarea name="company_description" rows="6"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                                      placeholder="Tell potential applicants about your company - your mission, culture, values, what makes you a great place to work..."><?php echo htmlspecialchars($profile['company_description'] ?? ''); ?></textarea>
                            <p class="text-sm text-gray-500 mt-1">This will be visible to job seekers viewing your job postings</p>
                        </div>
                        
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                            <p class="text-sm text-blue-800">
                                <i class="fas fa-lightbulb"></i> <strong>Tip:</strong> A compelling company description helps attract the right candidates. Highlight what makes your company unique!
                            </p>
                        </div>

                        <div class="flex justify-between">
                            <a href="get-started.php?step=1"
                               class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-400 transition">
                                <i class="fas fa-arrow-left mr-2"></i> Back
                            </a>
                            <button type="submit" name="step2"
                                    class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                                Complete Setup <i class="fas fa-check ml-2"></i>
                            </button>
                        </div>
                    </form>

                <?php elseif ($step == 3): ?>
                    <!-- Step 3: Completion -->
                    <div class="text-center py-8">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-check-circle text-5xl text-green-600"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-800 mb-4">Company Profile Complete!</h2>
                        <p class="text-gray-600 mb-8">Your company profile is now set up. You can start posting jobs and finding talented applicants.</p>
                        
                        <div class="flex justify-center space-x-4">
                            <a href="dashboard.php"
                               class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                                <i class="fas fa-home mr-2"></i> Go to Dashboard
                            </a>
                            <a href="post-job.php"
                               class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                                <i class="fas fa-plus-circle mr-2"></i> Post Your First Job
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Quick Tips Section (only show on steps 1-2) -->
            <?php if ($step < 3): ?>
                <div class="mt-6 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl p-6 border border-indigo-100">
                    <h3 class="font-bold text-gray-800 mb-3">
                        <i class="fas fa-star text-yellow-500"></i> Why Complete Your Profile?
                    </h3>
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li><i class="fas fa-check text-green-600"></i> Attract more qualified applicants</li>
                        <li><i class="fas fa-check text-green-600"></i> Build trust with professional branding</li>
                        <li><i class="fas fa-check text-green-600"></i> Stand out from other employers</li>
                        <li><i class="fas fa-check text-green-600"></i> Get better responses to your job postings</li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
