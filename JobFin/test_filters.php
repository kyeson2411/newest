<?php
require_once 'config/config.php';
require_once 'config/database.php';

requireApplicant();

$db = new Database();
$user_id = getUserId();

// Get applicant profile
$stmt = $db->query("SELECT * FROM applicant_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

echo "<h1>Filter Debug Test</h1>";
echo "<p>Applicant ID: {$profile['id']}</p>";

// Simulate full-time filter
$employment_type_filter = 'full-time';

// Build query with filters
$where_conditions = ["j.status = 'active'"];
$params = [];

if ($employment_type_filter) {
    $where_conditions[] = "j.employment_type = ?";
    $params[] = $employment_type_filter;
}

echo "<h2>Before array_unshift:</h2>";
echo "<p>Params: " . print_r($params, true) . "</p>";

$jobs_query = "
    SELECT j.id, j.title, j.employment_type, j.description,
           ep.company_name,
           COUNT(DISTINCT CASE WHEN aps.skill_id IS NOT NULL THEN js.skill_id END) as matched_skills,
           COUNT(DISTINCT js.skill_id) as total_job_skills
    FROM jobs j
    JOIN employer_profiles ep ON j.employer_id = ep.id
    LEFT JOIN categories c ON j.category_id = c.id
    LEFT JOIN job_skills js ON j.id = js.job_id
    LEFT JOIN applicant_skills aps ON js.skill_id = aps.skill_id AND aps.applicant_id = ?
    WHERE " . implode(' AND ', $where_conditions) . "
    AND NOT EXISTS (
        SELECT 1 FROM applications a 
        WHERE a.job_id = j.id AND a.applicant_id = ?
    )
    GROUP BY j.id
    ORDER BY matched_skills DESC, j.created_at DESC
";

array_unshift($params, $profile['id'], $profile['id']);

echo "<h2>After array_unshift:</h2>";
echo "<p>Params: " . print_r($params, true) . "</p>";

echo "<h2>SQL Query:</h2>";
echo "<pre>" . htmlspecialchars($jobs_query) . "</pre>";

echo "<h2>WHERE clause built:</h2>";
echo "<pre>" . implode(' AND ', $where_conditions) . "</pre>";

try {
    $jobs = $db->query($jobs_query, $params)->fetchAll();
    
    echo "<h2>Results: " . count($jobs) . " jobs found</h2>";
    
    if (!empty($jobs)) {
        echo "<table border='1' style='border-collapse:collapse;'>";
        echo "<tr><th>ID</th><th>Title</th><th>Employment Type</th><th>Company</th><th>Matched Skills</th></tr>";
        foreach ($jobs as $job) {
            echo "<tr>";
            echo "<td>{$job['id']}</td>";
            echo "<td>" . htmlspecialchars($job['title']) . "</td>";
            echo "<td>{$job['employment_type']}</td>";
            echo "<td>" . htmlspecialchars($job['company_name']) . "</td>";
            echo "<td>{$job['matched_skills']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}

// Now test without the NOT EXISTS clause
echo "<h2>Test 2: Without NOT EXISTS (to see all full-time jobs)</h2>";

$params2 = [];
if ($employment_type_filter) {
    $params2[] = $employment_type_filter;
}

$simple_query = "
    SELECT j.id, j.title, j.employment_type, ep.company_name
    FROM jobs j
    JOIN employer_profiles ep ON j.employer_id = ep.id
    WHERE " . implode(' AND ', $where_conditions) . "
    ORDER BY j.created_at DESC
";

array_unshift($params2, $profile['id']);

$all_jobs = $db->query($simple_query, $params2)->fetchAll();

echo "<p>Found: " . count($all_jobs) . " jobs</p>";
if (!empty($all_jobs)) {
    echo "<table border='1' style='border-collapse:collapse;'>";
    echo "<tr><th>ID</th><th>Title</th><th>Employment Type</th><th>Company</th></tr>";
    foreach ($all_jobs as $job) {
        echo "<tr>";
        echo "<td>{$job['id']}</td>";
        echo "<td>" . htmlspecialchars($job['title']) . "</td>";
        echo "<td>{$job['employment_type']}</td>";
        echo "<td>" . htmlspecialchars($job['company_name']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Check what jobs the user has applied to
echo "<h2>Jobs You've Applied To:</h2>";
$applied = $db->query("
    SELECT a.job_id, j.title, j.employment_type
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    WHERE a.applicant_id = ?
", [$profile['id']])->fetchAll();

if (empty($applied)) {
    echo "<p>You haven't applied to any jobs yet.</p>";
} else {
    echo "<table border='1' style='border-collapse:collapse;'>";
    echo "<tr><th>Job ID</th><th>Title</th><th>Employment Type</th></tr>";
    foreach ($applied as $app) {
        echo "<tr>";
        echo "<td>{$app['job_id']}</td>";
        echo "<td>" . htmlspecialchars($app['title']) . "</td>";
        echo "<td>{$app['employment_type']}</td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>
