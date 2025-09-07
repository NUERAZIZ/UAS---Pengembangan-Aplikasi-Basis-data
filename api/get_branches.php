<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods,Authorization,X-Requested-With');

require_once '../config/database.php';
require_once '../models/Branch.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Initialize branch object
$branch = new Branch($db);

try {
    // Get all branches
    $stmt = $branch->getAll();
    $branches = array();
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $branch_item = array(
            'id' => $row['id'],
            'name' => $row['name'],
            'address' => $row['address'],
            'created_at' => $row['created_at']
        );
        array_push($branches, $branch_item);
    }
    
    http_response_code(200);
    echo json_encode(array(
        'success' => true,
        'data' => $branches
    ));
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(array(
        'success' => false,
        'message' => 'Error retrieving branches: ' . $e->getMessage()
    ));
}
?>