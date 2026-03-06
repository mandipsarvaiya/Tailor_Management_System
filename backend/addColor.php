<?php
 header("Access-Control-Allow-Origin: *");
 header("Access-Control-Allow-Methods: POST, OPTIONS");
 header("Access-Control-Allow-Headers: Content-Type, Authorization");
 header("Content-Type: application/json");
 
 $conn = new mysqli("localhost", "root", "", "tailor_management");
 
 if ($_SERVER["REQUEST_METHOD"] !== "POST") {
     echo json_encode(["status" => "error", "message" => "Invalid request method"]);
     exit;
 }
// Get the posted data
$data = json_decode(file_get_contents("php://input"), true);
$colorName = $data['name'];

// Insert into colors table
$query = "INSERT INTO colors (color_name) VALUES (?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $colorName);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Color added successfully!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error adding color"]);
}
$stmt->close();
$conn->close();
?>