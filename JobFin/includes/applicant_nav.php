<?php
// Get unread notification count
$db = new Database();
$user_id = getUserId();
$unread_count = $db->query("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0", [$user_id])->fetch()['count'] ?? 0;
?>
<nav class="bg-white shadow-md mb-8">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between py-4">
            <a href="<?php echo BASE_URL; ?>/applicant/dashboard.php" class="text-2xl font-bold text-indigo-600">
                <i class="fas fa-briefcase"></i> <?php echo APP_NAME; ?>
            </a>
            
            <div class="hidden md:flex items-center space-x-6">
                <a href="<?php echo BASE_URL; ?>/applicant/dashboard.php" class="text-gray-700 hover:text-indigo-600 transition">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="<?php echo BASE_URL; ?>/applicant/browse-jobs.php" class="text-gray-700 hover:text-indigo-600 transition">
                    <i class="fas fa-search"></i> Browse Jobs
                </a>
                <a href="<?php echo BASE_URL; ?>/applicant/my-applications.php" class="text-gray-700 hover:text-indigo-600 transition">
                    <i class="fas fa-file-alt"></i> My Applications
                </a>
                <a href="<?php echo BASE_URL; ?>/applicant/saved-jobs.php" class="text-gray-700 hover:text-indigo-600 transition">
                    <i class="fas fa-bookmark"></i> Saved Jobs
                </a>
                <a href="<?php echo BASE_URL; ?>/applicant/notifications.php" class="text-gray-700 hover:text-indigo-600 transition relative">
                    <i class="fas fa-bell"></i> Notifications
                    <?php if ($unread_count > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            <?php echo $unread_count > 9 ? '9+' : $unread_count; ?>
                        </span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo BASE_URL; ?>/applicant/profile.php" class="text-gray-700 hover:text-indigo-600 transition">
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="<?php echo BASE_URL; ?>/auth/logout.php" class="text-red-600 hover:text-red-700 transition">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>

            <button class="md:hidden text-gray-700">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
    </div>
</nav>
