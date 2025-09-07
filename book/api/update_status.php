<?php
header('Content-Type: application/json');
require_once '../auth.php';
require_once '../models/Appointment.php';

$auth = new Auth();
$auth->requireRole('admin'); // Only admin can update status

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['id']) || !isset($input['status'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$id = $input['id'];
$status = $input['status'];

// Validate status
if (!in_array($status, ['Pending', 'Done', 'Failed'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

try {
    $appointment = new Appointment();
    $result = $appointment->updateAppointmentStatus($id, $status);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update status']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>