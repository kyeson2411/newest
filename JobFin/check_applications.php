<?php
require_once 'config/config.php';
require_once 'config/database.php';

$db = new Database();

// Get all applications and show their status
$apps = $db->query("
    SELECT a.id, a.status, a.notes, j.title as job_title, ap.first_name, ap.last_name
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN applicant_profiles ap ON a.applicant_id = ap.id
    ORDER BY a.id DESC
    LIMIT 10
")->fetchAll();

echo "<h2>Application Status Check</h2>";
echo "<style>
    body{font-family:Arial;padding:20px;}
    table{width:100%;border-collapse:collapse;margin-top:20px;}
    th,td{border:1px solid #ddd;padding:12px;text-align:left;}
    th{background:#4f46e5;color:white;}
    .withdrawn{background:#f3f4f6;}
    .accepted{background:#d1fae5;}
    .pending{background:#fef3c7;}
</style>";

echo "<table>";
echo "<tr><th>ID</th><th>Applicant</th><th>Job</th><th>Status</th><th>Notes</th></tr>";

foreach ($apps as $app) {
    $class = $app['status'];
    echo "<tr class='$class'>";
    echo "<td>{$app['id']}</td>";
    echo "<td>{$app['first_name']} {$app['last_name']}</td>";
    echo "<td>{$app['job_title']}</td>";
    echo "<td><strong>{$app['status']}</strong></td>";
    echo "<td>" . htmlspecialchars(substr($app['notes'] ?? '', 0, 50)) . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<hr>";
echo "<h3>Test Update</h3>";

// Try to manually update one to withdrawn
$test_app = $apps[0] ?? null;
if ($test_app && $test_app['status'] !== 'withdrawn') {
    echo "<p>Testing: Updating application ID {$test_app['id']} to withdrawn...</p>";
    
    $result = $db->query(
        "UPDATE applications SET status = 'withdrawn', notes = 'TEST: Manual withdrawal' WHERE id = ?",
        [$test_app['id']]
    );
    
    if ($result) {
        echo "<p style='color:green;'>✅ Update query executed</p>";
        
        // Check what's actually in the database now
        $check = $db->query("SELECT status, notes FROM applications WHERE id = ?", [$test_app['id']])->fetch();
        echo "<p>Status in DB now: <strong>{$check['status']}</strong></p>";
        echo "<p>Notes in DB now: {$check['notes']}</p>";
    } else {
        echo "<p style='color:red;'>❌ Update failed</p>";
    }
}

echo "<p><a href='applicant/my-applications.php'>← Back to My Applications</a></p>";
?>
