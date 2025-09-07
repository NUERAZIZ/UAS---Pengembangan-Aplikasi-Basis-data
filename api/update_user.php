<?php
header('Content-Type: application/json');
require_once '../auth.php';
require_once '../models/User.php';

$auth = new Auth();
$auth->requireRole('admin'); // Only admin can update users

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$user_id = $_POST['user_id'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? null;
$role = $_POST['role'] ?? '';
$branch_id = $_POST['branch_id'] ?? null;

// Validate required fields
if (empty($user_id) || empty($username) || empty($role)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Validate role
if (!in_array($role, ['admin', 'branch'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid role']);
    exit;
}

// If role is branch, branch_id is required
if ($role === 'branch' && empty($branch_id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Branch ID is required for branch users']);
    exit;
}

// If role is admin, branch_id should be null
if ($role === 'admin') {
    $branch_id = null;
}

// Prevent admin from updating themselves to non-admin role
if ($user_id == $_SESSION['user_id'] && $role !== 'admin') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Cannot change your own role from admin']);
    exit;
}

try {
    $user = new User();
    
    // Check if user exists
    $existingUser = $user->getUserById($user_id);
    if (!$existingUser) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }
    
    // Update user
    $result = $user->updateUser($user_id, $username, $password, $role, $branch_id);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'User updated successfully']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Username already exists or update failed']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>