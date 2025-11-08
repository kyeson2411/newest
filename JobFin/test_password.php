<?php
// Test script to generate correct password hash for "test123"

$password = "test123";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: test123\n";
echo "Hash: " . $hash . "\n\n";

// Test if it works
if (password_verify($password, $hash)) {
    echo "✅ Hash verification SUCCESSFUL!\n";
} else {
    echo "❌ Hash verification FAILED!\n";
}

// Test the hash from sample_data.sql
$sample_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
echo "\nTesting sample_data.sql hash:\n";
if (password_verify($password, $sample_hash)) {
    echo "✅ Sample hash works!\n";
} else {
    echo "❌ Sample hash DOES NOT WORK!\n";
    echo "The hash in sample_data.sql is INCORRECT.\n";
}

echo "\n========================================\n";
echo "Use this NEW hash for sample_data.sql:\n";
echo "========================================\n";
echo $hash . "\n";
?>
