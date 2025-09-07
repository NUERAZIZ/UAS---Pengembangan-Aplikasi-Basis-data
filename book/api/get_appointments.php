<?php
header('Content-Type: application/json');
require_once '../auth.php';
require_once '../models/Appointment.php';

$auth = new Auth();
$auth->requireLogin();

$appointment = new Appointment();
$appointment_id = isset($_GET['id']) ? $_GET['id'] : null;
$branch_id = isset($_GET['branch_id']) ? $_GET['branch_id'] : null;

// If user is branch role, only show their branch appointments
if ($auth->getUserRole() === 'branch') {
    $branch_id = $auth->getBranchId();
}

try {
    if ($appointment_id) {
        // Get specific appointment by ID
        $appointmentData = $appointment->getAppointmentById($appointment_id);
        if ($appointmentData) {
            // Format the appointment data similar to calendar events
            $events = [[
                'id' => $appointmentData['id'],
                'title' => $appointmentData['name'] . ' - ' . $appointmentData['branch_name'],
                'extendedProps' => [
                    'name' => $appointmentData['name'],
                    'no_telp' => $appointmentData['no_telp'],
                    'description' => $appointmentData['description'],
                    'status' => $appointmentData['status'],
                    'branch_name' => $appointmentData['branch_name'],
                    'appointment_date' => $appointmentData['appointment_date'],
                    'start_time' => $appointmentData['start_time'],
                    'end_time' => $appointmentData['end_time'],
                    'branch_id' => $appointmentData['branch_id']
                ]
            ]];
        } else {
            $events = [];
        }
    } else {
        // Get all appointments for calendar
        $events = $appointment->getAppointmentsForCalendar($branch_id);
    }
    echo json_encode($events);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch appointments']);
}
?>