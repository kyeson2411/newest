<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isLoggedIn() || getUserType() !== 'applicant') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$db = new Database();
$user_id = getUserId();

// Get applicant profile
$stmt = $db->query("SELECT id FROM applicant_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

if (!$profile) {
    echo json_encode(['success' => false, 'message' => 'Profile not found']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$job_id = $data['job_id'] ?? 0;

if (!$job_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid job ID']);
    exit();
}

// Remove saved job
$stmt = $db->query("DELETE FROM saved_jobs WHERE applicant_id = ? AND job_id = ?", [$profile['id'], $job_id]);

if ($stmt) {
    echo json_encode(['success' => true, 'message' => 'Job removed from saved']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to remove job']);
}
