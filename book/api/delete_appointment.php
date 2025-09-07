<?php
// Suppress any PHP warnings/notices that could break JSON output
error_reporting(E_ERROR);
ini_set('display_errors', 0);

// Start output buffering to catch any unexpected output
ob_start();

header('Content-Type: application/json');
require_once '../auth.php';
require_once '../models/Appointment.php';

// Clear any unexpected output
ob_clean();

try {
    // Check if user is logged in and has permission (admin or branch)
    $auth = new Auth();
    if (!$auth->isLoggedIn()) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Access denied']);
        exit;
    }

    $userRole = $auth->getUserRole();
    if ($userRole !== 'admin' && $userRole !== 'branch') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Access denied']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }

    // Get POST data
    $id = $_POST['id'] ?? '';

    // Validate required fields
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Appointment ID is required']);
        exit;
    }

    $appointment = new Appointment();
    
    // For branch users, check if appointment belongs to their branch
    if ($userRole === 'branch') {
        $userBranchId = $auth->getBranchId();
        $appointmentBranchId = $appointment->getAppointmentBranchId($id);
        
        if (!$appointmentBranchId || $appointmentBranchId != $userBranchId) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'You can only delete appointments from your branch']);
            exit;
        }
    }
    
    // Debug: log the ID being attempted to delete
    error_log("Attempting to delete appointment ID: " . $id);
    
    // Use the Appointment model's delete method
    $deleteResult = $appointment->deleteAppointment($id);
    
    if ($deleteResult) {
        error_log("Successfully deleted appointment ID: " . $id);
        $response = ['success' => true, 'message' => 'Appointment deleted successfully'];
        echo json_encode($response);
        error_log("JSON response sent: " . json_encode($response));
    } else {
        error_log("Failed to delete appointment ID: " . $id);
        $response = ['success' => false, 'message' => 'Appointment not found or could not be deleted'];
        echo json_encode($response);
        error_log("JSON response sent: " . json_encode($response));
    }
} catch (Exception $e) {
    http_response_code(500);
    error_log("Delete appointment error: " . $e->getMessage());
    $response = ['success' => false, 'message' => 'Server error occurred'];
    echo json_encode($response);
    error_log("Error JSON response sent: " . json_encode($response));
} finally {
    // Ensure output is flushed and connection is closed properly
    error_log("Finally block executed - flushing output");
    if (ob_get_level()) {
        ob_end_flush();
    }
    flush();
}
exit;
?>