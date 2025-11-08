<?php
require_once 'config/config.php';
require_once 'config/database.php';

// Login as applicant ID 2 (Juan Dela Cruz - senior level)
$user_id = 2; // Change this to test different users

$db = new Database();

// Get applicant profile
$stmt = $db->query("SELECT * FROM applicant_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

// Get applicant skills
$skills_stmt = $db->query("
    SELECT s.*, aps.proficiency_level 
    FROM applicant_skills aps
    JOIN skills s ON aps.skill_id = s.id
    WHERE aps.applicant_id = ?
", [$profile['id']]);
$applicant_skills = $skills_stmt->fetchAll();
$skill_ids = array_column($applicant_skills, 'id');

echo "<h1>Dashboard Debug for User ID: $user_id</h1>";
echo "<h2>Profile: " . $profile['first_name'] . " " . $profile['last_name'] . "</h2>";
echo "<p>Experience Level: " . $profile['experience_level'] . "</p>";
echo "<p>Skills: " . count($applicant_skills) . "</p>";

echo "<h2>Running Matched Jobs Query...</h2>";

$matched_jobs_query = "
    SELECT j.id, j.title, j.description, j.requirements, j.responsibilities, 
           j.experience_level, j.employment_type, j.location, j.remote_option,
           j.salary_min, j.salary_max, j.salary_currency, j.benefits,
           j.application_deadline, j.positions_available, j.views_count,
           j.status, j.created_at, j.updated_at,
           c.name as category_name,
           ep.company_name,
           ep.logo_path,
           COUNT(DISTINCT CASE WHEN aps.skill_id IS NOT NULL THEN js.skill_id END) as matched_skills,
           COUNT(DISTINCT CASE WHEN js.is_required = 1 THEN js.skill_id END) as required_skills,
           COUNT(DISTINCT CASE WHEN js.is_required = 1 AND aps.skill_id IS NOT NULL THEN js.skill_id END) as matched_required_skills,
           (SELECT COUNT(*) FROM job_skills WHERE job_id = j.id) as total_job_skills
    FROM jobs j
    JOIN employer_profiles ep ON j.employer_id = ep.id
    LEFT JOIN categories c ON j.category_id = c.id
    LEFT JOIN job_skills js ON j.id = js.job_id
    LEFT JOIN applicant_skills aps ON js.skill_id = aps.skill_id AND aps.applicant_id = ?
    WHERE j.status = 'active'
    AND (j.application_deadline IS NULL OR j.application_deadline >= CURDATE())
    AND j.experience_level = ?
    " . (!empty($skill_ids) ? "AND js.skill_id IN (" . implode(',', $skill_ids) . ")" : "") . "
    AND NOT EXISTS (
        SELECT 1 FROM applications a 
        WHERE a.job_id = j.id AND a.applicant_id = ?
    )
    GROUP BY j.id
    HAVING matched_required_skills = required_skills
    AND matched_skills > 0
    ORDER BY matched_skills DESC, j.created_at DESC
    LIMIT 10
";

$matched_jobs = $db->query($matched_jobs_query, [
    $profile['id'], 
    $profile['experience_level'],
    $profile['id']
])->fetchAll();

echo "<h2>Results: " . count($matched_jobs) . " jobs found</h2>";

echo "<table border='1' cellpadding='10' style='border-collapse:collapse;width:100%;'>";
echo "<tr style='background:#4CAF50;color:white;'>";
echo "<th>Row #</th><th>Job ID</th><th>Title</th><th>Company</th><th>Matched Skills</th><th>Total Skills</th><th>Match %</th>";
echo "</tr>";

$row_num = 1;
foreach ($matched_jobs as $job) {
    $match_percentage = $job['total_job_skills'] > 0 ? round(($job['matched_skills'] / $job['total_job_skills']) * 100) : 0;
    echo "<tr>";
    echo "<td>" . $row_num++ . "</td>";
    echo "<td>" . $job['id'] . "</td>";
    echo "<td>" . htmlspecialchars($job['title']) . "</td>";
    echo "<td>" . htmlspecialchars($job['company_name']) . "</td>";
    echo "<td>" . $job['matched_skills'] . "</td>";
    echo "<td>" . $job['total_job_skills'] . "</td>";
    echo "<td>" . $match_percentage . "%</td>";
    echo "</tr>";
}
echo "</table>";

// Check for actual database duplicates
echo "<h2>Check for Duplicate Jobs in Database</h2>";
$dup_check = $db->query("
    SELECT title, employer_id, COUNT(*) as count, GROUP_CONCAT(id) as job_ids
    FROM jobs
    WHERE status = 'active'
    GROUP BY title, employer_id
    HAVING count > 1
")->fetchAll();

if (empty($dup_check)) {
    echo "<p style='color:green;'>✅ No duplicate jobs found in database</p>";
} else {
    echo "<p style='color:red;'>❌ Duplicate jobs found:</p>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Title</th><th>Employer ID</th><th>Count</th><th>Job IDs</th></tr>";
    foreach ($dup_check as $dup) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($dup['title']) . "</td>";
        echo "<td>" . $dup['employer_id'] . "</td>";
        echo "<td>" . $dup['count'] . "</td>";
        echo "<td>" . $dup['job_ids'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<hr>";
echo "<p><a href='applicant/dashboard.php'>View Actual Dashboard</a></p>";
?>
