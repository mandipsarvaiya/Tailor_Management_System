<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $query = "SELECT * FROM colors";
    $result = mysqli_query($conn, $query);
    $colors = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $colors[] = $row;
    }

    echo json_encode(["colors" => $colors]);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>