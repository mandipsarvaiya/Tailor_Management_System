<?php
session_start(); // ✅ Session Start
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

$response = ["success" => false, "message" => ""];

// ✅ Debugging: Check if session is working
error_log("Session Email: " . ($_SESSION['email'] ?? "Not Set"));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['email'])) {
        $response["message"] = "Session expired. Please request OTP again.";
        echo json_encode($response);
        exit;
    }

    $data = json_decode(file_get_contents("php://input"), true);
    $new_password = $data['new_password'] ?? "";
    $confirm_password = $data['confirm_password'] ?? "";

    if (empty($new_password) || empty($confirm_password)) {
        $response["message"] = "Password fields cannot be empty!";
        echo json_encode($response);
        exit;
    }

    if ($new_password !== $confirm_password) {
        $response["message"] = "Passwords do not match!";
        echo json_encode($response);
        exit;
    }

    $email = $_SESSION['email']; // ✅ Email session se fetch karo
    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

    // ✅ Password update query
    $stmt = $conn->prepare("UPDATE tailors SET password = ? WHERE email = ?");
    $stmt->bind_param("ss", $hashed_password, $email);

    if ($stmt->execute()) {
        // ✅ Session Destroy After Password Reset
        session_unset();
        session_destroy();

        $response["success"] = true;
        $response["message"] = "Password reset successfully!";
    } else {
        $response["message"] = "Something went wrong!";
    }

    echo json_encode($response);
}
?>
