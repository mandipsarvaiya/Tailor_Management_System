<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$response = ["success" => false, "message" => ""];

if (!isset($_SESSION['tailor_email'])) {
    $response["message"] = "Session expired! Please login again.";
    echo json_encode($response);
    exit;
}

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    $response["message"] = "Database connection failed!";
    echo json_encode($response);
    exit;
}

$email = $_SESSION['tailor_email'];
$stmt = $conn->prepare("SELECT id, name, email, store_name FROM tailors WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$tailor = $result->fetch_assoc();

if ($tailor) {
    $response["success"] = true;
    $response["tailor"] = $tailor;
} else {
    $response["message"] = "Tailor not found!";
}

echo json_encode($response);
?>
