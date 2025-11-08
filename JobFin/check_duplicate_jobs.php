<?php
// Check for duplicate jobs in the database
require_once 'config/config.php';
require_once 'config/database.php';

$db = new Database();

echo "<style>body{font-family:Arial;padding:20px;} table{border-collapse:collapse;width:100%;} th,td{border:1px solid #ddd;padding:8px;text-align:left;} th{background:#4CAF50;color:white;}</style>";
echo "<h1>🔍 Check for Duplicate Jobs</h1>";

// Get all jobs
$jobs = $db->query("SELECT id, employer_id, title, status, created_at FROM jobs ORDER BY title, created_at")->fetchAll();

echo "<h2>All Jobs in Database (" . count($jobs) . " total):</h2>";
echo "<table>";
echo "<tr><th>ID</th><th>Employer ID</th><th>Title</th><th>Status</th><th>Created At</th></tr>";
foreach ($jobs as $job) {
    echo "<tr>";
    echo "<td>" . $job['id'] . "</td>";
    echo "<td>" . $job['employer_id'] . "</td>";
    echo "<td>" . htmlspecialchars($job['title']) . "</td>";
    echo "<td>" . $job['status'] . "</td>";
    echo "<td>" . $job['created_at'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Check for duplicates by title
echo "<h2>Duplicate Check (Same Title):</h2>";
$duplicates = $db->query("
    SELECT title, COUNT(*) as count, GROUP_CONCAT(id) as job_ids
    FROM jobs
    GROUP BY title
    HAVING count > 1
")->fetchAll();

if (empty($duplicates)) {
    echo "<p style='color:green;'>✅ No duplicate job titles found!</p>";
} else {
    echo "<p style='color:red;'>❌ Found duplicate job titles:</p>";
    echo "<table>";
    echo "<tr><th>Title</th><th>Count</th><th>Job IDs</th></tr>";
    foreach ($duplicates as $dup) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($dup['title']) . "</td>";
        echo "<td>" . $dup['count'] . "</td>";
        echo "<td>" . $dup['job_ids'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>🔧 Fix Duplicate Jobs:</h3>";
    echo "<form method='POST'>";
    echo "<p>This will delete duplicate jobs, keeping only the oldest one of each title.</p>";
    echo "<button type='submit' name='fix_duplicates' style='padding:10px 20px;background:red;color:white;border:none;cursor:pointer;'>Delete Duplicate Jobs</button>";
    echo "</form>";
}

// Fix duplicates if requested
if (isset($_POST['fix_duplicates'])) {
    echo "<hr><h2>Fixing Duplicates...</h2>";
    
    $duplicates = $db->query("
        SELECT title, MIN(id) as keep_id, GROUP_CONCAT(id) as all_ids
        FROM jobs
        GROUP BY title
        HAVING COUNT(*) > 1
    ")->fetchAll();
    
    foreach ($duplicates as $dup) {
        $all_ids = explode(',', $dup['all_ids']);
        $keep_id = $dup['keep_id'];
        
        foreach ($all_ids as $id) {
            if ($id != $keep_id) {
                // Delete job_skills first (foreign key)
                $db->query("DELETE FROM job_skills WHERE job_id = ?", [$id]);
                // Delete applications
                $db->query("DELETE FROM applications WHERE job_id = ?", [$id]);
                // Delete saved jobs
                $db->query("DELETE FROM saved_jobs WHERE job_id = ?", [$id]);
                // Delete the job
                $db->query("DELETE FROM jobs WHERE id = ?", [$id]);
                
                echo "<p style='color:green;'>✅ Deleted duplicate job ID: $id (kept ID: $keep_id)</p>";
            }
        }
    }
    
    echo "<h3 style='color:green;'>✅ All duplicates removed!</h3>";
    echo "<p><a href='check_duplicate_jobs.php'>Refresh Page</a></p>";
}

echo "<hr>";
echo "<p><a href='index.php'>← Back to Home</a> | <a href='applicant/dashboard.php'>Go to Dashboard →</a></p>";
?>
