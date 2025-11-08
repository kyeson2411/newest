<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <nav class="bg-purple-700 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <div class="flex items-center space-x-4">
                    <i class="fas fa-crown text-2xl"></i>
                    <h1 class="text-xl font-bold">Super Admin Panel</h1>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="dashboard.php" class="hover:text-purple-200">Dashboard</a>
                    <a href="users.php" class="hover:text-purple-200 font-semibold">Users</a>
                    <a href="jobs.php" class="hover:text-purple-200">Jobs</a>
                    <a href="skills.php" class="hover:text-purple-200">Skills</a>
                    <a href="../auth/logout.php" class="hover:text-purple-200">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fas fa-users text-6xl text-purple-600 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">User Management</h2>
            <p class="text-gray-600">User management features will be implemented here.</p>
            <a href="dashboard.php" class="inline-block mt-4 px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                Back to Dashboard
            </a>
        </div>
    </div>
</body>
</html>
