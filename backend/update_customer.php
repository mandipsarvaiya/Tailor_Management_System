<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept");
header("Content-Type: application/json");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Read incoming request data
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Debugging: Log request body
file_put_contents("update_log.txt", print_r($data, true));

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON format"]);
    exit();
}

// Check required fields
if (!isset($data['id'], $data['name'], $data['contact'], $data['address'])) {
    echo json_encode(["success" => false, "message" => "Missing Fields"]);
    exit();
}

// Database Connection
$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database Connection Failed"]);
    exit();
}

// Prepare values
$id = (int) $data['id'];
$name = $data['name'];
$contact = $data['contact'];
$address = $data['address'];

// Update Query
$stmt = $conn->prepare("UPDATE customers SET name=?, contact=?, address=? WHERE id=?");
$stmt->bind_param("sssi", $name, $contact, $address, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Customer updated successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Update failed"]);
}

$stmt->close();
$conn->close();
?>
