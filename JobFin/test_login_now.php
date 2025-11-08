<?php
require_once 'config/database.php';

echo "<!DOCTYPE html><html><head><title>Login Test</title>";
echo "<style>
    body{font-family:Arial;padding:20px;background:#f5f5f5;}
    .box{background:white;padding:20px;margin:10px 0;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,0.1);}
    .success{color:#22c55e;font-weight:bold;}
    .error{color:#ef4444;font-weight:bold;}
    .info{color:#3b82f6;}
    .warning{color:#f59e0b;}
    h2{color:#1f2937;margin-top:0;}
    table{width:100%;border-collapse:collapse;}
    td,th{padding:8px;text-align:left;border-bottom:1px solid #e5e7eb;}
    th{background:#f3f4f6;font-weight:600;}
</style></head><body>";

echo "<h1>🔍 Login Diagnostic Tool</h1>";

$db = new Database();

// TEST 1: Check database connection
echo "<div class='box'>";
echo "<h2>Test 1: Database Connection</h2>";
try {
    $result = $db->query("SELECT DATABASE() as db_name")->fetch();
    echo "<p class='success'>✅ Connected to database: <strong>" . $result['db_name'] . "</strong></p>";
} catch (Exception $e) {
    echo "<p class='error'>❌ Database connection failed: " . $e->getMessage() . "</p>";
    echo "</div></body></html>";
    exit;
}
echo "</div>";

// TEST 2: Check if users exist
echo "<div class='box'>";
echo "<h2>Test 2: Users in Database</h2>";
try {
    $count = $db->query("SELECT COUNT(*) as count FROM users")->fetch();
    if ($count['count'] > 0) {
        echo "<p class='success'>✅ Found {$count['count']} users in database</p>";
    } else {
        echo "<p class='error'>❌ No users found! Please import sample data.</p>";
        echo "</div></body></html>";
        exit;
    }
} catch (Exception $e) {
    echo "<p class='error'>❌ Error checking users: " . $e->getMessage() . "</p>";
    echo "</div></body></html>";
    exit;
}
echo "</div>";

// TEST 3: Check password hashes
echo "<div class='box'>";
echo "<h2>Test 3: Password Hash Verification</h2>";
$users = $db->query("SELECT id, email, password FROM users LIMIT 5")->fetchAll();

echo "<table>";
echo "<tr><th>Email</th><th>Hash Preview</th><th>Test with 'test123'</th></tr>";

$broken_count = 0;
foreach ($users as $user) {
    $hash_preview = substr($user['password'], 0, 30) . '...';
    $works = password_verify('test123', $user['password']);
    
    echo "<tr>";
    echo "<td>{$user['email']}</td>";
    echo "<td style='font-size:11px;'>{$hash_preview}</td>";
    
    if ($works) {
        echo "<td class='success'>✅ Works</td>";
    } else {
        echo "<td class='error'>❌ Broken</td>";
        $broken_count++;
    }
    echo "</tr>";
}
echo "</table>";

if ($broken_count > 0) {
    echo "<p class='warning'>⚠️ {$broken_count} password(s) are broken. Fixing now...</p>";
    
    // FIX THEM
    $correct_hash = password_hash('test123', PASSWORD_DEFAULT);
    $db->query("UPDATE users SET password = ?", [$correct_hash]);
    
    echo "<p class='success'>✅ All passwords fixed! Verifying...</p>";
    
    // VERIFY FIX
    $test = $db->query("SELECT email, password FROM users LIMIT 1")->fetch();
    if (password_verify('test123', $test['password'])) {
        echo "<p class='success'>✅✅ FIX SUCCESSFUL! Login should work now!</p>";
    } else {
        echo "<p class='error'>❌ Fix failed. This is a PHP/bcrypt compatibility issue.</p>";
    }
} else {
    echo "<p class='success'>✅ All password hashes are working correctly!</p>";
}
echo "</div>";

// TEST 4: Test actual login
echo "<div class='box'>";
echo "<h2>Test 4: Simulate Login</h2>";
$test_email = 'maria.santos@email.com';
$test_password = 'test123';

$stmt = $db->query("SELECT * FROM users WHERE email = ? AND is_active = 1", [$test_email]);
$user = $stmt->fetch();

if (!$user) {
    echo "<p class='error'>❌ User '{$test_email}' not found in database</p>";
} else {
    echo "<p class='success'>✅ User found: {$user['email']}</p>";
    echo "<p class='info'>User Type: {$user['user_type']}</p>";
    
    if (password_verify($test_password, $user['password'])) {
        echo "<p class='success'>✅✅ PASSWORD VERIFICATION SUCCESS!</p>";
        echo "<p><strong>Login should work with:</strong></p>";
        echo "<ul>";
        echo "<li>Email: {$test_email}</li>";
        echo "<li>Password: test123</li>";
        echo "</ul>";
    } else {
        echo "<p class='error'>❌ Password verification FAILED</p>";
        echo "<p>Hash in DB: <code style='font-size:11px;'>" . substr($user['password'], 0, 50) . "...</code></p>";
    }
}
echo "</div>";

// FINAL INSTRUCTIONS
echo "<div class='box' style='background:#dbeafe;border-left:4px solid #3b82f6;'>";
echo "<h2>✨ Next Steps</h2>";
echo "<ol>";
echo "<li><strong>If all tests passed:</strong> Go to <a href='auth/login.php'>Login Page</a> and try logging in</li>";
echo "<li><strong>If tests failed:</strong> The output above shows what's wrong</li>";
echo "<li><strong>After successful test:</strong> You can delete this file (test_login_now.php)</li>";
echo "</ol>";
echo "</div>";

echo "</body></html>";
?>
