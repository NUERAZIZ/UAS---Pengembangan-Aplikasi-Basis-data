<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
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
if(empty($data->name)) {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Branch name is required'
    ));
    exit;
}

// Check if branch name already exists
if($branch->nameExists($data->name)) {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Branch name already exists'
    ));
    exit;
}

try {
    // Set branch properties
    $branch->name = $data->name;
    $branch->address = isset($data->address) ? $data->address : '';
    
    // Create branch
    if($branch->create()) {
        http_response_code(201);
        echo json_encode(array(
            'success' => true,
            'message' => 'Branch created successfully',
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
            'message' => 'Failed to create branch'
        ));
    }
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(array(
        'success' => false,
        'message' => 'Error creating branch: ' . $e->getMessage()
    ));
}
?>