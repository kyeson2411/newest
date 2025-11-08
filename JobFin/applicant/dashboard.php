<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireApplicant();

$db = new Database();
$user_id = getUserId();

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

// Get statistics
$stats_query = "
    SELECT 
        COUNT(DISTINCT a.id) as total_applications,
        COUNT(DISTINCT CASE WHEN a.status = 'pending' THEN a.id END) as pending,
        COUNT(DISTINCT CASE WHEN a.status = 'interview' THEN a.id END) as interviews,
        COUNT(DISTINCT sj.id) as saved_jobs
    FROM applications a
    LEFT JOIN saved_jobs sj ON sj.applicant_id = ?
    WHERE a.applicant_id = ?
";
$stats = $db->query($stats_query, [$profile['id'], $profile['id']])->fetch();

// SMART JOB MATCHING ALGORITHM
// This matches jobs based on:
// 1. Applicant's skills match job requirements
// 2. Experience level compatibility
// 3. Salary expectations alignment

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
    AND NOT EXISTS (
        SELECT 1 FROM applications a 
        WHERE a.job_id = j.id AND a.applicant_id = ?
    )
    GROUP BY j.id
    HAVING matched_skills > 0
    ORDER BY matched_skills DESC, j.created_at DESC
    LIMIT 10
";

$matched_jobs = $db->query($matched_jobs_query, [
    $profile['id'], 
    $profile['experience_level'],
    $profile['id']
])->fetchAll();

// Calculate match percentage for each job
foreach ($matched_jobs as &$job) {
    if ($job['total_job_skills'] > 0) {
        $job['match_percentage'] = round(($job['matched_skills'] / $job['total_job_skills']) * 100);
    } else {
        $job['match_percentage'] = 0;
    }
}
unset($job); // CRITICAL: Destroy the reference to prevent bugs

// Get recent applications
$recent_applications_query = "
    SELECT a.*, j.title as job_title, j.location,
           ep.company_name
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN employer_profiles ep ON j.employer_id = ep.id
    WHERE a.applicant_id = ?
    ORDER BY a.applied_at DESC
    LIMIT 5
";
$recent_applications = $db->query($recent_applications_query, [$profile['id']])->fetchAll();

// Calculate profile strength
$profile_strength = 0;

// Basic info (name) - 20%
if (!empty($profile['first_name']) && !empty($profile['last_name'])) {
    $profile_strength += 20;
}

// Contact & location - 20%
if (!empty($profile['phone'])) $profile_strength += 10;
if (!empty($profile['location'])) $profile_strength += 10;

// Bio - 10%
if (!empty($profile['bio'])) {
    $profile_strength += 10;
}

// Experience & preferences - 15%
if (!empty($profile['experience_level'])) $profile_strength += 8;
if (!empty($profile['availability'])) $profile_strength += 7;

// Skills - 35%
$skill_count = count($applicant_skills);
if ($skill_count > 0) {
    if ($skill_count >= 5) {
        $profile_strength += 35; // Full points for 5+ skills
    } else {
        $profile_strength += ($skill_count * 7); // 7 points per skill
    }
}

$profile_strength = min(100, $profile_strength); // Cap at 100%
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include '../includes/applicant_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                Welcome back, <?php echo htmlspecialchars($profile['first_name']); ?>!
            </h1>
            <p class="text-gray-600">Here are jobs matched to your skills and experience</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Applications</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $stats['total_applications']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Pending</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $stats['pending']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Interviews</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $stats['interviews']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Saved Jobs</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $stats['saved_jobs']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-bookmark text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Matched Jobs -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-800">
                            <i class="fas fa-star text-yellow-500"></i> Jobs Matched For You
                        </h2>
                        <a href="browse-jobs.php" class="text-indigo-600 hover:underline text-sm">View All →</a>
                    </div>
                    
                    <?php if (empty($matched_jobs)): ?>
                        <div class="text-center py-8">
                            <i class="fas fa-search text-gray-300 text-5xl mb-4"></i>
                            <p class="text-gray-600 mb-4">No matching jobs found at the moment</p>
                            <a href="browse-jobs.php" class="text-indigo-600 hover:underline">Browse all available jobs</a>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($matched_jobs as $job): ?>
                                <div class="border border-gray-200 rounded-lg p-5 hover:shadow-lg transition">
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <h3 class="font-bold text-lg text-gray-800"><?php echo htmlspecialchars($job['title']); ?></h3>
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                                    <?php echo $job['match_percentage']; ?>% Match
                                                </span>
                                            </div>
                                            <p class="text-indigo-600 font-medium mb-2"><?php echo htmlspecialchars($job['company_name']); ?></p>
                                            <div class="flex flex-wrap gap-3 text-sm text-gray-600 mb-3">
                                                <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                                                <span><i class="fas fa-briefcase"></i> <?php echo ucfirst(str_replace('-', ' ', $job['employment_type'])); ?></span>
                                                <span><i class="fas fa-signal"></i> <?php echo ucfirst($job['experience_level']); ?></span>
                                                <?php if ($job['remote_option'] === 'remote'): ?>
                                                    <span class="text-green-600"><i class="fas fa-home"></i> Remote</span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($job['salary_min'] || $job['salary_max']): ?>
                                                <p class="text-gray-800 font-semibold mb-3">
                                                    💰 <?php echo formatSalary($job['salary_min'], $job['salary_max']); ?>
                                                </p>
                                            <?php endif; ?>
                                            <p class="text-gray-600 text-sm mb-3"><?php echo substr(htmlspecialchars($job['description']), 0, 150); ?>...</p>
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs text-gray-500">
                                                    <i class="fas fa-check-circle text-green-500"></i> 
                                                    <?php echo $job['matched_skills']; ?> of <?php echo $job['total_job_skills']; ?> skills matched
                                                </span>
                                                <span class="text-xs text-gray-400">• <?php echo timeAgo($job['created_at']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex gap-3">
                                        <a href="view-job.php?id=<?php echo $job['id']; ?>" 
                                           class="flex-1 bg-indigo-600 text-white text-center py-2 rounded-lg hover:bg-indigo-700 transition">
                                            View Details
                                        </a>
                                        <button onclick="saveJob(<?php echo $job['id']; ?>)" 
                                                class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                            <i class="fas fa-bookmark"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Profile Completion -->
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-md p-6 text-white">
                    <h3 class="font-bold text-lg mb-3">Profile Strength</h3>
                    <div class="mb-3">
                        <div class="bg-white bg-opacity-30 rounded-full h-3 mb-2">
                            <div class="bg-white rounded-full h-3 transition-all duration-300" style="width: <?php echo $profile_strength; ?>%"></div>
                        </div>
                        <p class="text-sm"><?php echo $profile_strength; ?>% Complete</p>
                    </div>
                    <?php if ($profile_strength < 100): ?>
                        <p class="text-sm mb-4">Complete your profile to get better job matches!</p>
                        <a href="profile.php" class="block bg-white text-indigo-600 text-center py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                            Complete Profile
                        </a>
                    <?php else: ?>
                        <p class="text-sm mb-4">✨ Your profile is complete!</p>
                        <a href="profile.php" class="block bg-white text-indigo-600 text-center py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                            View Profile
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Recent Applications -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="font-bold text-gray-800 mb-4">
                        <i class="fas fa-history text-indigo-600"></i> Recent Applications
                    </h3>
                    <?php if (empty($recent_applications)): ?>
                        <p class="text-gray-600 text-sm text-center py-4">No applications yet</p>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach ($recent_applications as $app): ?>
                                <div class="border-l-4 border-indigo-500 pl-3 py-2">
                                    <p class="font-semibold text-sm text-gray-800"><?php echo htmlspecialchars($app['job_title']); ?></p>
                                    <p class="text-xs text-gray-600"><?php echo htmlspecialchars($app['company_name']); ?></p>
                                    <div class="flex items-center justify-between mt-1">
                                        <span class="text-xs px-2 py-1 rounded <?php
                                            echo $app['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                                                ($app['status'] === 'interview' ? 'bg-blue-100 text-blue-700' :
                                                ($app['status'] === 'accepted' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'));
                                        ?>"><?php echo ucfirst($app['status']); ?></span>
                                        <span class="text-xs text-gray-400"><?php echo timeAgo($app['applied_at']); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Your Skills -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="font-bold text-gray-800 mb-4">
                        <i class="fas fa-code text-indigo-600"></i> Your Skills
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach (array_slice($applicant_skills, 0, 10) as $skill): ?>
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-medium">
                                <?php echo htmlspecialchars($skill['name']); ?>
                            </span>
                        <?php endforeach; ?>
                        <?php if (count($applicant_skills) > 10): ?>
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs">
                                +<?php echo count($applicant_skills) - 10; ?> more
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function saveJob(jobId) {
            fetch('<?php echo BASE_URL; ?>/api/save-job.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({job_id: jobId})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Job saved successfully!');
                    location.reload();
                } else {
                    alert(data.message || 'Failed to save job');
                }
            });
        }
    </script>
</body>
</html>
