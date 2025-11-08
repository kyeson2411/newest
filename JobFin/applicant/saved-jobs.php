<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireApplicant();

$db = new Database();
$user_id = getUserId();

// Get applicant profile
$stmt = $db->query("SELECT * FROM applicant_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

// Get saved jobs
$saved_jobs_query = "
    SELECT j.*, sj.created_at as saved_at,
           c.name as category_name,
           ep.company_name, ep.logo_path,
           (SELECT COUNT(*) FROM applications WHERE job_id = j.id AND applicant_id = ?) as has_applied
    FROM saved_jobs sj
    JOIN jobs j ON sj.job_id = j.id
    JOIN employer_profiles ep ON j.employer_id = ep.id
    LEFT JOIN categories c ON j.category_id = c.id
    WHERE sj.applicant_id = ?
    ORDER BY sj.created_at DESC
";
$saved_jobs = $db->query($saved_jobs_query, [$profile['id'], $profile['id']])->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Jobs - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/applicant_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-bookmark text-purple-600"></i> Saved Jobs
            </h1>
            <p class="text-gray-600">Jobs you've bookmarked for later</p>
        </div>

        <?php if (empty($saved_jobs)): ?>
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <i class="fas fa-bookmark text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">No saved jobs yet</h3>
                <p class="text-gray-600 mb-6">Start saving jobs you're interested in to view them here</p>
                <a href="browse-jobs.php" class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-search"></i> Browse Jobs
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <?php foreach ($saved_jobs as $job): ?>
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <h3 class="text-xl font-bold text-gray-800">
                                        <?php echo htmlspecialchars($job['title']); ?>
                                    </h3>
                                    <?php if ($job['has_applied']): ?>
                                        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded">
                                            Applied
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-indigo-600 font-semibold mb-3">
                                    <?php echo htmlspecialchars($job['company_name']); ?>
                                </p>
                            </div>
                            <button onclick="unsaveJob(<?php echo $job['id']; ?>)" 
                                    class="text-purple-600 hover:text-purple-700" title="Remove">
                                <i class="fas fa-bookmark text-2xl"></i>
                            </button>
                        </div>

                        <div class="flex flex-wrap gap-3 text-sm text-gray-600 mb-4">
                            <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                            <span><i class="fas fa-briefcase"></i> <?php echo ucfirst(str_replace('-', ' ', $job['employment_type'])); ?></span>
                            <span><i class="fas fa-signal"></i> <?php echo ucfirst($job['experience_level']); ?></span>
                            <?php if ($job['remote_option'] === 'remote'): ?>
                                <span class="text-green-600"><i class="fas fa-home"></i> Remote</span>
                            <?php endif; ?>
                        </div>

                        <?php if ($job['salary_min'] || $job['salary_max']): ?>
                            <p class="text-green-600 font-bold mb-4">
                                💰 <?php echo formatSalary($job['salary_min'], $job['salary_max']); ?>
                            </p>
                        <?php endif; ?>

                        <p class="text-gray-600 text-sm mb-4">
                            <?php echo substr(htmlspecialchars($job['description']), 0, 150); ?>...
                        </p>

                        <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                            <span><i class="fas fa-clock"></i> Saved <?php echo timeAgo($job['saved_at']); ?></span>
                            <span><i class="fas fa-calendar"></i> Posted <?php echo timeAgo($job['created_at']); ?></span>
                        </div>

                        <div class="flex gap-3">
                            <a href="view-job.php?id=<?php echo $job['id']; ?>" 
                               class="flex-1 bg-indigo-600 text-white text-center py-2 rounded-lg hover:bg-indigo-700 transition">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                            <?php if (!$job['has_applied']): ?>
                                <a href="apply-job.php?id=<?php echo $job['id']; ?>" 
                                   class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                    <i class="fas fa-paper-plane"></i> Apply
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function unsaveJob(jobId) {
            if (!confirm('Remove this job from your saved list?')) return;
            
            fetch('<?php echo BASE_URL; ?>/api/unsave-job.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({job_id: jobId})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Failed to remove job');
                }
            });
        }
    </script>
</body>
</html>
