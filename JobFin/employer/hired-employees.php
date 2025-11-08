<?php
require_once '../config/config.php';
require_once '../config/database.php';

requireEmployer();

$db = new Database();
$user_id = getUserId();

// Get employer profile
$stmt = $db->query("SELECT * FROM employer_profiles WHERE user_id = ?", [$user_id]);
$profile = $stmt->fetch();

// Handle dismissal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dismiss_employee'])) {
    $application_id = $_POST['application_id'] ?? null;
    
    if ($application_id) {
        // Verify ownership
        $verify = $db->query("
            SELECT a.id 
            FROM applications a
            JOIN jobs j ON a.job_id = j.id
            WHERE a.id = ? AND j.employer_id = ?
        ", [$application_id, $profile['id']])->fetch();
        
        if ($verify) {
            $db->query("UPDATE applications SET status = 'dismissed' WHERE id = ?", [$application_id]);
            $_SESSION['success_message'] = 'Employee dismissed successfully.';
            redirect('employer/hired-employees.php');
        }
    }
}

// Get hired employees (accepted applications)
$hired_query = "
    SELECT a.*, j.title as job_title, j.id as job_id, j.salary_min, j.salary_max,
           ap.first_name, ap.last_name, ap.phone, ap.location, ap.experience_level,
           u.email, a.updated_at as accepted_date
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN applicant_profiles ap ON a.applicant_id = ap.id
    JOIN users u ON ap.user_id = u.id
    WHERE j.employer_id = ? AND a.status = 'accepted'
    ORDER BY a.updated_at DESC
";
$hired_employees = $db->query($hired_query, [$profile['id']])->fetchAll();

// Get withdrawn employees (for dismiss option)
$withdrawn_query = "
    SELECT a.*, j.title as job_title, j.id as job_id,
           ap.first_name, ap.last_name, ap.phone, ap.location,
           u.email, a.updated_at as withdrawn_date
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN applicant_profiles ap ON a.applicant_id = ap.id
    JOIN users u ON ap.user_id = u.id
    WHERE j.employer_id = ? AND a.status = 'withdrawn'
    ORDER BY a.updated_at DESC
";
$withdrawn_employees = $db->query($withdrawn_query, [$profile['id']])->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hired Employees - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include '../includes/employer_nav.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-users text-green-600"></i> Hired Employees
            </h1>
            <p class="text-gray-600">Manage your current and past employees. Dismiss employees when their contract ends or they leave to allow them to apply to other jobs.</p>
        </div>

        <!-- Success Message -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded">
                <p class="text-green-700"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></p>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Active Employees</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo count($hired_employees); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-check text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-gray-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Withdrawn</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo count($withdrawn_employees); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-times text-gray-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-indigo-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm mb-1">Total Hired</p>
                        <p class="text-3xl font-bold text-gray-800"><?php echo count($hired_employees) + count($withdrawn_employees); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-indigo-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Employees -->
        <div class="bg-white rounded-lg shadow-md mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-user-check text-green-600"></i> Active Employees
                </h2>
                <p class="text-sm text-gray-600 mt-1">Click "Dismiss" when an employee's contract ends or they leave your company</p>
            </div>

            <?php if (empty($hired_employees)): ?>
                <div class="p-12 text-center">
                    <i class="fas fa-users text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">No Hired Employees Yet</h3>
                    <p class="text-gray-500">When applicants accept your job offers, they'll appear here.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Employee</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Position</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Experience</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Hired Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Dismiss</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($hired_employees as $employee): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12 bg-green-100 rounded-full flex items-center justify-center">
                                                <span class="text-green-600 font-bold text-lg">
                                                    <?php echo strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'], 0, 1)); ?>
                                                </span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-semibold text-gray-900">
                                                    <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?>
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($employee['location']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 font-medium"><?php echo htmlspecialchars($employee['job_title']); ?></div>
                                        <div class="text-xs text-gray-500">Job #<?php echo $employee['job_id']; ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-indigo-100 text-indigo-700">
                                            <?php echo ucfirst($employee['experience_level'] ?? 'N/A'); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm">
                                            <a href="mailto:<?php echo htmlspecialchars($employee['email']); ?>" 
                                               class="text-indigo-600 hover:underline flex items-center gap-1 mb-1">
                                                <i class="fas fa-envelope text-xs"></i>
                                                <span class="truncate max-w-[150px]"><?php echo htmlspecialchars($employee['email']); ?></span>
                                            </a>
                                            <?php if ($employee['phone']): ?>
                                                <div class="text-gray-600 text-xs">
                                                    <i class="fas fa-phone text-xs"></i> <?php echo htmlspecialchars($employee['phone']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900"><?php echo date('M j, Y', strtotime($employee['accepted_date'])); ?></div>
                                        <div class="text-xs text-gray-500"><?php echo timeAgo($employee['accepted_date']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <a href="applications.php?job=<?php echo $employee['job_id']; ?>" 
                                           class="text-indigo-600 hover:underline font-medium">
                                            <i class="fas fa-eye"></i> View Details
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <form method="POST" class="inline" onsubmit="return confirm('Dismiss <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?>? They will be able to apply to other jobs again.');">
                                            <input type="hidden" name="application_id" value="<?php echo $employee['id']; ?>">
                                            <button type="submit" name="dismiss_employee" 
                                                    class="text-red-600 hover:text-red-800 font-medium">
                                                <i class="fas fa-user-times"></i> Dismiss
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Withdrawn Employees (Found Better Job) -->
        <?php if (!empty($withdrawn_employees)): ?>
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-user-times text-gray-600"></i> Withdrawn Employees
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">Employees who found other opportunities before starting</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Employee</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Position</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Withdrawn Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($withdrawn_employees as $employee): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12 bg-gray-100 rounded-full flex items-center justify-center">
                                                <span class="text-gray-600 font-bold text-lg">
                                                    <?php echo strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'], 0, 1)); ?>
                                                </span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-semibold text-gray-900">
                                                    <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?>
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($employee['location']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 font-medium"><?php echo htmlspecialchars($employee['job_title']); ?></div>
                                        <div class="text-xs text-gray-500">Job #<?php echo $employee['job_id']; ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm">
                                            <span class="text-gray-600 text-xs truncate max-w-[150px] block">
                                                <?php echo htmlspecialchars($employee['email']); ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900"><?php echo date('M j, Y', strtotime($employee['withdrawn_date'])); ?></div>
                                        <div class="text-xs text-gray-500"><?php echo timeAgo($employee['withdrawn_date']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <form method="POST" class="inline" onsubmit="return confirm('Dismiss this employee record? This will archive it.');">
                                            <input type="hidden" name="application_id" value="<?php echo $employee['id']; ?>">
                                            <button type="submit" name="dismiss_employee" 
                                                    class="text-gray-600 hover:text-gray-800 font-medium">
                                                <i class="fas fa-archive"></i> Dismiss
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
