<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Database connection failed!"]));
}

if (!isset($_SESSION['email'])) {
    echo json_encode(["success" => false, "message" => "Session expired. Please request OTP again."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$new_password = $data['new_password'] ?? "";
$confirm_password = $data['confirm_password'] ?? "";

if (empty($new_password) || empty($confirm_password)) {
    echo json_encode(["success" => false, "message" => "Password fields cannot be empty!"]);
    exit;
}

if ($new_password !== $confirm_password) {
    echo json_encode(["success" => false, "message" => "Passwords do not match!"]);
    exit;
}

$email = $_SESSION['email'];
$hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("UPDATE admin SET password = ? WHERE email = ?");
$stmt->bind_param("ss", $hashed_password, $email);

if ($stmt->execute()) {
    session_unset();
    session_destroy();
    echo json_encode(["success" => true, "message" => "Password reset successfully!"]);
} else {
    echo json_encode(["success" => false, "message" => "Something went wrong!"]);
}

$conn->close();
?>
