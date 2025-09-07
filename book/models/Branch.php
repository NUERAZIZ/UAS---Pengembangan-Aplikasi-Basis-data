<?php
require_once __DIR__ . '/../config/database.php';

class Branch {
    private $conn;
    private $table = 'branches';
    
    public $id;
    public $name;
    public $address;
    public $created_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Get all branches
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    // Get single branch
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->id = $row['id'];
            $this->name = $row['name'];
            $this->address = $row['address'];
            $this->created_at = $row['created_at'];
            return true;
        }
        return false;
    }
    
    // Create branch
    public function create() {
        $query = "INSERT INTO " . $this->table . " (name, address) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->address = htmlspecialchars(strip_tags($this->address));
        
        // Bind data
        $stmt->bindParam(1, $this->name);
        $stmt->bindParam(2, $this->address);
        
        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }
    
    // Update branch
    public function update() {
        $query = "UPDATE " . $this->table . " SET name = ?, address = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->address = htmlspecialchars(strip_tags($this->address));
        
        // Bind data
        $stmt->bindParam(1, $this->name);
        $stmt->bindParam(2, $this->address);
        $stmt->bindParam(3, $this->id);
        
        return $stmt->execute();
    }
    
    // Delete branch
    public function delete() {
        // First check if branch has associated users or appointments
        $checkQuery = "SELECT COUNT(*) as count FROM users WHERE branch_id = ?";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(1, $this->id);
        $checkStmt->execute();
        $userCount = $checkStmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        $checkQuery2 = "SELECT COUNT(*) as count FROM appointments WHERE branch_id = ?";
        $checkStmt2 = $this->conn->prepare($checkQuery2);
        $checkStmt2->bindParam(1, $this->id);
        $checkStmt2->execute();
        $appointmentCount = $checkStmt2->fetch(PDO::FETCH_ASSOC)['count'];
        
        if($userCount > 0 || $appointmentCount > 0) {
            return false; // Cannot delete branch with associated data
        }
        
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        
        return $stmt->execute();
    }
    
    // Check if branch name exists (for validation)
    public function nameExists($name, $excludeId = null) {
        $query = "SELECT id FROM " . $this->table . " WHERE name = ?";
        if($excludeId) {
            $query .= " AND id != ?";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $name);
        if($excludeId) {
            $stmt->bindParam(2, $excludeId);
        }
        
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
}
?>