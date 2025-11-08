<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireEmployer();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $user_id = getUserId();
    $application_id = $_POST['application_id'] ?? null;
    
    if ($application_id) {
        // Verify the application belongs to this employer's jobs
        $stmt = $db->query("
            SELECT a.*, j.employer_id, ep.id as employer_profile_id
            FROM applications a
            JOIN jobs j ON a.job_id = j.id
            JOIN employer_profiles ep ON j.employer_id = ep.id
            WHERE a.id = ? AND ep.user_id = ?
        ", [$application_id, $user_id]);
        
        $application = $stmt->fetch();
        
        if ($application) {
            // Mark as dismissed (we'll add a dismissed status)
            $db->query("UPDATE applications SET status = 'dismissed' WHERE id = ?", [$application_id]);
            
            $_SESSION['success_message'] = 'Application dismissed successfully.';
        } else {
            $_SESSION['error_message'] = 'Application not found or unauthorized.';
        }
    }
}

redirect('employer/applications.php');
