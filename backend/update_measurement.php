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

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id'])) {
    echo json_encode(["success" => false, "message" => "Measurement ID required"]);
    exit;
}

$id = $data['id'];  
$date = $data['date'];  
$type = $data['type'];  
$full_length = $data['full_length'];
$shoulder = $data['shoulder'];
$sleeve = $data['sleeve'];
$sleeve_bottom = $data['sleeve_bottom'];
$arm_hall = $data['arm_hall'];
$bicep = $data['bicep'];
$upper_chest = $data['upper_chest'];
$chest = $data['chest'];
$upper_waist = $data['upper_waist'];
$waist = $data['waist'];
$pant_waist = $data['pant_waist'];
$hip = $data['hip'];
$pant_length = $data['pant_length'];
$thighs = $data['thighs'];
$knee = $data['knee'];
$bottom = $data['bottom'];
$description = $data['description'];

$sql = "UPDATE measurements SET 
    full_length=?, shoulder=?, sleeve=?, sleeve_bottom=?, arm_hall=?, 
    bicep=?, upper_chest=?, chest=?, upper_waist=?, waist=?, 
    pant_waist=?, hip=?, pant_length=?, thighs=?, knee=?, 
    bottom=?, description=?, date=?, type=? 
    WHERE id=?";  // ✅ Corrected WHERE condition

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "SQL Prepare Failed: " . $conn->error]);
    exit;
}

$stmt->bind_param(
    "ddddddddddddddddsssi",  
    $full_length, $shoulder, $sleeve, $sleeve_bottom, $arm_hall, 
    $bicep, $upper_chest, $chest, $upper_waist, $waist, 
    $pant_waist, $hip, $pant_length, $thighs, $knee, 
    $bottom, $description, $date, $type, $id  // ✅ Corrected WHERE parameter
);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Measurements updated successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Update Failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
