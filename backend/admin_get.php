<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin:*"); // ✅ Specific Origin
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true"); // ✅ Allow Credentials
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0); // ✅ Preflight request ke liye exit kar do
}

$conn = new mysqli("localhost", "root", "", "tailor_management");

$response = ["success" => false, "message" => ""];

if (!isset($_SESSION['email'])) {
    $response["message"] = "Session expired. Please log in again.";
    echo json_encode($response);
    exit;
}

$email = $_SESSION['email'];

$stmt = $conn->prepare("SELECT name, email FROM admin WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    $response["success"] = true;
    $response["admin"] = $admin;
} else {
    $response["message"] = "admin not found.";
}

echo json_encode($response);
?>
