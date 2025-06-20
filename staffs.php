<?php
// Include configuration file first
require_once 'config.php';

// Start session only if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // Create database connection using config constants
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Initialize message variables
$message = '';
$message_type = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    try {
        switch ($_POST['action']) {
            case 'add':
                // Add new staff member
                $stmt = $pdo->prepare("INSERT INTO employees (first_name, last_name, email, phone, position, department, salary, hire_date, status, address, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt->execute([
                    $_POST['first_name'],
                    $_POST['last_name'],
                    $_POST['email'],
                    $_POST['phone'],
                    $_POST['position'],
                    $_POST['department'],
                    $_POST['salary'],
                    $_POST['hire_date'],
                    $_POST['status'],
                    $_POST['address'],
                    $hashed_password
                ]);
                $message = "Staff member added successfully!";
                $message_type = "success";
                break;
                
            case 'edit':
                // Update existing staff member
                $update_fields = [
                    $_POST['first_name'],
                    $_POST['last_name'],
                    $_POST['email'],
                    $_POST['phone'],
                    $_POST['position'],
                    $_POST['department'],
                    $_POST['salary'],
                    $_POST['hire_date'],
                    $_POST['status'],
                    $_POST['address'],
                    $_POST['employee_id']
                ];
                
                $sql = "UPDATE employees SET 
                    first_name = ?, 
                    last_name = ?, 
                    email = ?, 
                    phone = ?, 
                    position = ?, 
                    department = ?, 
                    salary = ?, 
                    hire_date = ?, 
                    status = ?, 
                    address = ? 
                WHERE employee_id = ?";
                
                if (!empty($_POST['password'])) {
                    $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $sql = "UPDATE employees SET 
                        first_name = ?, 
                        last_name = ?, 
                        email = ?, 
                        phone = ?, 
                        position = ?, 
                        department = ?, 
                        salary = ?, 
                        hire_date = ?, 
                        status = ?, 
                        address = ?,
                        password = ? 
                    WHERE employee_id = ?";
                    $update_fields = [
                        $_POST['first_name'],
                        $_POST['last_name'],
                        $_POST['email'],
                        $_POST['phone'],
                        $_POST['position'],
                        $_POST['department'],
                        $_POST['salary'],
                        $_POST['hire_date'],
                        $_POST['status'],
                        $_POST['address'],
                        $hashed_password,
                        $_POST['employee_id']
                    ];
                }
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute($update_fields);
                $message = "Staff member updated successfully!";
                $message_type = "success";
                break;
                
            case 'delete':
                // Delete staff member
                $stmt = $pdo->prepare("DELETE FROM employees WHERE employee_id = ?");
                $stmt->execute([$_POST['employee_id']]);
                $message = "Staff member deleted successfully!";
                $message_type = "success";
                break;
        }
    } catch(PDOException $e) {
        $message = "Database error: " . $e->getMessage();
        $message_type = "error";
    } catch(Exception $e) {
        $message = "Error: " . $e->getMessage();
        $message_type = "error";
    }
}

// Fetch all staff members
try {
    $stmt = $pdo->query("SELECT * FROM employees ORDER BY created_at DESC");
    $staff_members = $stmt->fetchAll();
} catch(PDOException $e) {
    $staff_members = [];
    $message = "Error fetching staff: " . $e->getMessage();
    $message_type = "error";
}

// Get staff for editing
$edit_staff = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM employees WHERE employee_id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_staff = $stmt->fetch();
    } catch(PDOException $e) {
        $message = "Error fetching staff details: " . $e->getMessage();
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        /* Custom animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-lg border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo and Title -->
                <div class="flex items-center">
                    <button onclick="goBack()" class="mr-4 p-2 rounded-md hover:bg-gray-100 transition duration-200">
                        <i data-feather="arrow-left" class="h-5 w-5 text-gray-600"></i>
                    </button>
                    <div class="flex items-center">
                        <i data-feather="users" class="h-8 w-8 text-blue-600"></i>
                        <div class="ml-3">
                            <h1 class="text-xl font-bold text-gray-900">Staff Management</h1>
                        </div>
                    </div>
                </div>
                
                <!-- Back to Dashboard Button -->
                <button onclick="goBack()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200 flex items-center space-x-2">
                    <i data-feather="home" class="h-4 w-4"></i>
                    <span class="hidden sm:inline">Dashboard</span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Alert Messages -->
    <?php if (!empty($message)): ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div class="<?php echo $message_type === 'success' ? 'bg-green-100 border-green-500 text-green-700' : 'bg-red-100 border-red-500 text-red-700'; ?> border-l-4 p-4 rounded-md shadow-sm">
            <div class="flex items-center">
                <i data-feather="<?php echo $message_type === 'success' ? 'check-circle' : 'alert-circle'; ?>" class="h-5 w-5 mr-2"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Staff Management</h2>
            <p class="text-gray-600">Add, edit, and manage your staff members</p>
        </div>

        <!-- Add/Edit Staff Form -->
        <div class="bg-white rounded-lg shadow-md mb-8 fade-in-up">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    <?php echo $edit_staff ? 'Edit Staff Member' : 'Add New Staff Member'; ?>
                </h3>
            </div>
            <div class="p-6">
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="<?php echo $edit_staff ? 'edit' : 'add'; ?>">
                    <?php if ($edit_staff): ?>
                        <input type="hidden" name="employee_id" value="<?php echo $edit_staff['employee_id']; ?>">
                    <?php endif; ?>

                    <!-- Personal Information -->
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-4">Personal Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                                <input type="text" id="first_name" name="first_name" required
                                       value="<?php echo $edit_staff ? htmlspecialchars($edit_staff['first_name']) : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" required
                                       value="<?php echo $edit_staff ? htmlspecialchars($edit_staff['last_name']) : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                <input type="email" id="email" name="email" required
                                       value="<?php echo $edit_staff ? htmlspecialchars($edit_staff['email']) : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" required
                                       value="<?php echo $edit_staff ? htmlspecialchars($edit_staff['phone']) : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                    </div>

                    <!-- Professional Information -->
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-4">Professional Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <label for="position" class="block text-sm font-medium text-gray-700 mb-2">Position *</label>
                                <input type="text" id="position" name="position" required
                                       value="<?php echo $edit_staff ? htmlspecialchars($edit_staff['position']) : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="department" class="block text-sm font-medium text-gray-700 mb-2">Department *</label>
                                <select id="department" name="department" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Department</option>
                                    <option value="Administration" <?php echo ($edit_staff && $edit_staff['department'] === 'Administration') ? 'selected' : ''; ?>>Administration</option>
                                    <option value="Academic" <?php echo ($edit_staff && $edit_staff['department'] === 'Academic') ? 'selected' : ''; ?>>Academic</option>
                                    <option value="Finance" <?php echo ($edit_staff && $edit_staff['department'] === 'Finance') ? 'selected' : ''; ?>>Finance</option>
                                    <option value="IT" <?php echo ($edit_staff && $edit_staff['department'] === 'IT') ? 'selected' : ''; ?>>IT</option>
                                    <option value="HR" <?php echo ($edit_staff && $edit_staff['department'] === 'HR') ? 'selected' : ''; ?>>HR</option>
                                    <option value="Maintenance" <?php echo ($edit_staff && $edit_staff['department'] === 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                                    <option value="Security" <?php echo ($edit_staff && $edit_staff['department'] === 'Security') ? 'selected' : ''; ?>>Security</option>
                                </select>
                            </div>
                            <div>
                                <label for="salary" class="block text-sm font-medium text-gray-700 mb-2">Salary</label>
                                <input type="number" id="salary" name="salary" step="0.01" min="0"
                                       value="<?php echo $edit_staff ? $edit_staff['salary'] : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="hire_date" class="block text-sm font-medium text-gray-700 mb-2">Hire Date *</label>
                                <input type="date" id="hire_date" name="hire_date" required
                                       value="<?php echo $edit_staff ? $edit_staff['hire_date'] : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                                <select id="status" name="status" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="Active" <?php echo ($edit_staff && $edit_staff['status'] === 'Active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="Inactive" <?php echo ($edit_staff && $edit_staff['status'] === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                                    <option value="On Leave" <?php echo ($edit_staff && $edit_staff['status'] === 'On Leave') ? 'selected' : ''; ?>>On Leave</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-4">Additional Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                                <textarea id="address" name="address" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?php echo $edit_staff ? htmlspecialchars($edit_staff['address']) : ''; ?></textarea>
                            </div>
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                    Password <?php echo $edit_staff ? '(Leave blank to keep current)' : '*'; ?>
                                </label>
                                <input type="password" id="password" name="password" <?php echo $edit_staff ? '' : 'required'; ?>
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <p class="text-xs text-gray-500 mt-1">Minimum 6 characters</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <button type="submit" class="flex-1 sm:flex-none bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md font-medium transition duration-200 flex items-center justify-center space-x-2">
                            <i data-feather="<?php echo $edit_staff ? 'save' : 'user-plus'; ?>" class="h-4 w-4"></i>
                            <span><?php echo $edit_staff ? 'Update Staff' : 'Add Staff'; ?></span>
                        </button>
                        <?php if ($edit_staff): ?>
                        <a href="staffs.php" class="flex-1 sm:flex-none bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-md font-medium transition duration-200 flex items-center justify-center space-x-2">
                            <i data-feather="x" class="h-4 w-4"></i>
                            <span>Cancel</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Staff List -->
        <div class="bg-white rounded-lg shadow-md fade-in-up" style="animation-delay: 0.2s;">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Staff Members</h3>
            </div>
            
            <!-- Mobile View -->
            <div class="md:hidden">
                <?php if (empty($staff_members)): ?>
                    <div class="p-6 text-center text-gray-500">
                        <i data-feather="users" class="h-12 w-12 mx-auto mb-4 text-gray-300"></i>
                        <p>No staff members found.</p>
                    </div>
                <?php else: ?>
                    <div class="divide-y divide-gray-200">
                        <?php foreach ($staff_members as $staff): ?>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-medium text-gray-900">
                                    <?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?>
                                </h4>
                                <span class="px-2 py-1 text-xs rounded-full <?php echo $staff['status'] === 'Active' ? 'bg-green-100 text-green-800' : ($staff['status'] === 'On Leave' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                    <?php echo htmlspecialchars($staff['status']); ?>
                                </span>
                            </div>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p><strong>Position:</strong> <?php echo htmlspecialchars($staff['position']); ?></p>
                                <p><strong>Department:</strong> <?php echo htmlspecialchars($staff['department']); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($staff['email']); ?></p>
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($staff['phone']); ?></p>
                            </div>
                            <div class="flex space-x-2 mt-3">
                                <a href="?edit=<?php echo $staff['employee_id']; ?>" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200 text-center">
                                    Edit
                                </a>
                                <button onclick="deleteStaff(<?php echo $staff['employee_id']; ?>)" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200">
                                    Delete
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto custom-scrollbar">
                <?php if (empty($staff_members)): ?>
                    <div class="p-8 text-center text-gray-500">
                        <i data-feather="users" class="h-16 w-16 mx-auto mb-4 text-gray-300"></i>
                        <p class="text-lg">No staff members found.</p>
                        <p class="text-sm">Add your first staff member using the form above.</p>
                    </div>
                <?php else: ?>
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($staff_members as $staff): ?>
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo htmlspecialchars($staff['position']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo htmlspecialchars($staff['department']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo htmlspecialchars($staff['email']); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo htmlspecialchars($staff['phone']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $staff['status'] === 'Active' ? 'bg-green-100 text-green-800' : ($staff['status'] === 'On Leave' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                        <?php echo htmlspecialchars($staff['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <a href="?edit=<?php echo $staff['employee_id']; ?>" class="text-blue-600 hover:text-blue-900 transition duration-150">Edit</a>
                                    <button onclick="deleteStaff(<?php echo $staff['employee_id']; ?>)" class="text-red-600 hover:text-red-900 transition duration-150">Delete</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <i data-feather="alert-triangle" class="h-6 w-6 text-red-600 mr-3"></i>
                    <h3 class="text-lg font-medium text-gray-900">Confirm Delete</h3>
                </div>
                <p class="text-sm text-gray-500 mb-6">Are you sure you want to delete this staff member? This action cannot be undone.</p>
                <div class="flex space-x-3">
                    <button onclick="confirmDelete()" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                        Delete
                    </button>
                    <button onclick="closeDeleteModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Feather Icons
        feather.replace();

        // Navigation functions
        function goBack() {
            window.location.href = 'admin_dashboard.php';
        }

        // Delete functionality
        let deleteEmployeeId = null;

        function deleteStaff(employeeId) {
            deleteEmployeeId = employeeId;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            deleteEmployeeId = null;
        }

        function confirmDelete() {
            if (deleteEmployeeId) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="employee_id" value="${deleteEmployeeId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const password = document.getElementById('password').value;
                    const isEdit = document.querySelector('input[name="action"]').value === 'edit';
                    
                    if (!isEdit && password.length < 6) {
                        e.preventDefault();
                        alert('Password must be at least 6 characters long.');
                        return false;
                    }
                    
                    if (isEdit && password && password.length < 6) {
                        e.preventDefault();
                        alert('Password must be at least 6 characters long.');
                        return false;
                    }
                });
            }

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('[class*="bg-green-100"], [class*="bg-red-100"]');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        alert.remove();
                    }, 300);
                }, 5000);
            });
        });

        // Responsive handling
        window.addEventListener('resize', function() {
            // Close modal on small screens if open
            if (window.innerWidth < 768) {
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>