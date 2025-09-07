<?php
header('Content-Type: application/json');
require_once '../auth.php';
require_once '../models/User.php';

$auth = new Auth();
$auth->requireRole('admin'); // Only admin can get user details

$user_id = $_GET['user_id'] ?? '';

if (empty($user_id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'User ID is required']);
    exit;
}

try {
    $user = new User();
    $userData = $user->getUserById($user_id);
    
    if ($userData) {
        echo json_encode(['success' => true, 'user' => $userData]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>