<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

// Retrieve JSON data sent via POST
$data = json_decode(file_get_contents("php://input"), true);

// Ensure that the ID is set
if (!isset($data['id']) || empty($data['id'])) {
    echo json_encode(["success" => false, "message" => "Measurement ID required"]);
    exit;
}

$id = intval($data['id']);
$date = $data['date'];  
$type = $data['type'];  

$front_neck = floatval($data['front_neck']);
$back_neck = floatval($data['back_neck']);
$top_length = floatval($data['top_length']);
$top_waist = floatval($data['top_waist']);
$shoulder = floatval($data['shoulder']);
$sleeves_length = floatval($data['sleeves_length']);
$sleeves_bottom = floatval($data['sleeves_bottom']);
$arm_hall = floatval($data['arm_hall']);
$bicep = floatval($data['bicep']);
$upper_chest = floatval($data['upper_chest']);
$chest = floatval($data['chest']);
$upper_waist = floatval($data['upper_waist']);
$lower_length = floatval($data['lower_length']);
$lower_waist = floatval($data['lower_waist']);
$dart_point = floatval($data['dart_point']);
$hip = floatval($data['hip']);
$description = isset($data['description']) ? $data['description'] : null;

// Debug: Check the data being received
error_log("Received data: " . json_encode($data));

// SQL query to update choli measurements
$sql = "UPDATE choli_measurements 
        SET front_neck=?, back_neck=?, top_length=?, top_waist=?, shoulder=?, 
            sleeves_length=?, sleeves_bottom=?, arm_hall=?, bicep=?, upper_chest=?, 
            chest=?, upper_waist=?, lower_length=?, lower_waist=?, dart_point=?, 
            hip=?, description=?, date=?, type=? 
        WHERE id=?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    // SQL prepare statement failed
    echo json_encode(["success" => false, "message" => "SQL Prepare Failed: " . $conn->error]);
    error_log("SQL Prepare failed: " . $conn->error);
    exit;
}

// Binding parameters
$stmt->bind_param(
    "ddddddddddddddddsssi",  // 19 parameters, ensuring proper data types
    $front_neck, $back_neck, $top_length, $top_waist, $shoulder, 
    $sleeves_length, $sleeves_bottom, $arm_hall, $bicep, $upper_chest, 
    $chest, $upper_waist, $lower_length, $lower_waist, $dart_point, 
    $hip, $description, $date, $type, $id
);

// Execute the statement
if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    // For debugging purposes, log the error message
    error_log("Update failed: " . $stmt->error);  // Log the error
    echo json_encode(["success" => false, "message" => "Update failed: " . $stmt->error]);
}

// Close the statement and the connection
$stmt->close();
$conn->close();
exit();
?>
