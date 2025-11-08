<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireApplicant();

$db = new Database();
$user_id = getUserId();

// Get applicant profile
$stmt = $db->query("SELECT * FROM applicant_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

// Get filter
$status_filter = $_GET['status'] ?? '';

// Build query
$where = "a.applicant_id = ?";
$params = [$profile['id']];

if ($status_filter) {
    $where .= " AND a.status = ?";
    $params[] = $status_filter;
}

// Get applications
$applications_query = "
    SELECT a.*, 
           j.title as job_title, j.location, j.employment_type, j.salary_min, j.salary_max,
           ep.company_name, ep.logo_path
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN employer_profiles ep ON j.employer_id = ep.id
    WHERE $where
    ORDER BY a.applied_at DESC
";
$applications = $db->query($applications_query, $params)->fetchAll();

// Count by status
$status_counts = [
    'all' => count($applications),
    'pending' => 0,
    'reviewed' => 0,
    'shortlisted' => 0,
    'interview' => 0,
    'accepted' => 0,
    'rejected' => 0,
    'withdrawn' => 0
];

foreach ($applications as $app) {
    if (isset($status_counts[$app['status']])) {
        $status_counts[$app['status']]++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/applicant_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">My Applications</h1>
            <p class="text-gray-600">Track and manage all your job applications</p>
        </div>

        <!-- Status Filter -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <div class="flex flex-wrap gap-3">
                <a href="my-applications.php" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo !$status_filter ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    All (<?php echo $status_counts['all']; ?>)
                </a>
                <a href="?status=pending" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'pending' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Pending (<?php echo $status_counts['pending']; ?>)
                </a>
                <a href="?status=reviewed" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'reviewed' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Reviewed (<?php echo $status_counts['reviewed']; ?>)
                </a>
                <a href="?status=shortlisted" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'shortlisted' ? 'bg-cyan-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Shortlisted (<?php echo $status_counts['shortlisted']; ?>)
                </a>
                <a href="?status=interview" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'interview' ? 'bg-purple-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Interview (<?php echo $status_counts['interview']; ?>)
                </a>
                <a href="?status=accepted" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'accepted' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Accepted (<?php echo $status_counts['accepted']; ?>)
                </a>
                <a href="?status=rejected" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'rejected' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Rejected (<?php echo $status_counts['rejected']; ?>)
                </a>
                <a href="?status=withdrawn" 
                   class="px-6 py-2 rounded-lg font-semibold transition <?php echo $status_filter === 'withdrawn' ? 'bg-gray-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    Withdrawn (<?php echo $status_counts['withdrawn']; ?>)
                </a>
            </div>
        </div>

        <!-- Applications List -->
        <?php if (empty($applications)): ?>
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">No applications found</h3>
                <p class="text-gray-600 mb-6">You haven't applied to any jobs yet</p>
                <a href="browse-jobs.php" class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition">
                    Browse Jobs
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach ($applications as $app): ?>
                    <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-800 mb-1">
                                        <?php echo htmlspecialchars($app['job_title']); ?>
                                    </h3>
                                    <p class="text-indigo-600 font-semibold mb-3">
                                        <?php echo htmlspecialchars($app['company_name']); ?>
                                    </p>
                                    <div class="flex flex-wrap gap-3 text-sm text-gray-600">
                                        <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($app['location']); ?></span>
                                        <span><i class="fas fa-briefcase"></i> <?php echo ucfirst(str_replace('-', ' ', $app['employment_type'])); ?></span>
                                        <?php if ($app['salary_min'] || $app['salary_max']): ?>
                                            <span>💰 <?php echo formatSalary($app['salary_min'], $app['salary_max']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-4 py-2 rounded-full font-semibold text-sm mb-2 <?php
                                        echo $app['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                                            ($app['status'] === 'reviewed' ? 'bg-blue-100 text-blue-700' :
                                            ($app['status'] === 'shortlisted' ? 'bg-cyan-100 text-cyan-700' :
                                            ($app['status'] === 'interview' ? 'bg-purple-100 text-purple-700' :
                                            ($app['status'] === 'accepted' ? 'bg-green-100 text-green-700' :
                                            ($app['status'] === 'rejected' ? 'bg-red-100 text-red-700' :
                                            ($app['status'] === 'withdrawn' ? 'bg-gray-100 text-gray-700' : 'bg-gray-100 text-gray-700'))))));
                                    ?>">
                                        <i class="fas fa-<?php 
                                            echo $app['status'] === 'pending' ? 'clock' :
                                                ($app['status'] === 'reviewed' ? 'eye' :
                                                ($app['status'] === 'shortlisted' ? 'star' :
                                                ($app['status'] === 'interview' ? 'calendar-check' :
                                                ($app['status'] === 'accepted' ? 'check-circle' :
                                                ($app['status'] === 'rejected' ? 'times-circle' :
                                                ($app['status'] === 'withdrawn' ? 'undo' : 'circle'))))));
                                        ?>"></i>
                                        <?php echo ucfirst($app['status']); ?>
                                    </span>
                                    <p class="text-sm text-gray-500">Applied <?php echo timeAgo($app['applied_at']); ?></p>
                                </div>
                            </div>

                            <?php if ($app['cover_letter']): ?>
                                <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                                    <p class="text-sm font-semibold text-gray-700 mb-2">Your Cover Letter:</p>
                                    <p class="text-sm text-gray-600"><?php echo nl2br(htmlspecialchars(substr($app['cover_letter'], 0, 200))); ?><?php echo strlen($app['cover_letter']) > 200 ? '...' : ''; ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if ($app['status'] === 'accepted'): ?>
                                <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500">
                                    <p class="text-sm font-semibold text-green-800 mb-2">
                                        <i class="fas fa-check-circle"></i> What's Next?
                                    </p>
                                    <p class="text-sm text-green-700 mb-2">
                                        Congratulations on your acceptance! The company will contact you via email with:
                                    </p>
                                    <ul class="text-sm text-green-700 list-disc list-inside space-y-1">
                                        <li>Start date and time</li>
                                        <li>Onboarding process details</li>
                                        <li>Required documents to bring</li>
                                        <li>Additional job information</li>
                                    </ul>
                                    <p class="text-sm text-green-700 mt-2">
                                        <i class="fas fa-envelope"></i> <strong>Please monitor your email inbox regularly</strong> for communication from <?php echo htmlspecialchars($app['company_name']); ?>.
                                    </p>
                                </div>
                            <?php endif; ?>

                            <?php if ($app['status'] === 'withdrawn'): ?>
                                <div class="mb-4 p-4 bg-gray-50 border-l-4 border-gray-400">
                                    <p class="text-sm font-semibold text-gray-800 mb-1">
                                        <i class="fas fa-info-circle"></i> Application Withdrawn
                                    </p>
                                    <p class="text-sm text-gray-700">
                                        This application was withdrawn because you accepted a position at another company.
                                    </p>
                                </div>
                            <?php endif; ?>

                            <?php if ($app['notes']): ?>
                                <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-500">
                                    <p class="text-sm font-semibold text-blue-800 mb-1">
                                        <i class="fas fa-comment"></i> Employer Note:
                                    </p>
                                    <p class="text-sm text-blue-700"><?php echo nl2br(htmlspecialchars($app['notes'])); ?></p>
                                </div>
                            <?php endif; ?>

                            <div class="flex gap-3 mt-4">
                                <?php if ($app['status'] === 'accepted'): ?>
                                    <button onclick="confirmAcceptOffer(<?php echo $app['id']; ?>, '<?php echo htmlspecialchars($app['job_title']); ?>', '<?php echo htmlspecialchars($app['company_name']); ?>')" 
                                            class="flex-1 bg-green-600 text-white text-center py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                                        <i class="fas fa-check-circle"></i> Accept This Offer
                                    </button>
                                <?php endif; ?>
                                <a href="view-job.php?id=<?php echo $app['job_id']; ?>" 
                                   class="flex-1 bg-indigo-600 text-white text-center py-2 rounded-lg hover:bg-indigo-700 transition">
                                    <i class="fas fa-eye"></i> View Job
                                </a>
                                <?php if ($app['resume_path']): ?>
                                    <a href="<?php echo BASE_URL; ?>/uploads/<?php echo $app['resume_path']; ?>" 
                                       target="_blank"
                                       class="px-6 py-2 border-2 border-gray-300 rounded-lg hover:border-indigo-500 hover:text-indigo-600 transition">
                                        <i class="fas fa-file-pdf"></i> Resume
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
    function confirmAcceptOffer(applicationId, jobTitle, companyName) {
        if (confirm(`Are you sure you want to accept the offer for ${jobTitle} at ${companyName}?\n\nIMPORTANT: Accepting this offer will automatically withdraw all your other pending applications.`)) {
            // Show loading state
            event.target.disabled = true;
            event.target.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            
            // Send request to API
            fetch('<?php echo BASE_URL; ?>/api/accept-offer.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    application_id: applicationId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                    event.target.disabled = false;
                    event.target.innerHTML = '<i class="fas fa-check-circle"></i> Accept This Offer';
                }
            })
            .catch(error => {
                alert('An error occurred. Please try again.');
                event.target.disabled = false;
                event.target.innerHTML = '<i class="fas fa-check-circle"></i> Accept This Offer';
            });
        }
    }
    </script>
</body>
</html>
