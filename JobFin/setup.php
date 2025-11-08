<?php
/**
 * ONE-TIME SETUP SCRIPT
 * Run this ONCE after importing sample_data.sql to fix all passwords
 */
require_once 'config/config.php';
require_once 'config/database.php';

// Check if already setup
$setup_marker = __DIR__ . '/.setup_complete';
if (file_exists($setup_marker)) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Setup Complete - <?php echo APP_NAME; ?></title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-xl shadow-lg p-8 max-w-md">
            <div class="text-center">
                <div class="text-green-500 text-6xl mb-4">✅</div>
                <h1 class="text-2xl font-bold text-gray-800 mb-4">Setup Already Complete!</h1>
                <p class="text-gray-600 mb-6">Your JobFinder system is ready to use.</p>
                <a href="index.php" class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition inline-block">
                    Go to Homepage
                </a>
                <p class="text-sm text-gray-500 mt-4">
                    To run setup again, delete the <code>.setup_complete</code> file
                </p>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-500 to-purple-600 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl p-8 max-w-2xl w-full">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">🚀 JobFinder Setup</h1>
            <p class="text-gray-600">One-time initialization to fix sample data passwords</p>
        </div>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $db = new Database();
                
                echo '<div class="space-y-4">';
                echo '<h2 class="text-xl font-bold text-gray-800 mb-4">Setting up passwords...</h2>';
                
                // Generate correct hash for "test123"
                $password = "test123";
                $correct_hash = password_hash($password, PASSWORD_DEFAULT);
                
                echo '<div class="bg-blue-50 p-4 rounded-lg mb-4">';
                echo '<p class="text-sm text-blue-800">Generated new password hash for: <strong>test123</strong></p>';
                echo '<p class="text-xs text-blue-600 font-mono break-all mt-2">' . $correct_hash . '</p>';
                echo '</div>';
                
                // Update all users
                $users = $db->query("SELECT id, email FROM users")->fetchAll();
                
                if (empty($users)) {
                    echo '<div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">';
                    echo '<p class="text-red-800 font-semibold">❌ No users found!</p>';
                    echo '<p class="text-red-700 text-sm">Please import sample_data.sql first.</p>';
                    echo '</div>';
                } else {
                    foreach ($users as $user) {
                        $db->query("UPDATE users SET password = ? WHERE id = ?", [$correct_hash, $user['id']]);
                        echo '<div class="flex items-center gap-2 text-green-700">';
                        echo '<span class="text-xl">✅</span>';
                        echo '<span>Updated: <strong>' . htmlspecialchars($user['email']) . '</strong></span>';
                        echo '</div>';
                    }
                    
                    // Create marker file
                    file_put_contents($setup_marker, date('Y-m-d H:i:s'));
                    
                    echo '<div class="bg-green-50 border-l-4 border-green-500 p-6 mt-6">';
                    echo '<h3 class="text-green-800 font-bold text-xl mb-2">🎉 Setup Complete!</h3>';
                    echo '<p class="text-green-700 mb-4">All user passwords have been updated to: <strong>test123</strong></p>';
                    echo '<p class="text-sm text-green-600 mb-4">You can now login with any sample account.</p>';
                    
                    echo '<div class="bg-white p-4 rounded-lg mb-4">';
                    echo '<p class="font-semibold text-gray-800 mb-2">Try logging in:</p>';
                    echo '<ul class="text-sm space-y-1 text-gray-700">';
                    echo '<li>📧 <strong>juan.delacruz@email.com</strong> / test123</li>';
                    echo '<li>📧 <strong>maria.santos@email.com</strong> / test123</li>';
                    echo '<li>📧 <strong>hr@techhubmanila.com</strong> / test123</li>';
                    echo '</ul>';
                    echo '</div>';
                    
                    echo '<a href="auth/login.php" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition inline-block font-semibold">';
                    echo '→ Go to Login Page';
                    echo '</a>';
                    echo '</div>';
                }
                
                echo '</div>';
                
            } catch (Exception $e) {
                echo '<div class="bg-red-50 border-l-4 border-red-500 p-4">';
                echo '<p class="text-red-800 font-semibold">❌ Error:</p>';
                echo '<p class="text-red-700">' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '</div>';
            }
        } else {
            ?>
            <div class="space-y-6">
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4">
                    <h3 class="font-bold text-yellow-800 mb-2">⚠️ Important</h3>
                    <p class="text-yellow-700 text-sm">Make sure you have already imported <strong>schema.sql</strong> and <strong>sample_data.sql</strong> before running this setup.</p>
                </div>

                <div class="bg-blue-50 p-6 rounded-lg">
                    <h3 class="font-bold text-blue-800 mb-3">This setup will:</h3>
                    <ul class="space-y-2 text-blue-700 text-sm">
                        <li class="flex items-start gap-2">
                            <span class="text-blue-500 font-bold">1.</span>
                            <span>Generate a correct password hash for "test123"</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-blue-500 font-bold">2.</span>
                            <span>Update all user accounts in the database</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-blue-500 font-bold">3.</span>
                            <span>Fix the login issue permanently</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-blue-500 font-bold">4.</span>
                            <span>Create a marker file so this only runs once</span>
                        </li>
                    </ul>
                </div>

                <form method="POST" class="text-center">
                    <button type="submit" class="bg-indigo-600 text-white px-12 py-4 rounded-lg hover:bg-indigo-700 transition text-lg font-bold shadow-lg">
                        🚀 Run Setup Now
                    </button>
                    <p class="text-sm text-gray-500 mt-4">This will only take a few seconds</p>
                </form>

                <div class="bg-gray-50 p-4 rounded-lg text-sm text-gray-600">
                    <p class="font-semibold mb-2">After setup, you can login with:</p>
                    <ul class="space-y-1">
                        <li>• Any applicant email + password: <strong>test123</strong></li>
                        <li>• Any employer email + password: <strong>test123</strong></li>
                    </ul>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</body>
</html>
