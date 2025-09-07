<?php
header('Content-Type: application/json');
require_once '../auth.php';
require_once '../config/database.php';

$auth = new Auth();
$auth->requireRole('admin'); // Only admin can view all users

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    $query = "SELECT u.id, u.username, u.role, u.created_at, b.name as branch_name 
              FROM users u 
              LEFT JOIN branches b ON u.branch_id = b.id 
              ORDER BY u.created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'users' => $users]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>