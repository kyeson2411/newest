<?php
// Quick fix - Update all user passwords to "test123"
require_once 'config/config.php';
require_once 'config/database.php';

$db = new Database();

$password = "test123";
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "<h1>Password Fix Script</h1>";
echo "<p>New password hash: <code>" . $hashed_password . "</code></p>";

// Get all users
$users = $db->query("SELECT id, email FROM users")->fetchAll();

if (empty($users)) {
    echo "<p style='color: red;'>⚠️ No users found! Make sure sample_data.sql is imported.</p>";
} else {
    echo "<h3>Updating passwords for all users...</h3>";
    
    foreach ($users as $user) {
        $stmt = $db->query("UPDATE users SET password = ? WHERE id = ?", [$hashed_password, $user['id']]);
        echo "<p>✅ Updated password for: " . htmlspecialchars($user['email']) . "</p>";
    }
    
    echo "<hr>";
    echo "<h3 style='color: green;'>✅ ALL PASSWORDS UPDATED!</h3>";
    echo "<p>All accounts now use password: <strong>test123</strong></p>";
    echo "<hr>";
    echo "<h4>Test Login:</h4>";
    echo "<ul>";
    foreach ($users as $user) {
        echo "<li>Email: <code>" . htmlspecialchars($user['email']) . "</code> | Password: <code>test123</code></li>";
    }
    echo "</ul>";
    echo "<hr>";
    echo "<p><a href='auth/login.php'>Go to Login Page</a></p>";
}
?>
