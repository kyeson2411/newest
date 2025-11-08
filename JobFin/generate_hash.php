<?php
// Generate correct hash for test123
$password = "test123";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h1>Password Hash Generator</h1>";
echo "<p><strong>Password:</strong> test123</p>";
echo "<p><strong>Generated Hash:</strong></p>";
echo "<textarea style='width:100%;height:100px;font-family:monospace;'>" . $hash . "</textarea>";
echo "<p>Copy this hash and use it in sample_data.sql</p>";

// Verify it works
if (password_verify($password, $hash)) {
    echo "<p style='color:green;font-weight:bold;'>✅ Hash verified successfully!</p>";
} else {
    echo "<p style='color:red;font-weight:bold;'>❌ Hash verification failed!</p>";
}

// Also test with a known working hash format
$working_hash = '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFpQnQnMqU8QU4KjBTmGjNJQg4dTUxSy';
echo "<hr>";
echo "<h2>Testing Alternative Hash:</h2>";
echo "<p><strong>Hash:</strong> $working_hash</p>";
if (password_verify($password, $working_hash)) {
    echo "<p style='color:green;font-weight:bold;'>✅ This hash also works for 'test123'!</p>";
    echo "<p>You can use either hash in your SQL file.</p>";
}
?>
