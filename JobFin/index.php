<?php
require_once 'config/config.php';
require_once 'config/database.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (getUserType() === 'applicant') {
        redirect('applicant/dashboard.php');
    } else {
        redirect('employer/dashboard.php');
    }
}

$db = new Database();

// Get statistics
$stats = [
    'total_jobs' => $db->query("SELECT COUNT(*) as count FROM jobs WHERE status = 'active'")->fetch()['count'],
    'total_companies' => $db->query("SELECT COUNT(*) as count FROM employer_profiles")->fetch()['count'],
    'total_applicants' => $db->query("SELECT COUNT(*) as count FROM applicant_profiles")->fetch()['count'],
    'total_applications' => $db->query("SELECT COUNT(*) as count FROM applications")->fetch()['count']
];

// Get featured jobs
$featured_jobs = $db->query("
    SELECT j.*, c.name as category_name, ep.company_name,
           (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as applications_count
    FROM jobs j
    JOIN employer_profiles ep ON j.employer_id = ep.id
    LEFT JOIN categories c ON j.category_id = c.id
    WHERE j.status = 'active'
    ORDER BY j.created_at DESC
    LIMIT 6
")->fetchAll();

// Get categories
$categories = $db->query("SELECT * FROM categories LIMIT 8")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Find Your Dream Job</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-white">
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <a href="index.php" class="text-2xl font-bold text-indigo-600">
                    <i class="fas fa-briefcase"></i> <?php echo APP_NAME; ?>
                </a>
                
                <div class="flex items-center space-x-6">
                    <a href="#jobs" class="text-gray-700 hover:text-indigo-600 transition">Jobs</a>
                    <a href="#categories" class="text-gray-700 hover:text-indigo-600 transition">Categories</a>
                    <a href="#about" class="text-gray-700 hover:text-indigo-600 transition">About</a>
                    <a href="auth/login.php" class="text-gray-700 hover:text-indigo-600 transition">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="auth/register.php" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white pt-32 pb-20">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                    Find Your Dream Job Today
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-indigo-100">
                    Connect with top employers and discover opportunities matched to your skills
                </p>
                
                <!-- Search Bar -->
                <form action="auth/register.php" method="GET" class="bg-white rounded-2xl shadow-2xl p-4 flex flex-col md:flex-row gap-4 max-w-3xl mx-auto">
                    <div class="flex-1">
                        <input type="text" name="search" placeholder="Job title or keyword..."
                               class="w-full px-6 py-4 text-gray-800 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-8 py-4 rounded-lg hover:bg-indigo-700 transition font-semibold">
                        <i class="fas fa-search"></i> Search Jobs
                    </button>
                </form>
                <p class="text-sm text-indigo-100 mt-3">
                    <i class="fas fa-info-circle"></i> Sign up to search and apply for jobs
                </p>

                <!-- Quick Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-12">
                    <div>
                        <p class="text-4xl font-bold"><?php echo number_format($stats['total_jobs']); ?></p>
                        <p class="text-indigo-200">Active Jobs</p>
                    </div>
                    <div>
                        <p class="text-4xl font-bold"><?php echo number_format($stats['total_companies']); ?></p>
                        <p class="text-indigo-200">Companies</p>
                    </div>
                    <div>
                        <p class="text-4xl font-bold"><?php echo number_format($stats['total_applicants']); ?></p>
                        <p class="text-indigo-200">Job Seekers</p>
                    </div>
                    <div>
                        <p class="text-4xl font-bold"><?php echo number_format($stats['total_applications']); ?></p>
                        <p class="text-indigo-200">Applications</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Why Choose JobFinder?</h2>
                <p class="text-xl text-gray-600">The smartest way to find your next opportunity</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition text-center">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-star text-3xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Smart Matching</h3>
                    <p class="text-gray-600">Our system matches you with jobs based on your skills, experience, and preferences</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-rocket text-3xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Easy Apply</h3>
                    <p class="text-gray-600">Apply to multiple jobs with one click using your saved profile and resume</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shield-alt text-3xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Verified Companies</h3>
                    <p class="text-gray-600">All employers are verified to ensure legitimate job opportunities</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Browse by Category</h2>
                <p class="text-xl text-gray-600">Explore opportunities in your field</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-6xl mx-auto">
                <?php foreach ($categories as $category): ?>
                    <?php 
                    // Fallback to default icon if none specified
                    $icon = !empty($category['icon']) ? $category['icon'] : 'briefcase'; 
                    ?>
                    <a href="auth/register.php" class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition text-center group">
                        <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-indigo-600 transition">
                            <i class="fas fa-<?php echo $icon; ?> text-2xl text-indigo-600 group-hover:text-white"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600"><?php echo htmlspecialchars($category['name']); ?></h3>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Jobs Section -->
    <section id="jobs" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Featured Jobs</h2>
                <p class="text-xl text-gray-600">Latest opportunities from top companies</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <?php foreach ($featured_jobs as $job): ?>
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6">
                        <div class="mb-4">
                            <h3 class="text-lg font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($job['title']); ?></h3>
                            <p class="text-indigo-600 font-semibold"><?php echo htmlspecialchars($job['company_name']); ?></p>
                        </div>
                        
                        <div class="flex flex-wrap gap-2 text-xs text-gray-600 mb-4">
                            <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                            <span><i class="fas fa-briefcase"></i> <?php echo ucfirst($job['employment_type']); ?></span>
                            <?php if ($job['category_name']): ?>
                                <span><i class="fas fa-tag"></i> <?php echo $job['category_name']; ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if ($job['salary_min'] || $job['salary_max']): ?>
                            <p class="text-green-600 font-bold mb-4">
                                <?php echo formatSalary($job['salary_min'], $job['salary_max']); ?>
                            </p>
                        <?php endif; ?>

                        <p class="text-gray-600 text-sm mb-4"><?php echo substr($job['description'], 0, 100); ?>...</p>

                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-users"></i> <?php echo $job['applications_count']; ?> applicants
                            </span>
                            <a href="auth/register.php" class="text-indigo-600 font-semibold hover:underline">
                                Apply Now →
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-12">
                <a href="auth/register.php" class="inline-block bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                    View All Jobs
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="about" class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold mb-6">Ready to Start Your Journey?</h2>
            <p class="text-xl mb-8 text-indigo-100">Join thousands of job seekers who found their dream job with JobFinder</p>
            
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="auth/register.php" class="bg-white text-indigo-600 px-8 py-4 rounded-lg hover:bg-gray-100 transition font-semibold text-lg">
                    <i class="fas fa-user"></i> Sign Up as Job Seeker
                </a>
                <a href="auth/register.php" class="bg-indigo-800 text-white px-8 py-4 rounded-lg hover:bg-indigo-900 transition font-semibold text-lg">
                    <i class="fas fa-building"></i> Post Jobs as Employer
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-white text-xl font-bold mb-4">
                        <i class="fas fa-briefcase"></i> <?php echo APP_NAME; ?>
                    </h3>
                    <p class="text-sm">The smartest way to find your next career opportunity.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">For Job Seekers</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="auth/register.php" class="hover:text-white">Browse Jobs</a></li>
                        <li><a href="auth/register.php" class="hover:text-white">Create Profile</a></li>
                        <li><a href="auth/register.php" class="hover:text-white">Career Resources</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">For Employers</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="auth/register.php" class="hover:text-white">Post a Job</a></li>
                        <li><a href="auth/register.php" class="hover:text-white">Search Candidates</a></li>
                        <li><a href="auth/register.php" class="hover:text-white">Pricing</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#about" class="hover:text-white">About Us</a></li>
                        <li><a href="#" class="hover:text-white">Contact</a></li>
                        <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-sm">
                <p>&copy; 2024 <?php echo APP_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
