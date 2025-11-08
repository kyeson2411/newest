<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireApplicant();

$db = new Database();
$user_id = getUserId();

$stmt = $db->query("SELECT ap.*, u.email FROM applicant_profiles ap JOIN users u ON ap.user_id = u.id WHERE ap.user_id = ?", [$user_id]);
$profile = $stmt->fetch();

$skills = $db->query("SELECT s.name, aps.proficiency_level FROM applicant_skills aps JOIN skills s ON aps.skill_id = s.id WHERE aps.applicant_id = ?", [$profile['id']])->fetchAll();

$success = $_GET['updated'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/applicant_nav.php'; ?>
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">My Profile</h1>
                <p class="text-gray-600">View and manage your profile information</p>
            </div>
            <?php if ($success): ?>
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                    <p class="text-green-700"><i class="fas fa-check-circle"></i> Profile updated successfully!</p>
                </div>
            <?php endif; ?>
            <div class="bg-white rounded-xl shadow-md p-8">
                <div class="flex items-center justify-between mb-6 pb-6 border-b">
                    <div class="flex items-center gap-4">
                        <div class="w-20 h-20 bg-indigo-100 rounded-full flex items-center justify-center">
                            <span class="text-3xl font-bold text-indigo-600"><?php echo strtoupper(substr($profile['first_name'], 0, 1) . substr($profile['last_name'], 0, 1)); ?></span>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800"><?php echo htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']); ?></h2>
                            <p class="text-gray-600"><?php echo htmlspecialchars($profile['email']); ?></p>
                        </div>
                    </div>
                    <a href="edit-profile.php?step=1" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700"><i class="fas fa-edit"></i> Edit Profile</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2"><i class="fas fa-phone text-indigo-600"></i> Phone</h3>
                        <p class="text-gray-800"><?php echo htmlspecialchars($profile['phone'] ?: 'Not provided'); ?></p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2"><i class="fas fa-map-marker-alt text-indigo-600"></i> Location</h3>
                        <p class="text-gray-800"><?php echo htmlspecialchars($profile['location'] ?: 'Not provided'); ?></p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2"><i class="fas fa-signal text-indigo-600"></i> Experience Level</h3>
                        <p class="text-gray-800"><?php echo ucfirst($profile['experience_level']); ?></p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2"><i class="fas fa-calendar text-indigo-600"></i> Availability</h3>
                        <p class="text-gray-800"><?php echo ucfirst(str_replace('_', ' ', $profile['availability'])); ?></p>
                    </div>
                </div>
                <?php if ($profile['bio']): ?>
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-700 mb-2"><i class="fas fa-user text-indigo-600"></i> About Me</h3>
                        <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($profile['bio'])); ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($profile['expected_salary_min'] || $profile['expected_salary_max']): ?>
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-700 mb-2"><i class="fas fa-coins text-indigo-600"></i> Salary Expectations</h3>
                        <p class="text-gray-800 font-semibold"><?php echo formatSalary($profile['expected_salary_min'], $profile['expected_salary_max']); ?></p>
                    </div>
                <?php endif; ?>
                <div class="mb-6">
                    <h3 class="font-semibold text-gray-700 mb-3"><i class="fas fa-code text-indigo-600"></i> Skills</h3>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($skills as $skill): ?>
                            <span class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-medium">
                                <?php echo htmlspecialchars($skill['name']); ?> - <?php echo ucfirst($skill['proficiency_level']); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
