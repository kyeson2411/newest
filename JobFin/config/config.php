<?php
session_start();

// Application configuration
define('APP_NAME', 'JobFinder');
define('BASE_URL', 'http://localhost/JobFin');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB

// Note: Password auto-fix is now handled in login.php
// This ensures it works even after importing new data

// Ensure upload directories exist
$upload_dirs = ['resumes', 'profiles', 'logos'];
foreach ($upload_dirs as $dir) {
    $path = UPLOAD_DIR . $dir;
    if (!file_exists($path)) {
        mkdir($path, 0777, true);
    }
}

// Timezone
date_default_timezone_set('UTC');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper functions
function redirect($path) {
    header("Location: " . BASE_URL . "/" . $path);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getUserType() {
    return $_SESSION['user_type'] ?? null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('auth/login.php');
    }
}

function requireApplicant() {
    requireLogin();
    if (getUserType() !== 'applicant') {
        redirect('index.php');
    }
}

function requireEmployer() {
    requireLogin();
    if (getUserType() !== 'employer') {
        redirect('index.php');
    }
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    if ($diff < 2592000) return floor($diff / 604800) . ' weeks ago';
    return formatDate($datetime);
}

function formatSalary($min, $max, $currency = 'PHP') {
    // Currency symbols
    $symbols = [
        'USD' => '$',
        'PHP' => '₱',
        'EUR' => '€',
        'GBP' => '£'
    ];
    
    $symbol = $symbols[$currency] ?? $currency . ' ';
    
    if ($min && $max) {
        return $symbol . number_format($min) . ' - ' . $symbol . number_format($max);
    } elseif ($min) {
        return $symbol . number_format($min) . '+';
    }
    return 'Negotiable';
}

function uploadFile($file, $directory, $allowed_types = ['pdf', 'doc', 'docx']) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error'];
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File too large. Maximum 5MB allowed.'];
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    $filename = uniqid() . '_' . time() . '.' . $ext;
    $filepath = UPLOAD_DIR . $directory . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $filepath];
    }
    
    return ['success' => false, 'message' => 'Failed to move uploaded file'];
}

function deleteFile($filepath) {
    if (file_exists($filepath)) {
        unlink($filepath);
    }
}
