<?php
require_once '../config/config.php';
require_once '../config/database.php';

if (isLoggedIn()) {
    redirect('index.php');
}

// Capture search parameter from homepage
$search_term = $_GET['search'] ?? '';
$from_search = !empty($search_term);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $user_type = $_POST['user_type'] ?? '';
    
    // Validation
    if (empty($email) || empty($password) || empty($user_type)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (!in_array($user_type, ['applicant', 'employer'])) {
        $error = 'Invalid user type';
    } else {
        $db = new Database();
        
        // Check if email already exists
        $stmt = $db->query("SELECT id FROM users WHERE email = ?", [$email]);
        if ($stmt->fetch()) {
            $error = 'Email already registered';
        } else {
            // Create user account
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->query(
                "INSERT INTO users (email, password, user_type) VALUES (?, ?, ?)",
                [$email, $hashed_password, $user_type]
            );
            
            if ($stmt) {
                $user_id = $db->lastInsertId();
                
                // Create empty profile based on user type
                if ($user_type === 'applicant') {
                    $db->query("INSERT INTO applicant_profiles (user_id, first_name, last_name) VALUES (?, '', '')", [$user_id]);
                } else {
                    $db->query("INSERT INTO employer_profiles (user_id, company_name) VALUES (?, '')", [$user_id]);
                }
                
                // Log in user
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_type'] = $user_type;
                $_SESSION['email'] = $email;
                
                // Force session to be written before redirect
                session_write_close();
                
                // Redirect based on user type
                if ($user_type === 'applicant') {
                    header("Location: " . BASE_URL . "/applicant/get-started.php");
                    exit();
                } else {
                    header("Location: " . BASE_URL . "/employer/dashboard.php");
                    exit();
                }
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto">
            <!-- Logo/Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-indigo-600 mb-2">
                    <i class="fas fa-briefcase"></i> <?php echo APP_NAME; ?>
                </h1>
                <p class="text-gray-600">Create your account to get started</p>
            </div>

            <!-- Registration Form -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Sign Up</h2>

                <?php if ($from_search): ?>
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                        <p class="text-blue-800 font-semibold">
                            <i class="fas fa-search"></i> Searching for: "<?php echo htmlspecialchars($search_term); ?>"
                        </p>
                        <p class="text-blue-600 text-sm mt-1">
                            Create an account to search and apply for jobs
                        </p>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                        <p class="text-red-700"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <!-- User Type Selection -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-3">I am a:</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" name="user_type" value="applicant" class="peer sr-only" required <?php echo $from_search ? 'checked' : ''; ?>>
                                <div class="border-2 border-gray-300 rounded-lg p-4 text-center peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition">
                                    <i class="fas fa-user text-3xl text-indigo-500 mb-2"></i>
                                    <p class="font-semibold">Job Seeker</p>
                                    <p class="text-xs text-gray-500">Find jobs</p>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="user_type" value="employer" class="peer sr-only" required>
                                <div class="border-2 border-gray-300 rounded-lg p-4 text-center peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition">
                                    <i class="fas fa-building text-3xl text-indigo-500 mb-2"></i>
                                    <p class="font-semibold">Employer</p>
                                    <p class="text-xs text-gray-500">Post jobs</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-envelope text-gray-400"></i> Email Address
                        </label>
                        <input type="email" name="email" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                               placeholder="your.email@example.com"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-lock text-gray-400"></i> Password
                        </label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                               placeholder="Minimum 6 characters">
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-lock text-gray-400"></i> Confirm Password
                        </label>
                        <input type="password" name="confirm_password" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                               placeholder="Re-enter your password">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition duration-200">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                </form>

                <!-- Login Link -->
                <div class="mt-6 text-center">
                    <p class="text-gray-600">
                        Already have an account?
                        <a href="login.php" class="text-indigo-600 font-semibold hover:underline">Sign In</a>
                    </p>
                </div>
            </div>

            <!-- Back to Home -->
            <div class="text-center mt-6">
                <a href="../index.php" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</body>
</html>
