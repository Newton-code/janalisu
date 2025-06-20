<?php
require_once 'config.php'; // Includes session and DB connection

// Handle form submission for adding new student
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_student') {
    try {
        $stmt = $pdo->prepare("INSERT INTO students (first_name, last_name, email, phone, date_of_birth, gender, program, address, enrollment_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $_POST['first_name'],
            $_POST['last_name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['date_of_birth'],
            $_POST['gender'],
            $_POST['program'],
            $_POST['address'],
            $_POST['enrollment_date'],
            $_POST['status']
        ]);
        
        $message = "Student added successfully!";
        $messageType = "success";
    } catch(PDOException $e) {
        $message = "Error adding student: " . $e->getMessage();
        $messageType = "error";
    }
}

// Handle student deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
        $stmt->execute([$_GET['delete']]);
        $message = "Student deleted successfully!";
        $messageType = "success";
    } catch(PDOException $e) {
        $message = "Error deleting student: " . $e->getMessage();
        $messageType = "error";
    }
}

// Handle status update
if (isset($_GET['toggle_status']) && is_numeric($_GET['toggle_status'])) {
    try {
        $stmt = $pdo->prepare("SELECT status FROM students WHERE student_id = ?");
        $stmt->execute([$_GET['toggle_status']]);
        $current_status = $stmt->fetch(PDO::FETCH_ASSOC)['status'];
        
        $new_status = ($current_status == 'Active') ? 'Inactive' : 'Active';
        
        $stmt = $pdo->prepare("UPDATE students SET status = ? WHERE student_id = ?");
        $stmt->execute([$new_status, $_GET['toggle_status']]);
        
        $message = "Student status updated successfully!";
        $messageType = "success";
    } catch(PDOException $e) {
        $message = "Error updating status: " . $e->getMessage();
        $messageType = "error";
    }
}

// Fetch all students with search and filter functionality
$search = $_GET['search'] ?? '';
$filter_status = $_GET['filter_status'] ?? '';
$filter_program = $_GET['filter_program'] ?? '';

$sql = "SELECT * FROM students WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR program LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param, $search_param]);
}

if ($filter_status) {
    $sql .= " AND status = ?";
    $params[] = $filter_status;
}

if ($filter_program) {
    $sql .= " AND program LIKE ?";
    $params[] = "%$filter_program%";
}

$sql .= " ORDER BY created_at DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $program_stmt = $pdo->query("SELECT DISTINCT program FROM students ORDER BY program");
    $programs = $program_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $students = [];
    $programs = [];
    $message = "Error fetching students: " . $e->getMessage();
    $messageType = "error";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management - Admin Dashboard</title>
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

        /* Mobile responsive adjustments */
        @media (max-width: 640px) {
            .mobile-stack {
                flex-direction: column;
            }
            
            .mobile-full {
                width: 100%;
            }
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
                        <i data-feather="graduation-cap" class="h-8 w-8 text-blue-600"></i>
                        <div class="ml-3">
                            <h1 class="text-xl font-bold text-gray-900">Student Management</h1>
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
    <div id="alertContainer" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <!-- Success Alert -->
        <div id="successAlert" class="hidden bg-green-100 border-green-500 text-green-700 border-l-4 p-4 rounded-md shadow-sm">
            <div class="flex items-center">
                <i data-feather="check-circle" class="h-5 w-5 mr-2"></i>
                <span id="successMessage"></span>
            </div>
        </div>
        <!-- Error Alert -->
        <div id="errorAlert" class="hidden bg-red-100 border-red-500 text-red-700 border-l-4 p-4 rounded-md shadow-sm">
            <div class="flex items-center">
                <i data-feather="alert-circle" class="h-5 w-5 mr-2"></i>
                <span id="errorMessage"></span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Student Management</h2>
            <p class="text-gray-600">Add, edit, and manage your students</p>
        </div>

        <!-- Search and Filter Section -->
        <div class="bg-white rounded-lg shadow-md mb-8 fade-in-up">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Search & Filter</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label for="searchInput" class="block text-sm font-medium text-gray-700 mb-2">Search Students</label>
                        <input type="text" id="searchInput" placeholder="Name, email, or program..." 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label for="statusFilter" class="block text-sm font-medium text-gray-700 mb-2">Filter by Status</label>
                        <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">All Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                            <option value="Graduated">Graduated</option>
                            <option value="Suspended">Suspended</option>
                        </select>
                    </div>
                    <div>
                        <label for="programFilter" class="block text-sm font-medium text-gray-700 mb-2">Filter by Program</label>
                        <select id="programFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">All Programs</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Business Administration">Business Administration</option>
                            <option value="Engineering">Engineering</option>
                            <option value="Medicine">Medicine</option>
                            <option value="Law">Law</option>
                            <option value="Arts">Arts</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button onclick="clearFilters()" class="w-full bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                            Clear Filters
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Student Form -->
        <div class="bg-white rounded-lg shadow-md mb-8 fade-in-up">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900" id="formTitle">Add New Student</h3>
            </div>
            <div class="p-6">
                <form id="studentForm" class="space-y-6">
                    <input type="hidden" id="studentId" name="student_id">
                    <input type="hidden" id="formAction" name="action" value="add">

                    <!-- Personal Information -->
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-4">Personal Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="firstName" class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                                <input type="text" id="firstName" name="first_name" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="lastName" class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                                <input type="text" id="lastName" name="last_name" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                <input type="email" id="email" name="email" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="dateOfBirth" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth *</label>
                                <input type="date" id="dateOfBirth" name="date_of_birth" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Gender *</label>
                                <select id="gender" name="gender" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Information -->
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-4">Academic Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <label for="program" class="block text-sm font-medium text-gray-700 mb-2">Program *</label>
                                <select id="program" name="program" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Program</option>
                                    <option value="Computer Science">Computer Science</option>
                                    <option value="Business Administration">Business Administration</option>
                                    <option value="Engineering">Engineering</option>
                                    <option value="Medicine">Medicine</option>
                                    <option value="Law">Law</option>
                                    <option value="Arts">Arts</option>
                                    <option value="Mathematics">Mathematics</option>
                                    <option value="Physics">Physics</option>
                                    <option value="Chemistry">Chemistry</option>
                                    <option value="Biology">Biology</option>
                                </select>
                            </div>
                            <div>
                                <label for="enrollmentDate" class="block text-sm font-medium text-gray-700 mb-2">Enrollment Date *</label>
                                <input type="date" id="enrollmentDate" name="enrollment_date" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                                <select id="status" name="status" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                    <option value="Graduated">Graduated</option>
                                    <option value="Suspended">Suspended</option>
                                    <option value="On Leave">On Leave</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-4">Additional Information</h4>
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                                <textarea id="address" name="address" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <button type="submit" class="flex-1 sm:flex-none bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md font-medium transition duration-200 flex items-center justify-center space-x-2">
                            <i data-feather="user-plus" class="h-4 w-4"></i>
                            <span id="submitButtonText">Add Student</span>
                        </button>
                        <button type="button" id="cancelButton" onclick="cancelEdit()" class="hidden flex-1 sm:flex-none bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-md font-medium transition duration-200 flex items-center justify-center space-x-2">
                            <i data-feather="x" class="h-4 w-4"></i>
                            <span>Cancel</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Student List -->
        <div class="bg-white rounded-lg shadow-md fade-in-up" style="animation-delay: 0.2s;">
            <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center">
                <h3 class="text-lg font-semibold text-gray-900 mb-2 sm:mb-0">Student List</h3>
                <div class="text-sm text-gray-500">
                    Total: <span id="studentCount">0</span> students
                </div>
            </div>
            
            <!-- Mobile View -->
            <div class="md:hidden">
                <div id="mobileStudentList" class="divide-y divide-gray-200">
                    <!-- Mobile student cards will be populated here -->
                </div>
                <div id="mobileEmptyState" class="hidden p-6 text-center text-gray-500">
                    <i data-feather="graduation-cap" class="h-12 w-12 mx-auto mb-4 text-gray-300"></i>
                    <p>No students found.</p>
                </div>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto custom-scrollbar">
                <div id="desktopEmptyState" class="hidden p-8 text-center text-gray-500">
                    <i data-feather="graduation-cap" class="h-16 w-16 mx-auto mb-4 text-gray-300"></i>
                    <p class="text-lg">No students found.</p>
                    <p class="text-sm">Add your first student using the form above.</p>
                </div>
                <table id="studentTable" class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enrollment</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="studentTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Student rows will be populated here -->
                    </tbody>
                </table>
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
                <p class="text-sm text-gray-500 mb-6">Are you sure you want to delete this student? This action cannot be undone.</p>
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

// Global variables
let deleteStudentId = null;
let studentsData = [];

// Navigation functions
function goBack() {
    window.location.href = 'admin_dashboard.php';
}

// Show alerts from PHP (this will be populated by PHP)
function showAlert(message, type) {
    const alertContainer = document.getElementById(`${type}Alert`);
    const messageElement = document.getElementById(`${type}Message`);
    
    if (alertContainer && messageElement) {
        messageElement.textContent = message;
        alertContainer.classList.remove('hidden');
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            alertContainer.classList.add('hidden');
        }, 5000);
        
        feather.replace();
    }
}

// Form submission handler
document.getElementById('studentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const formAction = document.getElementById('formAction').value;
    
    if (formAction === 'add') {
        // For adding new student
        formData.append('action', 'add_student');
        
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = window.location.pathname;
        
        // Add all form data as hidden inputs
        for (let [key, value] of formData.entries()) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }
        
        document.body.appendChild(form);
        form.submit();
    } else if (formAction === 'edit') {
        // For editing existing student
        const studentId = document.getElementById('studentId').value;
        formData.append('action', 'edit_student');
        formData.append('student_id', studentId);
        
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = window.location.pathname;
        
        // Add all form data as hidden inputs
        for (let [key, value] of formData.entries()) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }
        
        document.body.appendChild(form);
        form.submit();
    }
});

// Edit student function
function editStudent(studentId) {
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('edit', studentId);
    window.location.href = window.location.pathname + '?' + urlParams.toString();
}

// Cancel edit function
function cancelEdit() {
    // Remove edit parameter and reload
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.delete('edit');
    const newUrl = urlParams.toString() ? 
        window.location.pathname + '?' + urlParams.toString() : 
        window.location.pathname;
    window.location.href = newUrl;
}

// Delete functionality
function deleteStudent(studentId) {
    deleteStudentId = studentId;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
    deleteStudentId = null;
}

function confirmDelete() {
    if (deleteStudentId) {
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('delete', deleteStudentId);
        window.location.href = window.location.pathname + '?' + urlParams.toString();
    }
}

// Toggle status function
function toggleStatus(studentId) {
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('toggle_status', studentId);
    window.location.href = window.location.pathname + '?' + urlParams.toString();
}

// Search and filter functionality
function filterAndDisplayStudents() {
    const search = document.getElementById('searchInput').value;
    const statusFilter = document.getElementById('statusFilter').value;
    const programFilter = document.getElementById('programFilter').value;
    
    // Build query parameters
    const params = new URLSearchParams();
    if (search) params.append('search', search);
    if (statusFilter) params.append('filter_status', statusFilter);
    if (programFilter) params.append('filter_program', programFilter);
    
    // Preserve edit parameter if exists
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('edit')) {
        params.append('edit', urlParams.get('edit'));
    }
    
    const newUrl = params.toString() ? 
        window.location.pathname + '?' + params.toString() : 
        window.location.pathname;
    window.location.href = newUrl;
}

// Clear filters function
function clearFilters() {
    // Preserve edit parameter if exists
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('edit')) {
        window.location.href = window.location.pathname + '?edit=' + urlParams.get('edit');
    } else {
        window.location.href = window.location.pathname;
    }
}

// Render student list (for client-side updates)
function renderStudentList(students) {
    const tableBody = document.getElementById('studentTableBody');
    const mobileList = document.getElementById('mobileStudentList');
    const studentCount = document.getElementById('studentCount');
    const desktopEmptyState = document.getElementById('desktopEmptyState');
    const mobileEmptyState = document.getElementById('mobileEmptyState');
    const studentTable = document.getElementById('studentTable');
    
    // Update student count
    if (studentCount) {
        studentCount.textContent = students.length;
    }
    
    if (students.length === 0) {
        // Show empty states
        if (desktopEmptyState) desktopEmptyState.classList.remove('hidden');
        if (mobileEmptyState) mobileEmptyState.classList.remove('hidden');
        if (studentTable) studentTable.style.display = 'none';
        if (mobileList) mobileList.innerHTML = '';
        return;
    }
    
    // Hide empty states
    if (desktopEmptyState) desktopEmptyState.classList.add('hidden');
    if (mobileEmptyState) mobileEmptyState.classList.add('hidden');
    if (studentTable) studentTable.style.display = 'table';
    
    // Render desktop table
    if (tableBody) {
        tableBody.innerHTML = students.map(student => `
            <tr class="hover:bg-gray-50 transition duration-200">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <span class="text-sm font-medium text-blue-800">
                                    ${student.first_name.charAt(0)}${student.last_name.charAt(0)}
                                </span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">
                                ${escapeHtml(student.first_name)} ${escapeHtml(student.last_name)}
                            </div>
                            <div class="text-sm text-gray-500">ID: ${student.student_id}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">${escapeHtml(student.program)}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">${escapeHtml(student.email)}</div>
                    <div class="text-sm text-gray-500">${escapeHtml(student.phone)}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">${formatDate(student.enrollment_date)}</div>
                    <div class="text-sm text-gray-500">Age: ${calculateAge(student.date_of_birth)}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${getStatusColor(student.status)}">
                        ${escapeHtml(student.status)}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="flex space-x-2">
                        <button onclick="editStudent(${student.student_id})" 
                                class="text-blue-600 hover:text-blue-900 p-1 rounded hover:bg-blue-50 transition duration-200"
                                title="Edit Student">
                            <i data-feather="edit" class="h-4 w-4"></i>
                        </button>
                        <button onclick="toggleStatus(${student.student_id})" 
                                class="text-yellow-600 hover:text-yellow-900 p-1 rounded hover:bg-yellow-50 transition duration-200"
                                title="Toggle Status">
                            <i data-feather="toggle-left" class="h-4 w-4"></i>
                        </button>
                        <button onclick="deleteStudent(${student.student_id})" 
                                class="text-red-600 hover:text-red-900 p-1 rounded hover:bg-red-50 transition duration-200"
                                title="Delete Student">
                            <i data-feather="trash-2" class="h-4 w-4"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }
    
    // Render mobile cards
    if (mobileList) {
        mobileList.innerHTML = students.map(student => `
            <div class="p-4">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center">
                            <span class="text-sm font-medium text-blue-800">
                                ${student.first_name.charAt(0)}${student.last_name.charAt(0)}
                            </span>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-900 truncate">
                                ${escapeHtml(student.first_name)} ${escapeHtml(student.last_name)}
                            </p>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${getStatusColor(student.status)}">
                                ${escapeHtml(student.status)}
                            </span>
                        </div>
                        <p class="text-sm text-gray-500">${escapeHtml(student.program)}</p>
                        <p class="text-sm text-gray-500">${escapeHtml(student.email)}</p>
                        <p class="text-sm text-gray-500">${escapeHtml(student.phone)}</p>
                        <div class="mt-2 flex space-x-3">
                            <button onclick="editStudent(${student.student_id})" 
                                    class="text-blue-600 hover:text-blue-900 text-sm">
                                Edit
                            </button>
                            <button onclick="toggleStatus(${student.student_id})" 
                                    class="text-yellow-600 hover:text-yellow-900 text-sm">
                                Toggle Status
                            </button>
                            <button onclick="deleteStudent(${student.student_id})" 
                                    class="text-red-600 hover:text-red-900 text-sm">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    }
    
    // Re-initialize Feather icons
    feather.replace();
}

// Helper functions
function getStatusColor(status) {
    switch (status) {
        case 'Active':
            return 'bg-green-100 text-green-800';
        case 'Inactive':
            return 'bg-gray-100 text-gray-800';
        case 'Graduated':
            return 'bg-blue-100 text-blue-800';
        case 'Suspended':
            return 'bg-red-100 text-red-800';
        case 'On Leave':
            return 'bg-yellow-100 text-yellow-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

function calculateAge(dateOfBirth) {
    const today = new Date();
    const birthDate = new Date(dateOfBirth);
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    
    return age;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
    // Set up event listeners for search and filter inputs
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const programFilter = document.getElementById('programFilter');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            // Add a slight delay to prevent too many requests
            clearTimeout(this.timer);
            this.timer = setTimeout(filterAndDisplayStudents, 500);
        });
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', filterAndDisplayStudents);
    }
    
    if (programFilter) {
        programFilter.addEventListener('change', filterAndDisplayStudents);
    }
    
    // Set today's date as default for enrollment date
    const enrollmentDate = document.getElementById('enrollmentDate');
    if (enrollmentDate && !enrollmentDate.value) {
        const today = new Date().toISOString().split('T')[0];
        enrollmentDate.value = today;
    }
    
    // Set default date of birth (18 years ago)
    const dateOfBirth = document.getElementById('dateOfBirth');
    if (dateOfBirth && !dateOfBirth.value) {
        const defaultDob = new Date();
        defaultDob.setFullYear(defaultDob.getFullYear() - 18);
        dateOfBirth.value = defaultDob.toISOString().split('T')[0];
    }
    
    // Set current filter values from URL
    const urlParams = new URLSearchParams(window.location.search);
    if (searchInput) searchInput.value = urlParams.get('search') || '';
    if (statusFilter) statusFilter.value = urlParams.get('filter_status') || '';
    if (programFilter) programFilter.value = urlParams.get('filter_program') || '';
    
    // Handle edit mode - this should be populated by PHP
    const editId = urlParams.get('edit');
    if (editId && typeof studentsData !== 'undefined' && studentsData.length > 0) {
        const student = studentsData.find(s => s.student_id == editId);
        if (student) {
            populateEditForm(student);
        }
    }
    
    // Handle click outside modal to close
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
    
    // Handle escape key to close modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDeleteModal();
        }
    });
    
    feather.replace();
});

// Function to populate edit form (to be called by PHP)
function populateEditForm(student) {
    document.getElementById('studentId').value = student.student_id;
    document.getElementById('formAction').value = 'edit';
    document.getElementById('firstName').value = student.first_name;
    document.getElementById('lastName').value = student.last_name;
    document.getElementById('email').value = student.email;
    document.getElementById('phone').value = student.phone;
    document.getElementById('dateOfBirth').value = student.date_of_birth;
    document.getElementById('gender').value = student.gender;
    document.getElementById('program').value = student.program;
    document.getElementById('address').value = student.address || '';
    document.getElementById('enrollmentDate').value = student.enrollment_date;
    document.getElementById('status').value = student.status;
    
    // Update UI
    document.getElementById('formTitle').textContent = 'Edit Student';
    document.getElementById('submitButtonText').textContent = 'Update Student';
    document.getElementById('cancelButton').classList.remove('hidden');
    
    // Scroll to form
    document.getElementById('studentForm').scrollIntoView({ behavior: 'smooth' });
}

// Function to set students data (to be called by PHP)
function setStudentsData(students) {
    studentsData = students;
    renderStudentList(students);
}

// Set students data for JavaScript
setStudentsData(<?php echo json_encode($students); ?>);

// Show PHP messages
<?php if (!empty($message)): ?>
showAlert("<?php echo addslashes($message); ?>", "<?php echo $messageType; ?>");
<?php endif; ?>

// Handle edit mode
<?php if (isset($_GET['edit']) && is_numeric($_GET['edit'])): ?>
<?php
$editStudent = null;
foreach ($students as $student) {
    if ($student['student_id'] == $_GET['edit']) {
        $editStudent = $student;
        break;
    }
}
if ($editStudent):
?>
populateEditForm(<?php echo json_encode($editStudent); ?>);
<?php endif; ?>
<?php endif; ?>
</script>
</body>
</html>