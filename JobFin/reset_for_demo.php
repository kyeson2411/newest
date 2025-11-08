<?php
/**
 * RESET FOR DEMO
 * Run this to reset the system for a fresh demo/presentation
 */

echo "<h1>Reset System for Demo</h1>";

$files_to_delete = [
    __DIR__ . '/.password_migrated',
    __DIR__ . '/.setup_complete'
];

echo "<h2>Deleting migration markers...</h2>";
foreach ($files_to_delete as $file) {
    if (file_exists($file)) {
        unlink($file);
        echo "<p style='color:green;'>✅ Deleted: " . basename($file) . "</p>";
    } else {
        echo "<p style='color:gray;'>⚪ Not found: " . basename($file) . "</p>";
    }
}

echo "<hr>";
echo "<h2>✅ System Reset Complete!</h2>";
echo "<p>Now you can:</p>";
echo "<ol>";
echo "<li>Drop and re-import the database</li>";
echo "<li>Visit <a href='index.php'>homepage</a></li>";
echo "<li>Login works automatically!</li>";
echo "</ol>";
echo "<p><strong>The password fix will happen invisibly on first page load.</strong></p>";
?>
