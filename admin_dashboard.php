<?php
// Start session at the very beginning - only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php'; // Includes DB connection

// Debug: Check session variables (remove in production)
// echo "Session admin_logged_in: " . (isset($_SESSION['admin_logged_in']) ? $_SESSION['admin_logged_in'] : 'not set') . "<br>";
// echo "Session user_role: " . (isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'not set') . "<br>";

// Check if admin is logged in - redirect to login if not
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Make sure we don't redirect if we're already on the login page
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header('Location: login.php');
        exit();
    }
}

// Optional: Additional security check for admin role (comment out if not using roles)
/*
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header('Location: login.php');
        exit();
    }
}
*/

// Optional: Session timeout check (e.g., 30 minutes)
$session_timeout = 1800; // 30 minutes in seconds
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $session_timeout) {
    // Session expired
    session_unset();
    session_destroy();
    header('Location: login.php?timeout=1');
    exit();
}
$_SESSION['last_activity'] = time(); // Update last activity time

try {
    // Total students
    $stmt = $pdo->query("SELECT COUNT(*) as total_students FROM students");
    $total_students = $stmt->fetch(PDO::FETCH_ASSOC)['total_students'];
        
    // Active students
    $stmt = $pdo->query("SELECT COUNT(*) as active_students FROM students WHERE status = 'Active'");
    $active_students = $stmt->fetch(PDO::FETCH_ASSOC)['active_students'];
        
    // Total staff/employees
    $stmt = $pdo->query("SELECT COUNT(*) as total_staff FROM employees");
    $total_staff = $stmt->fetch(PDO::FETCH_ASSOC)['total_staff'];
        
    // Active staff
    $stmt = $pdo->query("SELECT COUNT(*) as active_staff FROM employees WHERE status = 'Active'");
    $active_staff = $stmt->fetch(PDO::FETCH_ASSOC)['active_staff'];
        
    // Upcoming events
    $stmt = $pdo->query("SELECT COUNT(*) as upcoming_events FROM events WHERE status = 'Scheduled' AND event_date >= CURDATE()");
    $upcoming_events = $stmt->fetch(PDO::FETCH_ASSOC)['upcoming_events'];
        
    // Total events
    $stmt = $pdo->query("SELECT COUNT(*) as total_events FROM events");
    $total_events = $stmt->fetch(PDO::FETCH_ASSOC)['total_events'];
        
    // Completed events
    $stmt = $pdo->query("SELECT COUNT(*) as completed_events FROM events WHERE status = 'Completed'");
    $completed_events = $stmt->fetch(PDO::FETCH_ASSOC)['completed_events'];
        
    // Success rate
    $success_rate = $total_events > 0 ? round(($completed_events / $total_events) * 100) : 0;
        
    // Monthly student changes
    $stmt = $pdo->query("SELECT COUNT(*) as last_month_students
                          FROM students
                          WHERE MONTH(enrollment_date) = MONTH(CURDATE()) - 1
                          AND YEAR(enrollment_date) = YEAR(CURDATE())");
    $last_month_students = $stmt->fetch(PDO::FETCH_ASSOC)['last_month_students'];
        
    $stmt = $pdo->query("SELECT COUNT(*) as this_month_students
                          FROM students
                          WHERE MONTH(enrollment_date) = MONTH(CURDATE())
                          AND YEAR(enrollment_date) = YEAR(CURDATE())");
    $this_month_students = $stmt->fetch(PDO::FETCH_ASSOC)['this_month_students'];
        
    $student_change = $this_month_students - $last_month_students;
    
} catch(PDOException $e) {
    // Log error for debugging (don't expose to user)
    error_log("Dashboard query error: " . $e->getMessage());
    
    // Set defaults on error
    $total_students = 0;
    $active_students = 0;
    $total_staff = 0;
    $active_staff = 0;
    $upcoming_events = 0;
    $success_rate = 0;
    $student_change = 0;
}

// Optional: Function to get admin name for display
$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin';
$admin_email = isset($_SESSION['admin_email']) ? $_SESSION['admin_email'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo and Title -->
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i data-feather="monitor" class="h-8 w-8 text-blue-600"></i>
                    </div>
                    <div class="ml-3">
                        <h1 class="text-xl font-bold text-gray-900">Admin Dashboard</h1>
                    </div>
                </div>
                
                <!-- User Info and Logout -->
                <div class="flex items-center space-x-4">
                    <div class="hidden md:block">
                        <div class="flex items-center space-x-2">
                            <i data-feather="user" class="h-5 w-5 text-gray-500"></i>
                            <span class="text-sm text-gray-700"><?php echo htmlspecialchars($admin_name); ?></span>
                        </div>
                    </div>
                    <button onclick="logout()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200 flex items-center space-x-2">
                        <i data-feather="log-out" class="h-4 w-4"></i>
                        <span>Logout</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Welcome back, <?php echo htmlspecialchars($admin_name); ?>!</h2>
            <p class="text-gray-600">Here's what's happening with your system today.</p>
        </div>

        <!-- Quick Actions Section -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Add Students Button -->
                <button onclick="navigateTo('students.php')" class="bg-blue-600 hover:bg-blue-700 text-white p-6 rounded-lg shadow-md card-hover transition duration-200 text-left">
                    <div class="flex items-center">
                        <i data-feather="user-plus" class="h-8 w-8 mb-3"></i>
                        <div class="ml-4">
                            <h4 class="text-lg font-semibold">Add Students</h4>
                            <p class="text-blue-100 text-sm">Register new students</p>
                        </div>
                    </div>
                </button>

                <!-- Add Staff Button -->
                <button onclick="navigateTo('staffs.php')" class="bg-green-600 hover:bg-green-700 text-white p-6 rounded-lg shadow-md card-hover transition duration-200 text-left">
                    <div class="flex items-center">
                        <i data-feather="users" class="h-8 w-8 mb-3"></i>
                        <div class="ml-4">
                            <h4 class="text-lg font-semibold">Add Staff</h4>
                            <p class="text-green-100 text-sm">Manage staff members</p>
                        </div>
                    </div>
                </button>

                <!-- Add Events Button -->
                <button onclick="navigateTo('add_events.php')" class="bg-purple-600 hover:bg-purple-700 text-white p-6 rounded-lg shadow-md card-hover transition duration-200 text-left">
                    <div class="flex items-center">
                        <i data-feather="calendar-plus" class="h-8 w-8 mb-3"></i>
                        <div class="ml-4">
                            <h4 class="text-lg font-semibold">Add Events</h4>
                            <p class="text-purple-100 text-sm">Schedule new events</p>
                        </div>
                    </div>
                </button>
            </div>
        </div>

        <!-- Analytics Section -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Analytics Overview</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Students Card -->
                <div class="bg-white rounded-lg shadow-md p-6 card-hover fade-in-up">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Students</p>
                            <p class="text-3xl font-bold text-blue-600"><?php echo number_format($total_students); ?></p>
                            <p class="text-sm text-gray-500 mt-1">
                                <span class="text-green-600"><?php echo $active_students; ?></span> active
                            </p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i data-feather="users" class="h-6 w-6 text-blue-600"></i>
                        </div>
                    </div>
                    <?php if($student_change != 0): ?>
                    <div class="mt-4 flex items-center">
                        <i data-feather="<?php echo $student_change > 0 ? 'trending-up' : 'trending-down'; ?>" class="h-4 w-4 <?php echo $student_change > 0 ? 'text-green-500' : 'text-red-500'; ?>"></i>
                        <span class="text-sm <?php echo $student_change > 0 ? 'text-green-600' : 'text-red-600'; ?> ml-1">
                            <?php echo $student_change > 0 ? '+' : ''; ?><?php echo $student_change; ?> this month
                        </span>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Total Staff Card -->
                <div class="bg-white rounded-lg shadow-md p-6 card-hover fade-in-up" style="animation-delay: 0.1s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Staff</p>
                            <p class="text-3xl font-bold text-green-600"><?php echo number_format($total_staff); ?></p>
                            <p class="text-sm text-gray-500 mt-1">
                                <span class="text-green-600"><?php echo $active_staff; ?></span> active
                            </p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i data-feather="user-check" class="h-6 w-6 text-green-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Events Card -->
                <div class="bg-white rounded-lg shadow-md p-6 card-hover fade-in-up" style="animation-delay: 0.2s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Events</p>
                            <p class="text-3xl font-bold text-purple-600"><?php echo number_format($total_events); ?></p>
                            <p class="text-sm text-gray-500 mt-1">
                                <span class="text-orange-600"><?php echo $upcoming_events; ?></span> upcoming
                            </p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i data-feather="calendar" class="h-6 w-6 text-purple-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Success Rate Card -->
                <div class="bg-white rounded-lg shadow-md p-6 card-hover fade-in-up" style="animation-delay: 0.3s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Success Rate</p>
                            <p class="text-3xl font-bold text-orange-600"><?php echo $success_rate; ?>%</p>
                            <p class="text-sm text-gray-500 mt-1">
                                <span class="text-green-600"><?php echo $completed_events; ?></span> completed
                            </p>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-full">
                            <i data-feather="trending-up" class="h-6 w-6 text-orange-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">System Status</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="flex justify-center mb-2">
                            <div class="bg-green-100 p-2 rounded-full">
                                <i data-feather="check-circle" class="h-6 w-6 text-green-600"></i>
                            </div>
                        </div>
                        <h4 class="text-sm font-medium text-gray-900">System Health</h4>
                        <p class="text-green-600 text-sm">All systems operational</p>
                    </div>
                    <div class="text-center">
                        <div class="flex justify-center mb-2">
                            <div class="bg-blue-100 p-2 rounded-full">
                                <i data-feather="database" class="h-6 w-6 text-blue-600"></i>
                            </div>
                        </div>
                        <h4 class="text-sm font-medium text-gray-900">Database</h4>
                        <p class="text-blue-600 text-sm">Connected & optimized</p>
                    </div>
                    <div class="text-center">
                        <div class="flex justify-center mb-2">
                            <div class="bg-purple-100 p-2 rounded-full">
                                <i data-feather="shield" class="h-6 w-6 text-purple-600"></i>
                            </div>
                        </div>
                        <h4 class="text-sm font-medium text-gray-900">Security</h4>
                        <p class="text-purple-600 text-sm">Session active</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Mobile Menu Button (if needed for future mobile nav) -->
    <div class="md:hidden fixed bottom-4 right-4">
        <button id="mobile-menu-btn" class="bg-blue-600 text-white p-3 rounded-full shadow-lg hover:bg-blue-700 transition duration-200">
            <i data-feather="menu" class="h-6 w-6"></i>
        </button>
    </div>

    <script>
        // Initialize Feather Icons
        feather.replace();

        // Navigation function
        function navigateTo(page) {
            window.location.href = page;
        }

        // Logout function
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'logout.php';
            }
        }

        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Add loading animation to cards
            const cards = document.querySelectorAll('.fade-in-up');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                }, index * 100);
            });

            // Add click feedback to buttons
            const buttons = document.querySelectorAll('button');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });

            // Auto-refresh data every 5 minutes (optional)
            // setInterval(() => {
            //     location.reload();
            // }, 300000);
        });

        // Responsive handling
        function handleResize() {
            // Add any responsive JavaScript logic here if needed
            const width = window.innerWidth;
            // You can add custom responsive behavior here
        }

        window.addEventListener('resize', handleResize);
        handleResize(); // Call on initial load
    </script>
</body>
</html>