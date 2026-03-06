<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "tailor_management");

// Check if the request method is GET
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

// Query to fetch categories
$query = "SELECT * FROM categories";
$result = mysqli_query($conn, $query);
$categories = [];

// Fetch all categories into an array
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}

// Return the categories in JSON format
echo json_encode(["categories" => $categories]);
?>