<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "tailor_management");

// Allow GET request method
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$query = "SELECT * FROM sizes";
$result = mysqli_query($conn, $query);
$sizes = [];

while ($row = mysqli_fetch_assoc($result)) {
    $sizes[] = $row;
}

echo json_encode(["sizes" => $sizes]);
?>