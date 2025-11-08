<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireEmployer();

$db = new Database();
$user_id = getUserId();

$stmt = $db->query("SELECT * FROM employer_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

$status_filter = $_GET['status'] ?? 'active';
$where = "j.employer_id = ?";
$params = [$profile['id']];

if ($status_filter && $status_filter !== 'all') {
    $where .= " AND j.status = ?";
    $params[] = $status_filter;
}

$jobs = $db->query("
    SELECT j.*, c.name as category_name,
           COUNT(DISTINCT a.id) as applications_count,
           COUNT(DISTINCT CASE WHEN a.status = 'pending' THEN a.id END) as pending_count
    FROM jobs j
    LEFT JOIN categories c ON j.category_id = c.id
    LEFT JOIN applications a ON j.id = a.job_id
    WHERE $where
    GROUP BY j.id
    ORDER BY j.created_at DESC
", $params)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Jobs - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/employer_nav.php'; ?>
    <div class="container mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">My Job Postings</h1>
                <p class="text-gray-600">Manage all your job listings</p>
            </div>
            <a href="post-job.php" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                <i class="fas fa-plus"></i> Post New Job
            </a>
        </div>
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <div class="flex flex-wrap gap-3">
                <a href="?status=all" class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'all' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700'; ?>">All Jobs</a>
                <a href="?status=active" class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'active' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-700'; ?>">Active</a>
                <a href="?status=draft" class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'draft' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-700'; ?>">Draft</a>
                <a href="?status=closed" class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'closed' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-700'; ?>">Closed</a>
            </div>
        </div>
        <?php if (empty($jobs)): ?>
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <i class="fas fa-briefcase text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">No jobs found</h3>
                <a href="post-job.php" class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition"><i class="fas fa-plus"></i> Post Job</a>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach ($jobs as $job): ?>
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($job['title']); ?></h3>
                                <div class="flex flex-wrap gap-3 text-sm text-gray-600 mb-3">
                                    <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                                    <span><i class="fas fa-briefcase"></i> <?php echo ucfirst($job['employment_type']); ?></span>
                                    <span><i class="fas fa-users"></i> <?php echo $job['applications_count']; ?> applications</span>
                                </div>
                            </div>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full <?php echo $job['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'; ?>">
                                <?php echo ucfirst($job['status']); ?>
                            </span>
                        </div>
                        <div class="flex gap-3">
                            <a href="view-job.php?id=<?php echo $job['id']; ?>" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"><i class="fas fa-eye"></i> View</a>
                            <a href="edit-job.php?id=<?php echo $job['id']; ?>" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"><i class="fas fa-edit"></i> Edit</a>
                            <a href="applications.php?job=<?php echo $job['id']; ?>" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700"><i class="fas fa-users"></i> Applications</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
