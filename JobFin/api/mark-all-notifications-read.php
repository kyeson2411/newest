<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$db = new Database();
$user_id = getUserId();

// Mark all notifications as read for this user
$stmt = $db->query(
    "UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0",
    [$user_id]
);

if ($stmt) {
    echo json_encode(['success' => true, 'message' => 'All notifications marked as read']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update notifications']);
}
