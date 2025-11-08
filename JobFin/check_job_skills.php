<?php
require_once 'config/config.php';
require_once 'config/database.php';

$db = new Database();

echo "<h1>Job Skills Duplicate Check</h1>";

// Check for duplicate job_skills entries
echo "<h2>Duplicate Entries in job_skills Table</h2>";
$dup_skills = $db->query("
    SELECT job_id, skill_id, COUNT(*) as count 
    FROM job_skills 
    GROUP BY job_id, skill_id 
    HAVING count > 1
")->fetchAll();

if (empty($dup_skills)) {
    echo "<p style='color:green;'>✓ No duplicate job_skills entries found</p>";
} else {
    echo "<p style='color:red;'>✗ Found duplicate job_skills entries:</p>";
    echo "<table border='1' style='border-collapse:collapse;'>";
    echo "<tr><th>Job ID</th><th>Skill ID</th><th>Count</th></tr>";
    foreach ($dup_skills as $dup) {
        echo "<tr>";
        echo "<td>" . $dup['job_id'] . "</td>";
        echo "<td>" . $dup['skill_id'] . "</td>";
        echo "<td>" . $dup['count'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Show all job_skills for Job ID 1
echo "<h2>All Skills for Job ID 1 (Senior PHP Developer)</h2>";
$job1_skills = $db->query("
    SELECT js.*, s.name as skill_name 
    FROM job_skills js
    JOIN skills s ON js.skill_id = s.id
    WHERE js.job_id = 1
    ORDER BY js.skill_id
")->fetchAll();

echo "<table border='1' style='border-collapse:collapse;'>";
echo "<tr><th>ID</th><th>Job ID</th><th>Skill ID</th><th>Skill Name</th><th>Required</th><th>Min Proficiency</th></tr>";
foreach ($job1_skills as $skill) {
    echo "<tr>";
    echo "<td>" . $skill['id'] . "</td>";
    echo "<td>" . $skill['job_id'] . "</td>";
    echo "<td>" . $skill['skill_id'] . "</td>";
    echo "<td>" . htmlspecialchars($skill['skill_name']) . "</td>";
    echo "<td>" . $skill['is_required'] . "</td>";
    echo "<td>" . $skill['minimum_proficiency'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Raw query test - exactly as in dashboard
echo "<h2>Raw Dashboard Query Test</h2>";

// Get Juan's profile (assuming user_id from session)
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $profile = $db->query("SELECT * FROM applicant_profiles WHERE user_id = ?", [$user_id])->fetch();
    
    if ($profile) {
        $skills_stmt = $db->query("
            SELECT s.id 
            FROM applicant_skills aps
            JOIN skills s ON aps.skill_id = s.id
            WHERE aps.applicant_id = ?
        ", [$profile['id']]);
        $applicant_skills = $skills_stmt->fetchAll();
        $skill_ids = array_column($applicant_skills, 'id');
        
        echo "<p>Applicant ID: " . $profile['id'] . "</p>";
        echo "<p>Experience Level: " . $profile['experience_level'] . "</p>";
        echo "<p>Skill IDs: " . implode(', ', $skill_ids) . "</p>";
        
        // Execute the EXACT query from dashboard
        $sql = "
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
        
        echo "<h3>SQL Query:</h3>";
        echo "<pre>" . htmlspecialchars($sql) . "</pre>";
        
        $matched_jobs = $db->query($sql, [
            $profile['id'], 
            $profile['experience_level'],
            $profile['id']
        ])->fetchAll();
        
        echo "<h3>Results: " . count($matched_jobs) . " jobs</h3>";
        echo "<table border='1' style='border-collapse:collapse;'>";
        echo "<tr><th>Index</th><th>Job ID</th><th>Title</th><th>Company</th><th>Matched</th><th>Required</th></tr>";
        foreach ($matched_jobs as $idx => $job) {
            echo "<tr>";
            echo "<td>" . $idx . "</td>";
            echo "<td>" . $job['id'] . "</td>";
            echo "<td>" . htmlspecialchars($job['title']) . "</td>";
            echo "<td>" . htmlspecialchars($job['company_name']) . "</td>";
            echo "<td>" . $job['matched_skills'] . "</td>";
            echo "<td>" . $job['required_skills'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}
?>
