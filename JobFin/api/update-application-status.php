<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isLoggedIn() || getUserType() !== 'employer') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$db = new Database();
$user_id = getUserId();

// Get employer profile
$stmt = $db->query("SELECT id FROM employer_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

if (!$profile) {
    echo json_encode(['success' => false, 'message' => 'Profile not found']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$application_id = $data['application_id'] ?? 0;
$new_status = $data['status'] ?? '';

if (!$application_id || !$new_status) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit();
}

$valid_statuses = ['pending', 'reviewed', 'shortlisted', 'interview', 'rejected', 'accepted', 'withdrawn'];
if (!in_array($new_status, $valid_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit();
}

// Verify the application belongs to this employer
$verify_query = "
    SELECT a.*, ap.user_id as applicant_user_id, j.title as job_title, ep.company_name
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN applicant_profiles ap ON a.applicant_id = ap.id
    JOIN employer_profiles ep ON j.employer_id = ep.id
    WHERE a.id = ? AND j.employer_id = ?
";
$application = $db->query($verify_query, [$application_id, $profile['id']])->fetch();

if (!$application) {
    echo json_encode(['success' => false, 'message' => 'Application not found']);
    exit();
}

// Validate status transition logic
$current_status = $application['status'];

// Prevent changes to final states
if ($current_status === 'accepted' || $current_status === 'rejected' || $current_status === 'withdrawn') {
    echo json_encode([
        'success' => false, 
        'message' => 'Cannot change status of ' . $current_status . ' applications. This is a final state.'
    ]);
    exit();
}

// Define valid transitions for each status
$valid_transitions = [
    'pending' => ['reviewed', 'shortlisted', 'interview', 'rejected'],
    'reviewed' => ['shortlisted', 'interview', 'rejected'],
    'shortlisted' => ['interview', 'rejected'],
    'interview' => ['accepted', 'rejected']
];

// Check if the transition is valid
if (!isset($valid_transitions[$current_status]) || !in_array($new_status, $valid_transitions[$current_status])) {
    echo json_encode([
        'success' => false,
        'message' => "Invalid status transition from '$current_status' to '$new_status'"
    ]);
    exit();
}

// Update status
$stmt = $db->query("UPDATE applications SET status = ?, updated_at = NOW() WHERE id = ?", [$new_status, $application_id]);

if ($stmt) {
    // NOTE: Automatic withdrawal removed - applicant can now review all accepted offers
    // The applicant will manually choose which offer to accept, then others will be withdrawn
    
    // Create notification for applicant
    $status_messages = [
        'reviewed' => 'Your application has been reviewed by ' . $application['company_name'],
        'shortlisted' => 'You have been shortlisted for ' . $application['job_title'] . ' at ' . $application['company_name'],
        'interview' => 'You have been invited for an interview for ' . $application['job_title'] . ' at ' . $application['company_name'] . '. Please wait for an email from ' . $application['company_name'] . ' for the details of your interview.',
        'accepted' => 'Congratulations! Your application has been accepted for ' . $application['job_title'] . ' at ' . $application['company_name'] . '. Please review this offer in your Applications page. If you have multiple accepted offers, you can compare them before making your final decision.',
        'rejected' => 'Your application for ' . $application['job_title'] . ' at ' . $application['company_name'] . ' was not successful'
    ];
    
    $db->query(
        "INSERT INTO notifications (user_id, type, title, message, link) VALUES (?, 'application_update', ?, ?, ?)",
        [
            $application['applicant_user_id'],
            'Application Update',
            $status_messages[$new_status],
            BASE_URL . '/applicant/my-applications.php'
        ]
    );
    
    echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update status']);
}
