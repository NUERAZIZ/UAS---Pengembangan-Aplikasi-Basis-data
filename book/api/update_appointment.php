<?php
header('Content-Type: application/json');
require_once '../auth.php';
require_once '../models/Appointment.php';

$auth = new Auth();
$auth->requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$id = $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$no_telp = $_POST['no_telp'] ?? '';
$description = $_POST['description'] ?? '';
$appointment_date = $_POST['appointment_date'] ?? '';
$start_time = $_POST['start_time'] ?? '';
$end_time = $_POST['end_time'] ?? '';
$branch_id = $_POST['branch_id'] ?? '';
$status = $_POST['status'] ?? 'pending';

// Validate required fields
if (empty($id) || empty($name) || empty($no_telp) || empty($appointment_date) || empty($start_time) || empty($end_time) || empty($branch_id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// If user is branch role, ensure they can only edit appointments for their branch
if ($auth->getUserRole() === 'branch') {
    if ($branch_id != $auth->getBranchId()) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Access denied']);
        exit;
    }
}

// Validate date format
if (!DateTime::createFromFormat('Y-m-d', $appointment_date)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid date format']);
    exit;
}

// Validate time format
if (!DateTime::createFromFormat('H:i', $start_time)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid start time format']);
    exit;
}

if (!DateTime::createFromFormat('H:i', $end_time)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid end time format']);
    exit;
}

// Validate that end time is after start time
if (strtotime($end_time) <= strtotime($start_time)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'End time must be after start time']);
    exit;
}

try {
    $appointment = new Appointment();
    
    // Check if appointment exists and user has permission to edit it
    $existingAppointment = $appointment->getAppointmentById($id);
    if (!$existingAppointment) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Appointment not found']);
        exit;
    }
    
    // If user is branch role, check if appointment belongs to their branch
    if ($auth->getUserRole() === 'branch' && $existingAppointment['branch_id'] != $auth->getBranchId()) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Access denied']);
        exit;
    }
    
    $result = $appointment->updateAppointment($id, $name, $no_telp, $description, $appointment_date, $start_time, $end_time, $branch_id, $status);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Appointment updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update appointment']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>