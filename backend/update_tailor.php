<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Database connection failed: " . $conn->connect_error]));
}

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;
$name = $data['name'] ?? null;
$store_name = $data['store_name'] ?? null;
$gender = $data['gender'] ?? null;
$city = $data['city'] ?? null;
$address = $data['address'] ?? null;
$phone_number = $data['phone_number'] ?? null;

if (!$id || !$name || !$store_name) {
    die(json_encode(["success" => false, "message" => "Name, store name, and ID are required."]));
}

$query = "UPDATE tailors SET name=?, store_name=?, gender=?, city=?, address=?, phone_number=? WHERE id=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssssssi", $name, $store_name, $gender, $city, $address, $phone_number, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Tailor updated successfully."]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to update tailor: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
