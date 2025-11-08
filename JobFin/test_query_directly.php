<?php
require_once 'config/config.php';
require_once 'config/database.php';

requireApplicant();

$db = new Database();
$user_id = getUserId();

// Get applicant profile
$stmt = $db->query("SELECT * FROM applicant_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

// Get applicant skills
$skills_stmt = $db->query("
    SELECT s.id 
    FROM applicant_skills aps
    JOIN skills s ON aps.skill_id = s.id
    WHERE aps.applicant_id = ?
", [$profile['id']]);
$applicant_skills = $skills_stmt->fetchAll();
$skill_ids = array_column($applicant_skills, 'id');

echo "<h1>Direct Query Test</h1>";
echo "<p>Applicant ID: {$profile['id']}</p>";
echo "<p>Experience: {$profile['experience_level']}</p>";
echo "<p>Skills: " . implode(', ', $skill_ids) . "</p>";

// Build the query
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

echo "<h2>Executing Query...</h2>";

$result = $db->query($matched_jobs_query, [
    $profile['id'], 
    $profile['experience_level'],
    $profile['id']
]);

echo "<h2>Calling fetchAll()...</h2>";
$matched_jobs = $result->fetchAll();

echo "<h2>BEFORE match percentage loop:</h2>";
echo "<p>Count: " . count($matched_jobs) . "</p>";
echo "<table border='1'><tr><th>Index</th><th>ID</th><th>Title</th></tr>";
foreach ($matched_jobs as $idx => $job) {
    echo "<tr><td>$idx</td><td>{$job['id']}</td><td>" . htmlspecialchars($job['title']) . "</td></tr>";
}
echo "</table>";

// Calculate match percentage for each job
echo "<h2>Running match percentage loop...</h2>";
foreach ($matched_jobs as &$job) {
    if ($job['total_job_skills'] > 0) {
        $job['match_percentage'] = round(($job['matched_skills'] / $job['total_job_skills']) * 100);
    } else {
        $job['match_percentage'] = 0;
    }
    echo "<p>Processing Job ID: {$job['id']} - {$job['title']}</p>";
}
unset($job);

echo "<h2>AFTER match percentage loop:</h2>";
echo "<p>Count: " . count($matched_jobs) . "</p>";
echo "<table border='1'><tr><th>Index</th><th>ID</th><th>Title</th><th>Match %</th></tr>";
foreach ($matched_jobs as $idx => $job) {
    echo "<tr><td>$idx</td><td>{$job['id']}</td><td>" . htmlspecialchars($job['title']) . "</td><td>{$job['match_percentage']}%</td></tr>";
}
echo "</table>";

echo "<h2>Full Array Dump:</h2>";
echo "<pre>";
print_r($matched_jobs);
echo "</pre>";
?>
