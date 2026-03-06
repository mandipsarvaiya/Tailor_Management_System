<?php
session_start();

$conn = new mysqli("localhost", "root", "", "tailor_management");

include("smtp/PHPMailerAutoload.php"); // Ensure PHPMailer is configured

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'];

$response = ["success" => false, "message" => ""];

if (!empty($email)) {
    $query = "SELECT * FROM tailors WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $otp = rand(100000, 999999);
        $otp_expiry = time() + (10 * 60); // OTP valid for 10 minutes

        $updateQuery = "UPDATE tailors SET otp = '$otp', otp_expiry = '$otp_expiry' WHERE email = '$email'";
        mysqli_query($conn, $updateQuery);

        // Send OTP via email
        $subject = "Tailor Password Reset OTP";
        $body = "Your OTP is: $otp. It is valid for 10 minutes.";
        smtp_mailer($email, $subject, $body);

        $response["success"] = true;
        $response["message"] = "OTP sent to your email.";
    } else {
        $response["message"] = "Tailor not found.";
    }
} else {
    $response["message"] = "Please enter an email.";
}

echo json_encode($response);
mysqli_close($conn);
?>
