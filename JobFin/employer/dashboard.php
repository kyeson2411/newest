<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireEmployer();

$db = new Database();
$user_id = getUserId();

// Get employer profile
$stmt = $db->query("SELECT ep.*, u.profile_completed FROM employer_profiles ep JOIN users u ON ep.user_id = u.id WHERE ep.user_id = ?", [$user_id]);
$profile = $stmt->fetch();

// Redirect to get-started if profile not complete
if (!$profile['profile_completed'] || empty($profile['company_name'])) {
    redirect('employer/get-started.php');
}

// Get statistics
$stats_query = "
    SELECT 
        COUNT(DISTINCT j.id) as total_jobs,
        COUNT(DISTINCT CASE WHEN j.status = 'active' THEN j.id END) as active_jobs,
        COUNT(DISTINCT a.id) as total_applications,
        COUNT(DISTINCT CASE WHEN a.status = 'pending' THEN a.id END) as pending_applications
    FROM jobs j
    LEFT JOIN applications a ON j.id = a.job_id
    WHERE j.employer_id = ?
";
$stats = $db->query($stats_query, [$profile['id']])->fetch();

// Get recent jobs
$jobs_query = "
    SELECT j.*, c.name as category_name, 
           COUNT(DISTINCT a.id) as applications_count
    FROM jobs j
    LEFT JOIN categories c ON j.category_id = c.id
    LEFT JOIN applications a ON j.id = a.job_id
    WHERE j.employer_id = ?
    GROUP BY j.id
    ORDER BY j.created_at DESC
    LIMIT 10
";
$recent_jobs = $db->query($jobs_query, [$profile['id']])->fetchAll();

// Get recent applications
$applications_query = "
    SELECT a.*, j.title as job_title, 
           ap.first_name, ap.last_name, ap.location,
           u.email
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN applicant_profiles ap ON a.applicant_id = ap.id
    JOIN users u ON ap.user_id = u.id
    WHERE j.employer_id = ?
    ORDER BY a.applied_at DESC
    LIMIT 10
";
$recent_applications = $db->query($applications_query, [$profile['id']])->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Dashboard - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include '../includes/employer_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Welcome back, <?php echo htmlspecialchars($profile['company_name'] ?: 'Employer'); ?>!</h1>
            <p class="text-gray-600">Manage your job postings and applications</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Total Jobs</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $stats['total_jobs']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-briefcase text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Active Jobs</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $stats['active_jobs']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Applications</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $stats['total_applications']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-file-alt text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Pending</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo $stats['pending_applications']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-orange-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recent Jobs -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-800">
                            <i class="fas fa-briefcase text-indigo-600"></i> Your Job Postings
                        </h2>
                        <a href="post-job.php" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm">
                            <i class="fas fa-plus"></i> Post Job
                        </a>
                    </div>

                    <?php if (empty($recent_jobs)): ?>
                        <div class="text-center py-8">
                            <i class="fas fa-briefcase text-gray-300 text-5xl mb-4"></i>
                            <p class="text-gray-600 mb-4">You haven't posted any jobs yet</p>
                            <a href="post-job.php" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                                Post Your First Job
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($recent_jobs as $job): ?>
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($job['title']); ?></h3>
                                            <div class="flex flex-wrap gap-2 text-sm text-gray-600 mb-2">
                                                <?php if ($job['category_name']): ?>
                                                    <span><i class="fas fa-tag"></i> <?php echo $job['category_name']; ?></span>
                                                <?php endif; ?>
                                                <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                                                <span><i class="fas fa-clock"></i> <?php echo timeAgo($job['created_at']); ?></span>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span class="px-3 py-1 text-xs rounded-full <?php 
                                                    echo $job['status'] === 'active' ? 'bg-green-100 text-green-700' : 
                                                        ($job['status'] === 'closed' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700');
                                                ?>"><?php echo ucfirst($job['status']); ?></span>
                                                <span class="text-sm text-gray-600">
                                                    <i class="fas fa-users"></i> <?php echo $job['applications_count']; ?> applicants
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex gap-2">
                                            <a href="view-job.php?id=<?php echo $job['id']; ?>" 
                                               class="text-blue-600 hover:text-blue-700" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit-job.php?id=<?php echo $job['id']; ?>" 
                                               class="text-green-600 hover:text-green-700" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-4 text-center">
                            <a href="jobs.php" class="text-indigo-600 hover:underline">View All Jobs →</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Applications -->
            <div>
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-file-alt text-indigo-600"></i> Recent Applications
                    </h2>

                    <?php if (empty($recent_applications)): ?>
                        <div class="text-center py-8">
                            <i class="fas fa-inbox text-gray-300 text-5xl mb-4"></i>
                            <p class="text-gray-600">No applications yet</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($recent_applications as $application): ?>
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                    <div class="flex items-start">
                                        <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                                            <span class="font-bold text-indigo-600">
                                                <?php echo strtoupper(substr($application['first_name'], 0, 1)); ?>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-800 text-sm">
                                                <?php echo htmlspecialchars($application['first_name'] . ' ' . $application['last_name']); ?>
                                            </h4>
                                            <p class="text-xs text-gray-600 mb-1"><?php echo htmlspecialchars($application['job_title']); ?></p>
                                            <p class="text-xs text-gray-500"><?php echo timeAgo($application['applied_at']); ?></p>
                                            <span class="inline-block px-2 py-1 text-xs rounded mt-2 <?php
                                                echo $application['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                                                    ($application['status'] === 'accepted' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700');
                                            ?>"><?php echo ucfirst($application['status']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-4 text-center">
                            <a href="applications.php" class="text-indigo-600 hover:underline text-sm">View All Applications →</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</body>
</html>
