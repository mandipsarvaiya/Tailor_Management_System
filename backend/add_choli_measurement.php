<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        echo json_encode(["success" => false, "message" => "Invalid JSON data received"]);
        exit();
    }

    $customer_id = intval($data['customer_id']);
    $date = $data['date'];  // Keep as VARCHAR (DD-MM-YYYY format)
    $type = $data['type'];  // Text field

    $front_neck = isset($data['front_neck']) && $data['front_neck'] !== '' ? floatval($data['front_neck']) : null;
    $back_neck = isset($data['back_neck']) && $data['back_neck'] !== '' ? floatval($data['back_neck']) : null;
    $top_length = isset($data['top_length']) && $data['top_length'] !== '' ? floatval($data['top_length']) : null;
    $top_waist = isset($data['top_waist']) && $data['top_waist'] !== '' ? floatval($data['top_waist']) : null;
    $shoulder = isset($data['shoulder']) && $data['shoulder'] !== '' ? floatval($data['shoulder']) : null;
    $sleeves_length = isset($data['sleeves_length']) && $data['sleeves_length'] !== '' ? floatval($data['sleeves_length']) : null;
    $sleeves_bottom = isset($data['sleeves_bottom']) && $data['sleeves_bottom'] !== '' ? floatval($data['sleeves_bottom']) : null;
    $arm_hall = isset($data['arm_hall']) && $data['arm_hall'] !== '' ? floatval($data['arm_hall']) : null;
    $bicep = isset($data['bicep']) && $data['bicep'] !== '' ? floatval($data['bicep']) : null;
    $upper_chest = isset($data['upper_chest']) && $data['upper_chest'] !== '' ? floatval($data['upper_chest']) : null;
    $chest = isset($data['chest']) && $data['chest'] !== '' ? floatval($data['chest']) : null;
    $upper_waist = isset($data['upper_waist']) && $data['upper_waist'] !== '' ? floatval($data['upper_waist']) : null;
    $dart_point = isset($data['dart_point']) && $data['dart_point'] !== '' ? floatval($data['dart_point']) : null;
    $lower_waist = isset($data['lower_waist']) && $data['lower_waist'] !== '' ? floatval($data['lower_waist']) : null;
    $lower_length = isset($data['lower_length']) && $data['lower_length'] !== '' ? floatval($data['lower_length']) : null;
    $hip = isset($data['hip']) && $data['hip'] !== '' ? floatval($data['hip']) : null;
    $description = isset($data['description']) ? $data['description'] : null;

    if ($customer_id <= 0) {
        echo json_encode(["success" => false, "message" => "Invalid customer ID"]);
        exit();
    }

    $sql = "INSERT INTO choli_measurements (customer_id, date, type, front_neck, back_neck, top_length, top_waist, shoulder, sleeves_length, sleeves_bottom, arm_hall, bicep, upper_chest, chest, upper_waist, lower_length, lower_waist, dart_point, hip, description) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die(json_encode(["success" => false, "message" => "Prepare failed: " . $conn->error]));
    }

    $stmt->bind_param(
        "issdddddddddddddddds",
        $customer_id, $date, $type, $front_neck, $back_neck, $top_length, $top_waist, $shoulder, $sleeves_length, $sleeves_bottom,
        $arm_hall, $bicep, $upper_chest, $chest, $upper_waist, $lower_length, $lower_waist, $dart_point, $hip, $description
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Measurements added successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Execution failed: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
?>