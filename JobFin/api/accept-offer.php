<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireApplicant();

header('Content-Type: application/json');

$db = new Database();
$user_id = getUserId();

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$application_id = $input['application_id'] ?? null;

if (!$application_id) {
    echo json_encode(['success' => false, 'message' => 'Application ID is required']);
    exit();
}

// Get application and verify ownership
$stmt = $db->query("
    SELECT a.*, ap.user_id as applicant_user_id, j.title as job_title, j.employer_id, ep.company_name
    FROM applications a
    JOIN applicant_profiles ap ON a.applicant_id = ap.id
    JOIN jobs j ON a.job_id = j.id
    JOIN employer_profiles ep ON j.employer_id = ep.id
    WHERE a.id = ?
", [$application_id]);

$application = $stmt->fetch();

if (!$application) {
    echo json_encode(['success' => false, 'message' => 'Application not found']);
    exit();
}

// Verify ownership
if ($application['applicant_user_id'] != $user_id) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Verify application is in accepted status
if ($application['status'] !== 'accepted') {
    echo json_encode(['success' => false, 'message' => 'This application is not in accepted status']);
    exit();
}

// Get all other active applications from this applicant
$other_applications = $db->query("
    SELECT a.id, a.job_id, j.title as job_title, j.employer_id, ep.company_name, ep.user_id as employer_user_id
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN employer_profiles ep ON j.employer_id = ep.id
    WHERE a.applicant_id = ? AND a.id != ? AND a.status NOT IN ('rejected', 'withdrawn')
", [$application['applicant_id'], $application_id])->fetchAll();

// Withdraw all other applications
$withdrawn_count = 0;
foreach ($other_applications as $other_app) {
    // Update application status to withdrawn
    $db->query("
        UPDATE applications 
        SET status = 'withdrawn', 
            notes = 'Applicant accepted a position at " . $application['company_name'] . "', 
            updated_at = NOW() 
        WHERE id = ?
    ", [$other_app['id']]);
    
    // Notify the employer
    $db->query(
        "INSERT INTO notifications (user_id, type, title, message, link) VALUES (?, 'application_update', ?, ?, ?)",
        [
            $other_app['employer_user_id'],
            'Application Withdrawn',
            'The applicant for ' . $other_app['job_title'] . ' has withdrawn their application as they have accepted a position at ' . $application['company_name'] . '.',
            BASE_URL . '/employer/applications.php'
        ]
    );
    
    $withdrawn_count++;
}

// Notify the applicant about the successful acceptance
$db->query(
    "INSERT INTO notifications (user_id, type, title, message, link) VALUES (?, 'success', ?, ?, ?)",
    [
        $user_id,
        'Offer Accepted!',
        'You have successfully accepted the offer for ' . $application['job_title'] . ' at ' . $application['company_name'] . '. ' . ($withdrawn_count > 0 ? $withdrawn_count . ' other application(s) have been automatically withdrawn.' : '') . ' Please expect an email from the company regarding your start date and onboarding process.',
        BASE_URL . '/applicant/my-applications.php'
    ]
);

echo json_encode([
    'success' => true,
    'message' => 'Congratulations! You have accepted the offer for ' . $application['job_title'] . ' at ' . $application['company_name'] . '.' . ($withdrawn_count > 0 ? "\n\n" . $withdrawn_count . ' other application(s) have been withdrawn.' : ''),
    'withdrawn_count' => $withdrawn_count
]);
