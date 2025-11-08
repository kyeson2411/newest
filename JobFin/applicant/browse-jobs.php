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
    SELECT skill_id FROM applicant_skills WHERE applicant_id = ?
", [$profile['id']]);
$applicant_skill_ids = array_column($skills_stmt->fetchAll(), 'skill_id');

// Get all categories and skills for filters
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$all_skills = $db->query("SELECT * FROM skills ORDER BY name")->fetchAll();

// Filter parameters
$search = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';
$experience_filter = $_GET['experience'] ?? '';
$employment_type_filter = $_GET['employment_type'] ?? '';
$remote_filter = $_GET['remote'] ?? '';
$skill_filter = $_GET['skill'] ?? '';
$show_matched_only = isset($_GET['matched_only']) && $_GET['matched_only'] == '1';

// Build query with filters
$where_conditions = ["j.status = 'active'"];
$params = [];

if ($search) {
    $where_conditions[] = "(j.title LIKE ? OR j.description LIKE ? OR ep.company_name LIKE ?)";
    $search_term = '%' . $search . '%';
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if ($category_filter) {
    $where_conditions[] = "j.category_id = ?";
    $params[] = $category_filter;
}

if ($experience_filter) {
    $where_conditions[] = "j.experience_level = ?";
    $params[] = $experience_filter;
}

if ($employment_type_filter) {
    $where_conditions[] = "j.employment_type = ?";
    $params[] = $employment_type_filter;
}

if ($remote_filter) {
    $where_conditions[] = "j.remote_option = ?";
    $params[] = $remote_filter;
}

$jobs_query = "
    SELECT j.id, j.title, j.description, j.requirements, j.responsibilities, 
           j.experience_level, j.employment_type, j.location, j.remote_option,
           j.salary_min, j.salary_max, j.salary_currency, j.benefits,
           j.application_deadline, j.positions_available, j.views_count,
           j.status, j.created_at, j.updated_at,
           c.name as category_name,
           ep.company_name,
           ep.logo_path,
           COUNT(DISTINCT CASE WHEN aps.skill_id IS NOT NULL THEN js.skill_id END) as matched_skills,
           COUNT(DISTINCT js.skill_id) as total_job_skills,
           COUNT(DISTINCT CASE WHEN js.is_required = 1 THEN js.skill_id END) as required_skills,
           COUNT(DISTINCT CASE WHEN js.is_required = 1 AND aps.skill_id IS NOT NULL THEN js.skill_id END) as matched_required_skills
    FROM jobs j
    JOIN employer_profiles ep ON j.employer_id = ep.id
    LEFT JOIN categories c ON j.category_id = c.id
    LEFT JOIN job_skills js ON j.id = js.job_id
    LEFT JOIN applicant_skills aps ON js.skill_id = aps.skill_id AND aps.applicant_id = ?
    WHERE " . implode(' AND ', $where_conditions) . "
    AND NOT EXISTS (
        SELECT 1 FROM applications a 
        WHERE a.job_id = j.id AND a.applicant_id = ?
    )
    GROUP BY j.id
    HAVING matched_skills > 0
";

$jobs_query .= " ORDER BY matched_skills DESC, j.created_at DESC";

// Build final params array: [applicant_id for aps, ...filter params..., applicant_id for NOT EXISTS]
$final_params = array_merge([$profile['id']], $params, [$profile['id']]);
$jobs = $db->query($jobs_query, $final_params)->fetchAll();

// Calculate match percentage
foreach ($jobs as &$job) {
    if ($job['total_job_skills'] > 0) {
        $job['match_percentage'] = round(($job['matched_skills'] / $job['total_job_skills']) * 100);
    } else {
        $job['match_percentage'] = 0;
    }
}
unset($job); // Destroy reference to prevent bugs
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Jobs - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/applicant_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Browse Jobs</h1>
            <p class="text-gray-600">Find your next opportunity from <?php echo count($jobs); ?> available positions</p>
            <div class="mt-3 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                <p class="text-sm text-blue-800">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Smart Filtering:</strong> You're only seeing jobs where you have at least one matching skill. Jobs with zero skill matches are automatically hidden.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Filters Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-4">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">
                        <i class="fas fa-filter"></i> Filters
                    </h2>

                    <form method="GET" action="">
                        <!-- Search -->
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Search</label>
                            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                   placeholder="Job title, keywords...">
                        </div>

                        <!-- Show Matched Only -->
                        <div class="mb-4">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="matched_only" value="1" 
                                       <?php echo $show_matched_only ? 'checked' : ''; ?>
                                       class="mr-2">
                                <span class="text-sm font-semibold text-gray-700">
                                    <i class="fas fa-star text-yellow-500"></i> Matched Jobs Only
                                </span>
                            </label>
                        </div>

                        <!-- Category -->
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Category</label>
                            <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" 
                                            <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo $cat['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Experience Level -->
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Experience Level</label>
                            <select name="experience" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                <option value="">All Levels</option>
                                <option value="entry" <?php echo $experience_filter == 'entry' ? 'selected' : ''; ?>>Entry Level</option>
                                <option value="intermediate" <?php echo $experience_filter == 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                <option value="senior" <?php echo $experience_filter == 'senior' ? 'selected' : ''; ?>>Senior</option>
                                <option value="expert" <?php echo $experience_filter == 'expert' ? 'selected' : ''; ?>>Expert</option>
                            </select>
                        </div>

                        <!-- Employment Type -->
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Employment Type</label>
                            <select name="employment_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                <option value="">All Types</option>
                                <option value="full-time" <?php echo $employment_type_filter == 'full-time' ? 'selected' : ''; ?>>Full-time</option>
                                <option value="part-time" <?php echo $employment_type_filter == 'part-time' ? 'selected' : ''; ?>>Part-time</option>
                                <option value="contract" <?php echo $employment_type_filter == 'contract' ? 'selected' : ''; ?>>Contract</option>
                                <option value="freelance" <?php echo $employment_type_filter == 'freelance' ? 'selected' : ''; ?>>Freelance</option>
                                <option value="internship" <?php echo $employment_type_filter == 'internship' ? 'selected' : ''; ?>>Internship</option>
                            </select>
                        </div>

                        <!-- Remote Option -->
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Work Location</label>
                            <select name="remote" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                <option value="">All Options</option>
                                <option value="on-site" <?php echo $remote_filter == 'on-site' ? 'selected' : ''; ?>>On-site</option>
                                <option value="remote" <?php echo $remote_filter == 'remote' ? 'selected' : ''; ?>>Remote</option>
                                <option value="hybrid" <?php echo $remote_filter == 'hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                            Apply Filters
                        </button>
                        <a href="browse-jobs.php" class="block w-full text-center text-gray-600 py-2 mt-2 hover:text-gray-800">
                            Clear Filters
                        </a>
                    </form>
                </div>
            </div>

            <!-- Jobs List -->
            <div class="lg:col-span-3">
                <?php if (empty($jobs)): ?>
                    <div class="bg-white rounded-xl shadow-md p-12 text-center">
                        <i class="fas fa-search text-gray-300 text-6xl mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">No jobs found</h3>
                        <p class="text-gray-600 mb-4">Try adjusting your filters or search terms</p>
                        <a href="browse-jobs.php" class="text-indigo-600 hover:underline">Clear all filters</a>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($jobs as $job): ?>
                            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <h3 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($job['title']); ?></h3>
                                            <?php if ($job['match_percentage'] > 0): ?>
                                                <span class="px-3 py-1 text-xs font-bold rounded-full <?php 
                                                    echo $job['match_percentage'] >= 70 ? 'bg-green-100 text-green-700' : 
                                                        ($job['match_percentage'] >= 40 ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700');
                                                ?>">
                                                    <?php echo $job['match_percentage']; ?>% Match
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <p class="text-indigo-600 font-semibold mb-3"><?php echo htmlspecialchars($job['company_name']); ?></p>

                                        <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-3">
                                            <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                                            <span><i class="fas fa-briefcase"></i> <?php echo ucfirst(str_replace('-', ' ', $job['employment_type'])); ?></span>
                                            <span><i class="fas fa-signal"></i> <?php echo ucfirst($job['experience_level']); ?></span>
                                            <?php if ($job['remote_option'] === 'remote'): ?>
                                                <span class="text-green-600"><i class="fas fa-home"></i> Remote</span>
                                            <?php elseif ($job['remote_option'] === 'hybrid'): ?>
                                                <span class="text-blue-600"><i class="fas fa-home"></i> Hybrid</span>
                                            <?php endif; ?>
                                            <span><i class="fas fa-clock"></i> <?php echo timeAgo($job['created_at']); ?></span>
                                        </div>

                                        <?php if ($job['salary_min'] || $job['salary_max']): ?>
                                            <p class="text-gray-800 font-bold mb-3">
                                                💰 <?php echo formatSalary($job['salary_min'], $job['salary_max']); ?>
                                            </p>
                                        <?php endif; ?>

                                        <p class="text-gray-600 mb-4"><?php echo substr(htmlspecialchars($job['description']), 0, 200); ?>...</p>

                                        <?php if ($job['matched_skills'] > 0): ?>
                                            <div class="mb-4">
                                                <span class="text-sm text-green-600">
                                                    <i class="fas fa-check-circle"></i> 
                                                    You have <?php echo $job['matched_skills']; ?> of <?php echo $job['total_job_skills']; ?> required skills
                                                </span>
                                            </div>
                                        <?php endif; ?>

                                        <div class="flex gap-3">
                                            <a href="view-job.php?id=<?php echo $job['id']; ?>" 
                                               class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                                                <i class="fas fa-eye"></i> View Details
                                            </a>
                                            <button onclick="saveJob(<?php echo $job['id']; ?>)" 
                                                    class="px-4 py-2 border-2 border-gray-300 rounded-lg hover:border-indigo-500 hover:text-indigo-600 transition">
                                                <i class="fas fa-bookmark"></i> Save
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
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
                } else {
                    alert(data.message || 'Failed to save job');
                }
            });
        }
    </script>
</body>
</html>
