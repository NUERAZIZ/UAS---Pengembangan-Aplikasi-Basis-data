<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT, POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods,Authorization,X-Requested-With');

require_once '../config/database.php';
require_once '../models/Branch.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Initialize branch object
$branch = new Branch($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Validate required fields
if(empty($data->id) || empty($data->name)) {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Branch ID and name are required'
    ));
    exit;
}

// Check if branch exists
if(!$branch->getById($data->id)) {
    http_response_code(404);
    echo json_encode(array(
        'success' => false,
        'message' => 'Branch not found'
    ));
    exit;
}

// Check if branch name already exists (excluding current branch)
if($branch->nameExists($data->name, $data->id)) {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Branch name already exists'
    ));
    exit;
}

try {
    // Set branch properties
    $branch->id = $data->id;
    $branch->name = $data->name;
    $branch->address = isset($data->address) ? $data->address : '';
    
    // Update branch
    if($branch->update()) {
        http_response_code(200);
        echo json_encode(array(
            'success' => true,
            'message' => 'Branch updated successfully',
            'data' => array(
                'id' => $branch->id,
                'name' => $branch->name,
                'address' => $branch->address
            )
        ));
    } else {
        http_response_code(500);
        echo json_encode(array(
            'success' => false,
            'message' => 'Failed to update branch'
        ));
    }
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(array(
        'success' => false,
        'message' => 'Error updating branch: ' . $e->getMessage()
    ));
}
?>