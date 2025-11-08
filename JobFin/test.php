<?php
// TEST FILE - Check if system is working properly
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobFinder System Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold text-indigo-600 mb-6">🔧 JobFinder System Test</h1>
        
        <!-- PHP Version -->
        <div class="mb-6 p-4 bg-blue-50 rounded-lg">
            <h2 class="text-xl font-bold mb-2">PHP Configuration</h2>
            <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
            <p><strong>Session Status:</strong> <?php echo session_status() === PHP_SESSION_ACTIVE ? '✅ Active' : '❌ Inactive'; ?></p>
        </div>

        <!-- Database Connection -->
        <div class="mb-6 p-4 bg-green-50 rounded-lg">
            <h2 class="text-xl font-bold mb-2">Database Connection</h2>
            <?php
            try {
                require_once 'config/database.php';
                $db = new Database();
                echo '<p class="text-green-600">✅ Database connection successful!</p>';
                
                // Test query
                $stmt = $db->query("SELECT COUNT(*) as count FROM users");
                $result = $stmt->fetch();
                echo '<p><strong>Total Users:</strong> ' . $result['count'] . '</p>';
                
                $stmt = $db->query("SELECT COUNT(*) as count FROM jobs WHERE status = 'active'");
                $result = $stmt->fetch();
                echo '<p><strong>Active Jobs:</strong> ' . $result['count'] . '</p>';
                
                $stmt = $db->query("SELECT COUNT(*) as count FROM skills");
                $result = $stmt->fetch();
                echo '<p><strong>Skills in Database:</strong> ' . $result['count'] . '</p>';
                
            } catch (Exception $e) {
                echo '<p class="text-red-600">❌ Database connection failed: ' . $e->getMessage() . '</p>';
                echo '<p class="text-sm text-red-500">Make sure to import schema.sql and sample_data.sql</p>';
            }
            ?>
        </div>

        <!-- Files Check -->
        <div class="mb-6 p-4 bg-purple-50 rounded-lg">
            <h2 class="text-xl font-bold mb-2">Files Check</h2>
            <?php
            $files_to_check = [
                'config/config.php',
                'config/database.php',
                'auth/login.php',
                'auth/register.php',
                'applicant/get-started.php',
                'applicant/dashboard.php',
                'employer/dashboard.php',
                'index.php'
            ];
            
            foreach ($files_to_check as $file) {
                $exists = file_exists($file);
                $status = $exists ? '✅' : '❌';
                $color = $exists ? 'text-green-600' : 'text-red-600';
                echo "<p class='$color'>$status $file</p>";
            }
            ?>
        </div>

        <!-- Upload Directories -->
        <div class="mb-6 p-4 bg-yellow-50 rounded-lg">
            <h2 class="text-xl font-bold mb-2">Upload Directories</h2>
            <?php
            $dirs = ['uploads', 'uploads/resumes', 'uploads/profiles', 'uploads/logos'];
            foreach ($dirs as $dir) {
                $exists = is_dir($dir);
                $writable = $exists ? is_writable($dir) : false;
                $status = $exists ? ($writable ? '✅ Exists & Writable' : '⚠️ Exists but not writable') : '❌ Missing';
                $color = $exists && $writable ? 'text-green-600' : 'text-yellow-600';
                echo "<p class='$color'>$status: $dir</p>";
            }
            ?>
        </div>

        <!-- Current Session -->
        <div class="mb-6 p-4 bg-indigo-50 rounded-lg">
            <h2 class="text-xl font-bold mb-2">Current Session</h2>
            <?php if (isset($_SESSION['user_id'])): ?>
                <p class="text-green-600">✅ User is logged in</p>
                <p><strong>User ID:</strong> <?php echo $_SESSION['user_id']; ?></p>
                <p><strong>User Type:</strong> <?php echo $_SESSION['user_type']; ?></p>
                <p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>
            <?php else: ?>
                <p class="text-yellow-600">⚠️ No user logged in</p>
            <?php endif; ?>
        </div>

        <!-- Quick Links -->
        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
            <h2 class="text-xl font-bold mb-4">Quick Links</h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="index.php" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-center hover:bg-indigo-700">Home Page</a>
                <a href="auth/register.php" class="bg-green-600 text-white px-4 py-2 rounded-lg text-center hover:bg-green-700">Register</a>
                <a href="auth/login.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-center hover:bg-blue-700">Login</a>
                <a href="applicant/get-started.php" class="bg-purple-600 text-white px-4 py-2 rounded-lg text-center hover:bg-purple-700">Get Started (Direct)</a>
            </div>
        </div>

        <!-- Troubleshooting Tips -->
        <div class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500">
            <h2 class="text-xl font-bold mb-2 text-red-800">Troubleshooting Tips</h2>
            <ul class="list-disc ml-6 text-sm text-red-700">
                <li>Make sure Apache and MySQL are running in XAMPP</li>
                <li>Import schema.sql first, then sample_data.sql</li>
                <li>Check that BASE_URL in config/config.php matches your setup</li>
                <li>Clear browser cache and cookies if redirects aren't working</li>
                <li>If "get-started.php" not found: Try registering a new applicant account</li>
            </ul>
        </div>
    </div>
</body>
</html>
