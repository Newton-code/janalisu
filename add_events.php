<?php
// Include configuration file
require_once 'config.php';

// Start session if not active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // Create database connection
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
                // Validate required fields
                $required = ['title', 'event_date', 'start_time', 'end_time', 'location', 'organizer', 'status'];
                foreach ($required as $field) {
                    if (empty($_POST[$field])) {
                        throw new Exception("Please fill in all required fields");
                    }
                }

                // Validate date/time
                if (strtotime($_POST['end_time']) <= strtotime($_POST['start_time'])) {
                    throw new Exception("End time must be after start time");
                }

                // Add new event
                $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, start_time, end_time, location, organizer, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $_POST['title'],
                    $_POST['description'] ?? '',
                    $_POST['event_date'],
                    $_POST['start_time'],
                    $_POST['end_time'],
                    $_POST['location'],
                    $_POST['organizer'],
                    $_POST['status']
                ]);
                $message = "Event added successfully!";
                $message_type = "success";
                break;
                
            case 'edit':
                // Validate required fields
                $required = ['title', 'event_date', 'start_time', 'end_time', 'location', 'organizer', 'status'];
                foreach ($required as $field) {
                    if (empty($_POST[$field])) {
                        throw new Exception("Please fill in all required fields");
                    }
                }

                // Validate date/time
                if (strtotime($_POST['end_time']) <= strtotime($_POST['start_time'])) {
                    throw new Exception("End time must be after start time");
                }

                // Update existing event
                $stmt = $pdo->prepare("UPDATE events SET 
                    title = ?, 
                    description = ?, 
                    event_date = ?, 
                    start_time = ?, 
                    end_time = ?, 
                    location = ?, 
                    organizer = ?, 
                    status = ? 
                WHERE event_id = ?");
                
                $stmt->execute([
                    $_POST['title'],
                    $_POST['description'] ?? '',
                    $_POST['event_date'],
                    $_POST['start_time'],
                    $_POST['end_time'],
                    $_POST['location'],
                    $_POST['organizer'],
                    $_POST['status'],
                    $_POST['event_id']
                ]);
                $message = "Event updated successfully!";
                $message_type = "success";
                break;
                
            case 'delete':
                // Delete event
                $stmt = $pdo->prepare("DELETE FROM events WHERE event_id = ?");
                $stmt->execute([$_POST['event_id']]);
                $message = "Event deleted successfully!";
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

// Fetch all events
try {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC, start_time ASC");
    $events = $stmt->fetchAll();
} catch(PDOException $e) {
    $events = [];
    $message = "Error fetching events: " . $e->getMessage();
    $message_type = "error";
}

// Get event for editing
$edit_event = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM events WHERE event_id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_event = $stmt->fetch();
    } catch(PDOException $e) {
        $message = "Error fetching event details: " . $e->getMessage();
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management - Admin Dashboard</title>
    <!-- Proper Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
    <!-- Favicon -->
    <link rel="icon" href="data:,">
    <style>
        /* Custom animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
        
        /* Ensure modal is properly positioned */
        .modal-container {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: none;
            align-items: center;
            justify-content: center;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 50;
        }
        
        /* Smooth transitions for alerts */
        .alert-transition {
            transition: opacity 0.3s ease, transform 0.3s ease;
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
                        <i data-feather="calendar" class="h-8 w-8 text-blue-600"></i>
                        <div class="ml-3">
                            <h1 class="text-xl font-bold text-gray-900">Event Management</h1>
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 alert-transition">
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
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Event Management</h2>
            <p class="text-gray-600">Add, edit, and manage your events</p>
        </div>

        <!-- Add/Edit Event Form -->
        <div class="bg-white rounded-lg shadow-md mb-8 fade-in-up">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    <?php echo $edit_event ? 'Edit Event' : 'Add New Event'; ?>
                </h3>
            </div>
            <div class="p-6">
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="<?php echo $edit_event ? 'edit' : 'add'; ?>">
                    <?php if ($edit_event): ?>
                        <input type="hidden" name="event_id" value="<?php echo $edit_event['event_id']; ?>">
                    <?php endif; ?>

                    <!-- Event Information -->
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-4">Event Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                                <input type="text" id="title" name="title" required
                                       value="<?php echo $edit_event ? htmlspecialchars($edit_event['title']) : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="event_date" class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                                <input type="date" id="event_date" name="event_date" required
                                       value="<?php echo $edit_event ? $edit_event['event_date'] : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">Start Time *</label>
                                <input type="time" id="start_time" name="start_time" required
                                       value="<?php echo $edit_event ? substr($edit_event['start_time'], 0, 5) : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">End Time *</label>
                                <input type="time" id="end_time" name="end_time" required
                                       value="<?php echo $edit_event ? substr($edit_event['end_time'], 0, 5) : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                                <input type="text" id="location" name="location" required
                                       value="<?php echo $edit_event ? htmlspecialchars($edit_event['location']) : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="organizer" class="block text-sm font-medium text-gray-700 mb-2">Organizer *</label>
                                <input type="text" id="organizer" name="organizer" required
                                       value="<?php echo $edit_event ? htmlspecialchars($edit_event['organizer']) : ''; ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                                <select id="status" name="status" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="Scheduled" <?php echo ($edit_event && $edit_event['status'] === 'Scheduled') ? 'selected' : ''; ?>>Scheduled</option>
                                    <option value="Cancelled" <?php echo ($edit_event && $edit_event['status'] === 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                    <option value="Completed" <?php echo ($edit_event && $edit_event['status'] === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                    <option value="Postponed" <?php echo ($edit_event && $edit_event['status'] === 'Postponed') ? 'selected' : ''; ?>>Postponed</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-6">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea id="description" name="description" rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo $edit_event ? htmlspecialchars($edit_event['description']) : ''; ?></textarea>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <button type="submit" class="flex-1 sm:flex-none bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md font-medium transition duration-200 flex items-center justify-center space-x-2">
                            <i data-feather="<?php echo $edit_event ? 'save' : 'plus'; ?>" class="h-4 w-4"></i>
                            <span><?php echo $edit_event ? 'Update Event' : 'Add Event'; ?></span>
                        </button>
                        <?php if ($edit_event): ?>
                        <a href="add_events.php" class="flex-1 sm:flex-none bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-md font-medium transition duration-200 flex items-center justify-center space-x-2">
                            <i data-feather="x" class="h-4 w-4"></i>
                            <span>Cancel</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Events List -->
        <div class="bg-white rounded-lg shadow-md fade-in-up" style="animation-delay: 0.2s;">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Upcoming Events</h3>
            </div>
            
            <!-- Mobile View -->
            <div class="md:hidden">
                <?php if (empty($events)): ?>
                    <div class="p-6 text-center text-gray-500">
                        <i data-feather="calendar" class="h-12 w-12 mx-auto mb-4 text-gray-300"></i>
                        <p>No events found.</p>
                    </div>
                <?php else: ?>
                    <div class="divide-y divide-gray-200">
                        <?php foreach ($events as $event): ?>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-medium text-gray-900">
                                    <?php echo htmlspecialchars($event['title']); ?>
                                </h4>
                                <span class="px-2 py-1 text-xs rounded-full <?php echo $event['status'] === 'Scheduled' ? 'bg-green-100 text-green-800' : ($event['status'] === 'Completed' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800'); ?>">
                                    <?php echo htmlspecialchars($event['status']); ?>
                                </span>
                            </div>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p><strong>Date:</strong> <?php echo date('M j, Y', strtotime($event['event_date'])); ?></p>
                                <p><strong>Time:</strong> <?php echo date('g:i a', strtotime($event['start_time'])) . ' - ' . date('g:i a', strtotime($event['end_time'])); ?></p>
                                <p><strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
                                <p><strong>Organizer:</strong> <?php echo htmlspecialchars($event['organizer']); ?></p>
                            </div>
                            <div class="flex space-x-2 mt-3">
                                <a href="?edit=<?php echo $event['event_id']; ?>" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200 text-center">
                                    Edit
                                </a>
                                <button onclick="deleteEvent(<?php echo $event['event_id']; ?>)" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200">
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
                <?php if (empty($events)): ?>
                    <div class="p-8 text-center text-gray-500">
                        <i data-feather="calendar" class="h-16 w-16 mx-auto mb-4 text-gray-300"></i>
                        <p class="text-lg">No events found.</p>
                        <p class="text-sm">Add your first event using the form above.</p>
                    </div>
                <?php else: ?>
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Organizer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($events as $event): ?>
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($event['title']); ?>
                                    </div>
                                    <div class="text-sm text-gray-500 mt-1">
                                      <?php echo htmlspecialchars(substr($event['description'], 0, 50) . (strlen($event['description']) > 50 ? '...' : '')); ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo date('M j, Y', strtotime($event['event_date'])); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo date('g:i a', strtotime($event['start_time'])) . ' - ' . date('g:i a', strtotime($event['end_time'])); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo htmlspecialchars($event['location']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo htmlspecialchars($event['organizer']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $event['status'] === 'Scheduled' ? 'bg-green-100 text-green-800' : ($event['status'] === 'Completed' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800'); ?>">
                                        <?php echo htmlspecialchars($event['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <a href="?edit=<?php echo $event['event_id']; ?>" class="text-blue-600 hover:text-blue-900 transition duration-150">Edit</a>
                                    <button onclick="deleteEvent(<?php echo $event['event_id']; ?>)" class="text-red-600 hover:text-red-900 transition duration-150">Delete</button>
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
    <div id="deleteModal" class="modal-container">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <i data-feather="alert-triangle" class="h-6 w-6 text-red-600 mr-3"></i>
                    <h3 class="text-lg font-medium text-gray-900">Confirm Delete</h3>
                </div>
                <p class="text-sm text-gray-500 mb-6">Are you sure you want to delete this event? This action cannot be undone.</p>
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
        let deleteEventId = null;

        function deleteEvent(eventId) {
            deleteEventId = eventId;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            deleteEventId = null;
        }

        function confirmDelete() {
            if (deleteEventId) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="event_id" value="${deleteEventId}">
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
                    const startTime = document.getElementById('start_time').value;
                    const endTime = document.getElementById('end_time').value;
                    
                    if (startTime && endTime && startTime >= endTime) {
                        e.preventDefault();
                        alert('End time must be after start time');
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
    </script>
</body>
</html>