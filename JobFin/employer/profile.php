<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireEmployer();

$db = new Database();
$user_id = getUserId();

$stmt = $db->query("SELECT ep.*, u.email FROM employer_profiles ep JOIN users u ON ep.user_id = u.id WHERE ep.user_id = ?", [$user_id]);
$profile = $stmt->fetch();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = sanitizeInput($_POST['company_name']);
    $industry = sanitizeInput($_POST['industry']);
    $company_size = sanitizeInput($_POST['company_size']);
    $location = sanitizeInput($_POST['location']);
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
        try {
            $db->query(
                "UPDATE employer_profiles SET company_name = ?, industry = ?, company_size = ?, location = ?, company_website = ?, company_description = ?, logo_path = ? WHERE user_id = ?",
                [$company_name, $industry, $company_size, $location, $company_website, $company_description, $logo_path, $user_id]
            );
            
            $success = 'Company profile updated successfully!';
            
            // Refresh profile data
            $stmt = $db->query("SELECT ep.*, u.email FROM employer_profiles ep JOIN users u ON ep.user_id = u.id WHERE ep.user_id = ?", [$user_id]);
            $profile = $stmt->fetch();
        } catch (Exception $e) {
            $error = 'Failed to update profile. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/employer_nav.php'; ?>
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Company Profile</h1>
                <p class="text-gray-600">Manage your company information</p>
            </div>
            <?php if ($success): ?>
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded">
                    <div class="flex">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                        <p class="text-green-700"><?php echo $success; ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                    <div class="flex">
                        <i class="fas fa-exclamation-circle text-red-500 mt-1 mr-3"></i>
                        <p class="text-red-700"><?php echo $error; ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-md p-8">
                <form method="POST" enctype="multipart/form-data">
                    <!-- Company Logo -->
                    <div class="mb-6 pb-6 border-b">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4"><i class="fas fa-image text-indigo-600"></i> Company Logo</h3>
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
                                <label class="block text-sm font-medium text-gray-700 mb-2">Upload New Logo</label>
                                <input type="file" name="logo" accept="image/*" 
                                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                <p class="text-xs text-gray-500 mt-1">JPG, PNG, or GIF. Max 2MB.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Basic Information -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4"><i class="fas fa-building text-indigo-600"></i> Basic Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Company Name *</label>
                                <input type="text" name="company_name" required
                                       value="<?php echo htmlspecialchars($profile['company_name'] ?? ''); ?>"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" value="<?php echo htmlspecialchars($profile['email']); ?>" disabled
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-500 cursor-not-allowed">
                                <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Industry</label>
                                <input type="text" name="industry"
                                       value="<?php echo htmlspecialchars($profile['industry'] ?? ''); ?>"
                                       placeholder="e.g., Information Technology"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Company Size</label>
                                <select name="company_size" 
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                    <option value="">Select size...</option>
                                    <option value="1-10" <?php echo ($profile['company_size'] ?? '') === '1-10' ? 'selected' : ''; ?>>1-10 employees</option>
                                    <option value="11-50" <?php echo ($profile['company_size'] ?? '') === '11-50' ? 'selected' : ''; ?>>11-50 employees</option>
                                    <option value="51-200" <?php echo ($profile['company_size'] ?? '') === '51-200' ? 'selected' : ''; ?>>51-200 employees</option>
                                    <option value="201-500" <?php echo ($profile['company_size'] ?? '') === '201-500' ? 'selected' : ''; ?>>201-500 employees</option>
                                    <option value="501+" <?php echo ($profile['company_size'] ?? '') === '501+' ? 'selected' : ''; ?>>501+ employees</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                                <input type="text" name="location"
                                       value="<?php echo htmlspecialchars($profile['location'] ?? ''); ?>"
                                       placeholder="e.g., Polomolok, South Cotabato"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                                <input type="url" name="company_website"
                                       value="<?php echo htmlspecialchars($profile['company_website'] ?? ''); ?>"
                                       placeholder="https://www.example.com"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>
                        </div>
                    </div>

                    <!-- Company Description -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-align-left text-indigo-600"></i> Company Description
                        </label>
                        <textarea name="company_description" rows="6"
                                  placeholder="Tell applicants about your company, culture, values, and what makes you unique..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"><?php echo htmlspecialchars($profile['company_description'] ?? ''); ?></textarea>
                        <p class="text-sm text-gray-500 mt-1">This will be visible to applicants when they view your jobs.</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-between pt-6 border-t">
                        <a href="dashboard.php" class="px-6 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-200 transition font-semibold">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
                        </a>
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-semibold">
                            <i class="fas fa-save mr-2"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
