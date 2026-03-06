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

$response = ["success" => false, "message" => ""];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['email']) || !isset($data['otp'])) {
        $response["message"] = "Invalid request!";
        echo json_encode($response);
        exit;
    }

    $email = $data['email'];
    $otp = $data['otp'];

    // ✅ Check OTP from Database
    $stmt = $conn->prepare("SELECT otp, otp_expiry FROM otp_verification WHERE email = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        $response["message"] = "No OTP found for this email!";
        echo json_encode($response);
        exit;
    }

    // ✅ OTP Expiry Check
    $current_time = date("Y-m-d H:i:s");
    if ($row['otp_expiry'] < $current_time) {
        $response["message"] = "OTP has expired!";
        echo json_encode($response);
        exit;
    }

    // ✅ OTP Verification
    if ($row['otp'] == $otp) {
        $_SESSION['email'] = $email; // ✅ Store email in session
        error_log("Session set: " . $_SESSION['email']);

        $response["success"] = true;
        $response["message"] = "OTP verified successfully!";
    } else {
        $response["message"] = "Invalid OTP!";
    }

    echo json_encode($response);
}
?>
