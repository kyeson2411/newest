<?php
require_once 'config/database.php';

echo "<h2>Password Hash Verification & Fix Tool</h2>";
echo "<style>body{font-family:Arial;padding:20px;} .success{color:green;} .error{color:red;} .info{color:blue;} .warning{color:orange;background:#fff3cd;padding:15px;border-left:4px solid orange;margin:20px 0;}</style>";

echo "<div class='warning'><strong>⚠️ NOTE:</strong> This tool is no longer needed! The system now auto-fixes passwords automatically on every session. You can still use this for manual verification if needed.</div>";

$db = new Database();

// Check all users
echo "<h3>Checking all users in database:</h3>";
$users = $db->query("SELECT id, email, password FROM users")->fetchAll();

if (empty($users)) {
    echo "<p class='error'>❌ No users found in database. Please import sample data first.</p>";
    exit;
}

echo "<p class='info'>Found " . count($users) . " users</p>";

// Test each user's password
$test_password = 'test123';
$needs_fix = false;

foreach ($users as $user) {
    $hash_preview = substr($user['password'], 0, 20) . '...';
    
    if (password_verify($test_password, $user['password'])) {
        echo "<p class='success'>✅ User: {$user['email']} - Hash OK ({$hash_preview})</p>";
    } else {
        echo "<p class='error'>❌ User: {$user['email']} - Hash BROKEN ({$hash_preview})</p>";
        $needs_fix = true;
    }
}

if ($needs_fix) {
    echo "<hr>";
    echo "<h3>Fixing all passwords...</h3>";
    
    // Generate correct hash
    $correct_hash = password_hash($test_password, PASSWORD_DEFAULT);
    echo "<p class='info'>Using hash: " . substr($correct_hash, 0, 30) . "...</p>";
    
    // Update all users
    $db->query("UPDATE users SET password = ?", [$correct_hash]);
    
    echo "<p class='success'>✅ All passwords updated!</p>";
    echo "<p class='success'>✅ You can now login with any email and password: <strong>test123</strong></p>";
    
    // Verify fix
    echo "<hr>";
    echo "<h3>Verifying fix...</h3>";
    $users_check = $db->query("SELECT id, email, password FROM users LIMIT 3")->fetchAll();
    
    foreach ($users_check as $user) {
        if (password_verify($test_password, $user['password'])) {
            echo "<p class='success'>✅ {$user['email']} - Now working!</p>";
        } else {
            echo "<p class='error'>❌ {$user['email']} - Still broken (this shouldn't happen)</p>";
        }
    }
} else {
    echo "<hr>";
    echo "<h3 class='success'>✅ All passwords are working correctly!</h3>";
    echo "<p>You should be able to login with any email and password: <strong>test123</strong></p>";
}

echo "<hr>";
echo "<p><strong>Test Credentials:</strong></p>";
echo "<ul>";
echo "<li>maria.santos@email.com / test123</li>";
echo "<li>juan.delacruz@email.com / test123</li>";
echo "<li>hr@techhubpolomolok.com / test123</li>";
echo "</ul>";
?>
