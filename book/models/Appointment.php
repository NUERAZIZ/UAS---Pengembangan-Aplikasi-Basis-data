<?php
require_once __DIR__ . '/../config/database.php';

class Appointment {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAllAppointments() {
        $query = "SELECT a.*, b.name as branch_name 
                  FROM appointments a 
                  LEFT JOIN branches b ON a.branch_id = b.id 
                  ORDER BY a.appointment_date, a.appointment_time";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAppointmentsByBranch($branch_id) {
        $query = "SELECT a.*, b.name as branch_name 
                  FROM appointments a 
                  LEFT JOIN branches b ON a.branch_id = b.id 
                  WHERE a.branch_id = :branch_id 
                  ORDER BY a.appointment_date, a.appointment_time";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':branch_id', $branch_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function createAppointment($name, $no_telp, $description, $appointment_date, $start_time, $end_time, $branch_id, $status = 'Pending') {
        $query = "INSERT INTO appointments (name, no_telp, description, appointment_date, start_time, end_time, branch_id, status) 
                  VALUES (:name, :no_telp, :description, :appointment_date, :start_time, :end_time, :branch_id, :status)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':no_telp', $no_telp);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':appointment_date', $appointment_date);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        $stmt->bindParam(':branch_id', $branch_id);
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }
    
    public function updateAppointmentStatus($id, $status) {
        $query = "UPDATE appointments SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function getAppointmentById($id) {
        $query = "SELECT a.*, b.name as branch_name 
                  FROM appointments a 
                  LEFT JOIN branches b ON a.branch_id = b.id 
                  WHERE a.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getAllBranches() {
        $query = "SELECT * FROM branches ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function updateAppointment($id, $name, $no_telp, $description, $appointment_date, $start_time, $end_time, $branch_id, $status = 'Pending') {
        $query = "UPDATE appointments SET name = :name, no_telp = :no_telp, description = :description, 
                  appointment_date = :appointment_date, start_time = :start_time, end_time = :end_time, branch_id = :branch_id, status = :status 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':no_telp', $no_telp);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':appointment_date', $appointment_date);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        $stmt->bindParam(':branch_id', $branch_id);
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }
    
    public function deleteAppointment($id) {
        $query = "DELETE FROM appointments WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function getAppointmentBranchId($id) {
        $query = "SELECT branch_id FROM appointments WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['branch_id'] : null;
    }
    
    public function getAppointmentsForCalendar($branch_id = null) {
        if ($branch_id) {
            $query = "SELECT a.*, b.name as branch_name 
                      FROM appointments a 
                      LEFT JOIN branches b ON a.branch_id = b.id 
                      WHERE a.branch_id = :branch_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':branch_id', $branch_id);
        } else {
            $query = "SELECT a.*, b.name as branch_name 
                      FROM appointments a 
                      LEFT JOIN branches b ON a.branch_id = b.id";
            $stmt = $this->conn->prepare($query);
        }
        
        $stmt->execute();
        $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $events = [];
        foreach ($appointments as $appointment) {
            $color = '#6B7280'; // Default gray
            switch (strtolower($appointment['status'])) {
                case 'pending':
                    $color = '#d97706'; // Orange/Yellow for Pending
                    break;
                case 'done':
                    $color = '#16a34a'; // Green for Done
                    break;
                case 'failed':
                    $color = '#dc2626'; // Red for Failed
                    break;
                default:
                    $color = '#d97706'; // Default to Pending color
                    break;
            }
            
            $events[] = [
                'id' => $appointment['id'],
                'title' => $appointment['name'] . ' - ' . $appointment['branch_name'],
                'start' => $appointment['appointment_date'] . 'T' . $appointment['start_time'],
                'end' => $appointment['appointment_date'] . 'T' . $appointment['end_time'],
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'name' => $appointment['name'],
                    'no_telp' => $appointment['no_telp'],
                    'description' => $appointment['description'],
                    'status' => $appointment['status'],
                    'branch_name' => $appointment['branch_name'],
                    'appointment_date' => $appointment['appointment_date'],
                    'start_time' => $appointment['start_time'],
                    'end_time' => $appointment['end_time'],
                    'branch_id' => $appointment['branch_id']
                ]
            ];
        }
        
        return $events;
    }
}
?>