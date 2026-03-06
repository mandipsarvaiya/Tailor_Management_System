<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Database connection failed"]));
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['measurement_id'])) {  // ✅ Corrected key
    echo json_encode(["success" => false, "message" => "Measurement ID required"]);
    exit;
}

$measurement_id = $data['measurement_id'];

$stmt = $conn->prepare("DELETE FROM measurements WHERE id = ?");
$stmt->bind_param("i", $measurement_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Measurement deleted successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to delete measurement"]);
}

$stmt->close();
$conn->close();
?>
