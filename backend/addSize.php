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

$data = json_decode(file_get_contents("php://input"), true);
$sizeName = $data['name'];

// Insert into sizes table
$query = "INSERT INTO sizes (size_name) VALUES (?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $sizeName);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Size added successfully!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Error adding size"]);
}
$stmt->close();
$conn->close();
?>