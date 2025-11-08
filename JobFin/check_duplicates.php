<?php
require_once 'config/config.php';
require_once 'config/database.php';

$db = new Database();

echo "<h1>Database Duplicate Check</h1>";

// Check for duplicate job records
echo "<h2>1. Check for Duplicate Job IDs</h2>";
$dup_jobs = $db->query("
    SELECT id, title, employer_id, COUNT(*) as count 
    FROM jobs 
    GROUP BY id 
    HAVING count > 1
")->fetchAll();

if (empty($dup_jobs)) {
    echo "<p style='color:green;'>✓ No duplicate job IDs found</p>";
} else {
    echo "<p style='color:red;'>✗ Found duplicate job IDs:</p>";
    echo "<pre>" . print_r($dup_jobs, true) . "</pre>";
}

// Check for duplicate job titles from same employer
echo "<h2>2. Check for Duplicate Job Titles (Same Employer)</h2>";
$dup_titles = $db->query("
    SELECT title, employer_id, COUNT(*) as count, GROUP_CONCAT(id) as job_ids
    FROM jobs 
    GROUP BY title, employer_id 
    HAVING count > 1
")->fetchAll();

if (empty($dup_titles)) {
    echo "<p style='color:green;'>✓ No duplicate job titles from same employer</p>";
} else {
    echo "<p style='color:red;'>✗ Found duplicate job titles:</p>";
    echo "<table border='1' style='border-collapse:collapse;'>";
    echo "<tr><th>Title</th><th>Employer ID</th><th>Count</th><th>Job IDs</th></tr>";
    foreach ($dup_titles as $dup) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($dup['title']) . "</td>";
        echo "<td>" . $dup['employer_id'] . "</td>";
        echo "<td>" . $dup['count'] . "</td>";
        echo "<td>" . $dup['job_ids'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Show all active Senior PHP Developer jobs
echo "<h2>3. All 'Senior PHP Developer' Jobs</h2>";
$senior_php = $db->query("
    SELECT j.id, j.title, j.employer_id, ep.company_name, j.status, j.created_at 
    FROM jobs j
    JOIN employer_profiles ep ON j.employer_id = ep.id
    WHERE j.title = 'Senior PHP Developer'
")->fetchAll();

echo "<table border='1' style='border-collapse:collapse;'>";
echo "<tr><th>Job ID</th><th>Title</th><th>Employer ID</th><th>Company</th><th>Status</th><th>Created</th></tr>";
foreach ($senior_php as $job) {
    echo "<tr>";
    echo "<td>" . $job['id'] . "</td>";
    echo "<td>" . htmlspecialchars($job['title']) . "</td>";
    echo "<td>" . $job['employer_id'] . "</td>";
    echo "<td>" . htmlspecialchars($job['company_name']) . "</td>";
    echo "<td>" . $job['status'] . "</td>";
    echo "<td>" . $job['created_at'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test the actual dashboard query
echo "<h2>4. Dashboard Query Results (for Juan - user_id assumed to be in session)</h2>";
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
        
        $matched_jobs_query = "
            SELECT j.id, j.title, ep.company_name,
                   COUNT(DISTINCT CASE WHEN aps.skill_id IS NOT NULL THEN js.skill_id END) as matched_skills,
                   COUNT(DISTINCT CASE WHEN js.is_required = 1 THEN js.skill_id END) as required_skills,
                   COUNT(DISTINCT CASE WHEN js.is_required = 1 AND aps.skill_id IS NOT NULL THEN js.skill_id END) as matched_required_skills
            FROM jobs j
            JOIN employer_profiles ep ON j.employer_id = ep.id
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
            ORDER BY matched_skills DESC, j.created_at DESC
            LIMIT 10
        ";
        
        $matched_jobs = $db->query($matched_jobs_query, [
            $profile['id'], 
            $profile['experience_level'],
            $profile['id']
        ])->fetchAll();
        
        echo "<p>Profile: " . htmlspecialchars($profile['first_name']) . " (Experience: " . $profile['experience_level'] . ")</p>";
        echo "<p>Found: " . count($matched_jobs) . " matched jobs</p>";
        
        echo "<table border='1' style='border-collapse:collapse;'>";
        echo "<tr><th>Job ID</th><th>Title</th><th>Company</th><th>Matched Skills</th><th>Required Skills</th></tr>";
        foreach ($matched_jobs as $job) {
            echo "<tr>";
            echo "<td>" . $job['id'] . "</td>";
            echo "<td>" . htmlspecialchars($job['title']) . "</td>";
            echo "<td>" . htmlspecialchars($job['company_name']) . "</td>";
            echo "<td>" . $job['matched_skills'] . "</td>";
            echo "<td>" . $job['required_skills'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} else {
    echo "<p style='color:orange;'>Not logged in - cannot test dashboard query</p>";
}
?>
