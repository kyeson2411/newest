<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireApplicant();

$db = new Database();
$user_id = getUserId();

// Get all notifications for this user
$notifications = $db->query(
    "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC",
    [$user_id]
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/applicant_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-bell text-indigo-600"></i> Notifications
                </h1>
                <p class="text-gray-600">Stay updated on your application status</p>
            </div>
            <?php if (!empty($notifications)): ?>
                <button onclick="markAllAsRead()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-check-double"></i> Mark All as Read
                </button>
            <?php endif; ?>
        </div>

        <?php if (empty($notifications)): ?>
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <i class="fas fa-bell-slash text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">No notifications yet</h3>
                <p class="text-gray-600 mb-6">You'll receive notifications when employers update your application status</p>
                <a href="browse-jobs.php" class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition inline-block">
                    <i class="fas fa-search"></i> Browse Jobs
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($notifications as $notification): ?>
                    <div class="bg-white rounded-lg shadow-md p-5 hover:shadow-lg transition <?php echo !$notification['is_read'] ? 'border-l-4 border-indigo-600' : ''; ?>"
                         onclick="markAsRead(<?php echo $notification['id']; ?>, '<?php echo htmlspecialchars($notification['link']); ?>')">
                        <div class="flex items-start justify-between cursor-pointer">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <!-- Icon based on notification type -->
                                    <?php
                                    $icon_class = 'fa-info-circle text-blue-600';
                                    if (strpos($notification['message'], 'interview') !== false) {
                                        $icon_class = 'fa-calendar-check text-green-600';
                                    } elseif (strpos($notification['message'], 'accepted') !== false) {
                                        $icon_class = 'fa-check-circle text-green-600';
                                    } elseif (strpos($notification['message'], 'rejected') !== false) {
                                        $icon_class = 'fa-times-circle text-red-600';
                                    } elseif (strpos($notification['message'], 'shortlisted') !== false) {
                                        $icon_class = 'fa-star text-yellow-600';
                                    }
                                    ?>
                                    <i class="fas <?php echo $icon_class; ?> text-2xl"></i>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-800 <?php echo !$notification['is_read'] ? 'text-indigo-600' : ''; ?>">
                                            <?php echo htmlspecialchars($notification['title']); ?>
                                        </h3>
                                        <p class="text-gray-700 text-sm mt-1">
                                            <?php echo htmlspecialchars($notification['message']); ?>
                                        </p>
                                        <p class="text-xs text-gray-500 mt-2">
                                            <i class="fas fa-clock"></i> <?php echo timeAgo($notification['created_at']); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Unread indicator -->
                            <?php if (!$notification['is_read']): ?>
                                <div class="ml-4">
                                    <span class="w-3 h-3 bg-indigo-600 rounded-full block"></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function markAsRead(notificationId, link) {
            fetch('<?php echo BASE_URL; ?>/api/mark-notification-read.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({notification_id: notificationId})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && link) {
                    window.location.href = link;
                } else if (data.success) {
                    location.reload();
                }
            });
        }

        function markAllAsRead() {
            fetch('<?php echo BASE_URL; ?>/api/mark-all-notifications-read.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'}
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to mark notifications as read');
                }
            });
        }
    </script>
</body>
</html>
