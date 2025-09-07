<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE, POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods,Authorization,X-Requested-With');

require_once '../config/database.php';
require_once '../models/Branch.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Initialize branch object
$branch = new Branch($db);

// Get posted data
$branch_id = $_POST['id'] ?? null;

// If not found in POST, try JSON
if (!$branch_id) {
    $data = json_decode(file_get_contents("php://input"));
    $branch_id = $data->id ?? null;
}

// Validate required fields
if(empty($branch_id)) {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Branch ID is required'
    ));
    exit;
}

// Check if branch exists
if(!$branch->getById($branch_id)) {
    http_response_code(404);
    echo json_encode(array(
        'success' => false,
        'message' => 'Branch not found'
    ));
    exit;
}

try {
    // Set branch ID
    $branch->id = $branch_id;
    
    // Delete branch
    if($branch->delete()) {
        http_response_code(200);
        echo json_encode(array(
            'success' => true,
            'message' => 'Branch deleted successfully'
        ));
    } else {
        http_response_code(400);
        echo json_encode(array(
            'success' => false,
            'message' => 'Cannot delete branch. It has associated users or appointments.'
        ));
    }
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(array(
        'success' => false,
        'message' => 'Error deleting branch: ' . $e->getMessage()
    ));
}
?>