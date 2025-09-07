<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function getAllUsers() {
        $query = "SELECT u.*, b.name as branch_name 
                  FROM users u 
                  LEFT JOIN branches b ON u.branch_id = b.id 
                  ORDER BY u.username";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function createUser($username, $password, $role, $branch_id = null) {
        // Check if username already exists
        $checkQuery = "SELECT id FROM users WHERE username = :username";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(':username', $username);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            return false; // Username already exists
        }
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (username, password, role, branch_id) VALUES (:username, :password, :role, :branch_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':branch_id', $branch_id);
        
        return $stmt->execute();
    }
    
    public function deleteUser($user_id) {
        $query = "DELETE FROM users WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        return $stmt->execute();
    }
    
    public function getUserById($user_id) {
        $query = "SELECT u.*, b.name as branch_name 
                  FROM users u 
                  LEFT JOIN branches b ON u.branch_id = b.id 
                  WHERE u.id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateUser($user_id, $username, $password = null, $role = null, $branch_id = null) {
        // Check if username already exists for other users
        $checkQuery = "SELECT id FROM users WHERE username = :username AND id != :user_id";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(':username', $username);
        $checkStmt->bindParam(':user_id', $user_id);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            return false; // Username already exists for another user
        }

        // Build update query based on provided fields
        $updateFields = [];
        $params = [];
        
        $updateFields[] = "username = :username";
        $params[':username'] = $username;
        
        if ($password !== null && !empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $updateFields[] = "password = :password";
            $params[':password'] = $hashedPassword;
        }
        
        if ($role !== null) {
            $updateFields[] = "role = :role";
            $params[':role'] = $role;
        }
        
        if ($branch_id !== null) {
            $updateFields[] = "branch_id = :branch_id";
            $params[':branch_id'] = $branch_id;
        } else {
            $updateFields[] = "branch_id = NULL";
        }

        $query = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = :user_id";
        $params[':user_id'] = $user_id;
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($params);
    }
}
?>