<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed."]);
    exit;
}

// Fetching all required fields
// get_tailors.php
$query = "SELECT id, name, email, store_name, gender, city, address, phone_number FROM tailors";

$result = $conn->query($query);

$tailors = [];
while ($row = $result->fetch_assoc()) {
    $tailors[] = $row;
}

// Debugging: Show the full response in browser/postman
echo json_encode(["success" => true, "tailors" => $tailors], JSON_PRETTY_PRINT);
$conn->close();
?>
