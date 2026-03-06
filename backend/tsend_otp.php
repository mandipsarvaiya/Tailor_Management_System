<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Database connection failed"]));
}

// JSON data lo
$data = json_decode(file_get_contents("php://input"), true);
$user_email = $data['email'] ?? '';

if (!$user_email) {
    echo json_encode(["success" => false, "message" => "Email is required"]);
    exit;
}

// OTP generate karo
$otp = rand(100000, 999999);
$_SESSION['otp'] = $otp;
// Email bhi session me store karein
$_SESSION['otp_expiry'] = time() + 300; 

// OTP ko database me save karo
$stmt = $conn->prepare("INSERT INTO otp_verification (email, otp) VALUES (?, ?)");
$stmt->bind_param("ss", $user_email, $otp);
$stmt->execute();
$stmt->close();

// PHPMailer ka use karke OTP send karo
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'smandip2004@gmail.com';
    $mail->Password = 'errg zgie doyf xpxf';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('smandip2004@gmail.com', 'mandip');
    $mail->addAddress($user_email);

    $mail->isHTML(true);
    $mail->Subject = 'Your OTP for Password Reset';
    $mail->Body = "Your OTP for password reset is: <b>$otp</b>";

    if ($mail->send()) {
        echo json_encode(["success" => true, "message" => "OTP sent successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "OTP not sent"]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Mailer Error: {$mail->ErrorInfo}"]);
}

?>
