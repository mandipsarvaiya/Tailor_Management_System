<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON format"]);
    exit();
}

// Validate required fields
if (empty($data['name']) || empty($data['contact']) || empty($data['address']) || empty($data['tailor_id'])) {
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
$name = trim($data['name']);
$contact = trim($data['contact']);
$address = trim($data['address']);
$tailor_id = (int) $data['tailor_id'];

// Insert Data
$stmt = $conn->prepare("INSERT INTO customers (name, contact, address, tailor_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $name, $contact, $address, $tailor_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Customer added successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to add customer"]);
}

$stmt->close();
$conn->close();
?>
