<?php
// Debug Login Issues
require_once 'config/config.php';
require_once 'config/database.php';

echo "<style>body{font-family:Arial;padding:20px;} code{background:#f0f0f0;padding:2px 5px;} .error{color:red;} .success{color:green;} .warning{color:orange;}</style>";
echo "<h1>🔍 Login Debug Tool</h1>";

$db = new Database();

// Check if users exist
echo "<h2>Step 1: Check Users in Database</h2>";
try {
    $users = $db->query("SELECT id, email, user_type, is_active, profile_completed FROM users")->fetchAll();
    
    if (empty($users)) {
        echo "<p class='error'>❌ NO USERS FOUND IN DATABASE!</p>";
        echo "<p>You need to import sample_data.sql first!</p>";
        echo "<p><a href='http://localhost/phpmyadmin'>Go to phpMyAdmin</a> and import the file.</p>";
    } else {
        echo "<p class='success'>✅ Found " . count($users) . " users in database:</p>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Email</th><th>Type</th><th>Active</th><th>Profile Complete</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td><code>" . htmlspecialchars($user['email']) . "</code></td>";
            echo "<td>" . $user['user_type'] . "</td>";
            echo "<td>" . ($user['is_active'] ? '✅ Yes' : '❌ No') . "</td>";
            echo "<td>" . ($user['profile_completed'] ? '✅ Yes' : '❌ No') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p class='error'>❌ Database Error: " . $e->getMessage() . "</p>";
}

// Test password verification
echo "<h2>Step 2: Test Password Verification</h2>";

if (isset($_POST['test_login'])) {
    $test_email = $_POST['test_email'];
    $test_password = $_POST['test_password'];
    
    echo "<h3>Testing Login:</h3>";
    echo "<p>Email: <code>" . htmlspecialchars($test_email) . "</code></p>";
    echo "<p>Password: <code>" . htmlspecialchars($test_password) . "</code></p>";
    
    // Get user from database
    $stmt = $db->query("SELECT * FROM users WHERE email = ?", [$test_email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        echo "<p class='error'>❌ User not found in database!</p>";
        echo "<p>Make sure the email is correct.</p>";
    } else {
        echo "<p class='success'>✅ User found in database!</p>";
        echo "<p>User ID: " . $user['id'] . "</p>";
        echo "<p>Password Hash in DB: <code>" . substr($user['password'], 0, 30) . "...</code></p>";
        
        // Test password
        if (password_verify($test_password, $user['password'])) {
            echo "<h3 class='success'>✅ PASSWORD VERIFICATION SUCCESS!</h3>";
            echo "<p>This login should work. If it doesn't, there may be an issue with the login.php file.</p>";
        } else {
            echo "<h3 class='error'>❌ PASSWORD VERIFICATION FAILED!</h3>";
            echo "<p>The password hash in the database does NOT match 'test123'.</p>";
            echo "<p><strong>SOLUTION:</strong> Click the button below to fix all passwords.</p>";
        }
        
        // Check if user is active
        if (!$user['is_active']) {
            echo "<p class='warning'>⚠️ WARNING: User account is NOT ACTIVE!</p>";
        }
    }
    
    echo "<hr>";
}

// Form to test login
echo "<h3>Test a Login:</h3>";
echo "<form method='POST'>";
echo "<p><label>Email: <input type='email' name='test_email' value='juan.delacruz@email.com' size='40' required></label></p>";
echo "<p><label>Password: <input type='text' name='test_password' value='test123' size='40' required></label></p>";
echo "<p><button type='submit' name='test_login' style='padding:10px 20px;font-size:16px;'>Test Login</button></p>";
echo "</form>";

echo "<hr>";

// Fix passwords button
echo "<h2>Step 3: Fix All Passwords</h2>";

if (isset($_POST['fix_passwords'])) {
    echo "<h3>Fixing passwords...</h3>";
    
    $new_password = "test123";
    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
    
    echo "<p>New hash generated: <code>" . $new_hash . "</code></p>";
    
    try {
        $users = $db->query("SELECT id, email FROM users")->fetchAll();
        
        foreach ($users as $user) {
            $db->query("UPDATE users SET password = ? WHERE id = ?", [$new_hash, $user['id']]);
            echo "<p class='success'>✅ Updated: " . htmlspecialchars($user['email']) . "</p>";
        }
        
        echo "<h3 class='success'>✅ ALL PASSWORDS FIXED!</h3>";
        echo "<p>All accounts now use password: <strong>test123</strong></p>";
        echo "<p><a href='auth/login.php'>Go to Login Page</a></p>";
        
    } catch (Exception $e) {
        echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<form method='POST'>";
    echo "<p>This will update ALL user passwords to: <strong>test123</strong></p>";
    echo "<button type='submit' name='fix_passwords' style='padding:15px 30px;font-size:18px;background:#4CAF50;color:white;border:none;cursor:pointer;'>Fix All Passwords Now</button>";
    echo "</form>";
}

echo "<hr>";
echo "<p><a href='index.php'>← Back to Home</a> | <a href='auth/login.php'>Go to Login Page →</a></p>";
?>
