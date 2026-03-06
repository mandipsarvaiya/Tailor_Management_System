<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");


$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($_SERVER["REQUEST_METHOD"] == "POST")

if ($conn->connect_error) {
    die(json_encode(["message" => "Database connection failed."]));
}

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'];

if (empty($email)) {
    echo json_encode(["message" => "Email is required."]);
    exit();
}

// Check if email exists
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
if ($result->num_rows == 0) {
    echo json_encode(["message" => "Email not found."]);
    exit();
}

// Generate OTP
$otp = rand(100000, 999999);
$conn->query("UPDATE users SET otp='$otp' WHERE email='$email'");

// Send OTP via Email
$to = $email;
$subject = "Password Reset OTP";
$message = "Your OTP for password reset is: $otp";
$headers = "From: smandip2004@gmail.com";

if (mail($to, $subject, $message, $headers)) {
    echo json_encode(["message" => "OTP sent successfully."]);
} else {
    echo json_encode(["message" => "Failed to send OTP."]);
}
?>
