<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireEmployer();

$db = new Database();
$user_id = getUserId();
$job_id = $_GET['id'] ?? 0;

// Get employer profile
$employer = $db->query("SELECT * FROM employer_profiles WHERE user_id = ?", [$user_id])->fetch();

// Get job details
$job_query = "
    SELECT j.*, c.name as category_name,
           (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as total_applications,
           (SELECT COUNT(*) FROM applications WHERE job_id = j.id AND status = 'pending') as pending_applications,
           (SELECT COUNT(*) FROM applications WHERE job_id = j.id AND status = 'interview') as interview_applications,
           (SELECT COUNT(*) FROM applications WHERE job_id = j.id AND status = 'accepted') as accepted_applications
    FROM jobs j
    LEFT JOIN categories c ON j.category_id = c.id
    WHERE j.id = ? AND j.employer_id = ?
";
$job = $db->query($job_query, [$job_id, $employer['id']])->fetch();

if (!$job) {
    redirect('employer/dashboard.php');
}

// Get job skills
$skills = $db->query("
    SELECT s.*, js.minimum_proficiency, js.is_required
    FROM job_skills js
    JOIN skills s ON js.skill_id = s.id
    WHERE js.job_id = ?
    ORDER BY js.is_required DESC, s.name
", [$job_id])->fetchAll();

// Get recent applications
$recent_applications = $db->query("
    SELECT a.*, ap.first_name, ap.last_name, ap.location, ap.experience_level,
           u.email
    FROM applications a
    JOIN applicant_profiles ap ON a.applicant_id = ap.id
    JOIN users u ON ap.user_id = u.id
    WHERE a.job_id = ?
    ORDER BY a.applied_at DESC
    LIMIT 10
", [$job_id])->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($job['title']); ?> - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/employer_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="jobs.php" class="text-indigo-600 hover:text-indigo-800">
                <i class="fas fa-arrow-left"></i> Back to My Jobs
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Job Header -->
                <div class="bg-white rounded-xl shadow-md p-8">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                                <?php echo htmlspecialchars($job['title']); ?>
                            </h1>
                            <p class="text-indigo-600 font-semibold text-lg mb-2">
                                <?php echo htmlspecialchars($employer['company_name']); ?>
                            </p>
                        </div>
                        <span class="px-4 py-2 rounded-full text-sm font-semibold <?php
                            echo $job['status'] === 'active' ? 'bg-green-100 text-green-700' :
                                ($job['status'] === 'draft' ? 'bg-gray-100 text-gray-700' :
                                ($job['status'] === 'closed' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700'));
                        ?>">
                            <?php echo ucfirst($job['status']); ?>
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-4 text-gray-600 mb-6">
                        <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                        <span><i class="fas fa-briefcase"></i> <?php echo ucfirst(str_replace('-', ' ', $job['employment_type'])); ?></span>
                        <span><i class="fas fa-signal"></i> <?php echo ucfirst($job['experience_level']); ?></span>
                        <span><i class="fas fa-home"></i> <?php echo ucfirst($job['remote_option']); ?></span>
                        <span><i class="fas fa-eye"></i> <?php echo $job['views_count']; ?> views</span>
                    </div>

                    <?php if ($job['salary_min'] || $job['salary_max']): ?>
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                            <p class="text-green-800 font-bold text-lg">
                                💰 <?php echo formatSalary($job['salary_min'], $job['salary_max'], $job['salary_currency']); ?> per year
                            </p>
                        </div>
                    <?php endif; ?>

                    <div class="flex gap-3">
                        <a href="edit-job.php?id=<?php echo $job['id']; ?>" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                            <i class="fas fa-edit"></i> Edit Job
                        </a>
                        <a href="applications.php?job_id=<?php echo $job['id']; ?>" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition font-semibold">
                            <i class="fas fa-users"></i> View Applications (<?php echo $job['total_applications']; ?>)
                        </a>
                    </div>
                </div>

                <!-- Job Description -->
                <div class="bg-white rounded-xl shadow-md p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Job Description</h2>
                    <div class="text-gray-700 whitespace-pre-line">
                        <?php echo nl2br(htmlspecialchars($job['description'])); ?>
                    </div>
                </div>

                <!-- Requirements -->
                <?php if ($job['requirements']): ?>
                    <div class="bg-white rounded-xl shadow-md p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Requirements</h2>
                        <div class="text-gray-700 whitespace-pre-line">
                            <?php echo nl2br(htmlspecialchars($job['requirements'])); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Responsibilities -->
                <?php if ($job['responsibilities']): ?>
                    <div class="bg-white rounded-xl shadow-md p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Responsibilities</h2>
                        <div class="text-gray-700 whitespace-pre-line">
                            <?php echo nl2br(htmlspecialchars($job['responsibilities'])); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Required Skills -->
                <?php if (!empty($skills)): ?>
                    <div class="bg-white rounded-xl shadow-md p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Required Skills</h2>
                        <div class="space-y-3">
                            <?php foreach ($skills as $skill): ?>
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <span class="font-semibold text-gray-800">
                                            <?php echo htmlspecialchars($skill['name']); ?>
                                        </span>
                                        <?php if ($skill['is_required']): ?>
                                            <span class="ml-2 text-xs bg-red-100 text-red-700 px-2 py-1 rounded">Required</span>
                                        <?php else: ?>
                                            <span class="ml-2 text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">Preferred</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-sm text-gray-600">
                                        Minimum: <?php echo ucfirst($skill['minimum_proficiency']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Benefits -->
                <?php if ($job['benefits']): ?>
                    <div class="bg-white rounded-xl shadow-md p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Benefits</h2>
                        <div class="text-gray-700 whitespace-pre-line">
                            <?php echo nl2br(htmlspecialchars($job['benefits'])); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Application Stats -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Application Statistics</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-600">Total Applications</span>
                            <span class="font-bold text-gray-800"><?php echo $job['total_applications']; ?></span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                            <span class="text-gray-600">Pending</span>
                            <span class="font-bold text-yellow-700"><?php echo $job['pending_applications']; ?></span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                            <span class="text-gray-600">Interview</span>
                            <span class="font-bold text-blue-700"><?php echo $job['interview_applications']; ?></span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                            <span class="text-gray-600">Accepted</span>
                            <span class="font-bold text-green-700"><?php echo $job['accepted_applications']; ?></span>
                        </div>
                    </div>
                </div>

                <!-- Job Details -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Job Details</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-gray-600">Category:</span>
                            <span class="font-semibold text-gray-800 ml-2"><?php echo htmlspecialchars($job['category_name'] ?? 'N/A'); ?></span>
                        </div>
                        <div>
                            <span class="text-gray-600">Positions Available:</span>
                            <span class="font-semibold text-gray-800 ml-2"><?php echo $job['positions_available']; ?></span>
                        </div>
                        <?php if ($job['application_deadline']): ?>
                            <div>
                                <span class="text-gray-600">Deadline:</span>
                                <span class="font-semibold text-gray-800 ml-2"><?php echo date('M d, Y', strtotime($job['application_deadline'])); ?></span>
                            </div>
                        <?php endif; ?>
                        <div>
                            <span class="text-gray-600">Posted:</span>
                            <span class="font-semibold text-gray-800 ml-2"><?php echo timeAgo($job['created_at']); ?></span>
                        </div>
                        <?php if ($job['updated_at'] != $job['created_at']): ?>
                            <div>
                                <span class="text-gray-600">Updated:</span>
                                <span class="font-semibold text-gray-800 ml-2"><?php echo timeAgo($job['updated_at']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Applications -->
                <?php if (!empty($recent_applications)): ?>
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="font-bold text-gray-800 mb-4">Recent Applications</h3>
                        <div class="space-y-3">
                            <?php foreach ($recent_applications as $app): ?>
                                <div class="border-l-4 border-indigo-500 pl-3 py-2">
                                    <p class="font-semibold text-sm text-gray-800">
                                        <?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?>
                                    </p>
                                    <p class="text-xs text-gray-600"><?php echo htmlspecialchars($app['location']); ?></p>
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
                        <a href="applications.php?job_id=<?php echo $job['id']; ?>" class="block text-center text-indigo-600 hover:text-indigo-800 text-sm font-semibold mt-4">
                            View All Applications →
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
