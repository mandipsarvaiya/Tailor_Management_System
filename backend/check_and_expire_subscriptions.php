<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB connection
$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

require 'vendor/autoload.php'; // PHPMailer autoload
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$today = date('Y-m-d');
$response = ["success" => true, "expired" => [], "notified" => []];

// Get all tailors with trial or active status
$sql = "SELECT * FROM tailors WHERE subscription_status IN ('trial', 'active')";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $email = $row['email'];
    $name = $row['name'];
    $status = $row['subscription_status'];
    $trialStart = $row['trial_start_date'];
    $subEnd = $row['subscription_end_date'];

    // Trial expiry check (30 days from trial start)
    if ($status === 'trial' && $trialStart) {
        $trialEnd = date('Y-m-d', strtotime($trialStart . ' +30 days'));

        if ($today > $trialEnd) {
            $conn->query("UPDATE tailors SET subscription_status = 'expired' WHERE id = $id");
            $response['expired'][] = ["id" => $id, "email" => $email, "type" => "trial"];
        } elseif ($today == date('Y-m-d', strtotime("$trialEnd -1 day"))) {
            sendReminderMail($email, $name, 'trial', $trialEnd);
            $response['notified'][] = ["id" => $id, "email" => $email, "type" => "trial"];
        }
    }

    // Paid subscription expiry check
    if ($status === 'active' && $subEnd) {
        if ($today > $subEnd) {
            $conn->query("UPDATE tailors SET subscription_status = 'expired' WHERE id = $id");
            $response['expired'][] = ["id" => $id, "email" => $email, "type" => "paid"];
        } elseif ($today == date('Y-m-d', strtotime("$subEnd -1 day"))) {
            sendReminderMail($email, $name, 'paid', $subEnd);
            $response['notified'][] = ["id" => $id, "email" => $email, "type" => "paid"];
        }
    }
}

// Mail function
function sendReminderMail($email, $name, $type, $endDate) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'smandip2004@gmail.com';
        $mail->Password = 'errg zgie doyf xpxf';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('smandip2004@gmail.com', 'Tailor Management');
        $mail->addAddress($email, $name);
        $mail->isHTML(true);
        $mail->Subject = 'Subscription Expiry Reminder';

        if ($type === 'trial') {
            $mail->Body = "
                Hi <b>$name</b>,<br><br>
                Your <b>free trial</b> will expire on <b>$endDate</b>.<br>
                Please consider upgrading your subscription to continue using our services.<br><br>
                <a href='https://yourdomain.com/subscription'>Upgrade Now</a><br><br>
                Thanks,<br>Tailor Team
            ";
        } else {
            $mail->Body = "
                Hi <b>$name</b>,<br><br>
                Your <b>subscription</b> will expire on <b>$endDate</b>.<br>
                Please renew your subscription to avoid service interruption.<br><br>
                <a href='https://yourdomain.com/subscription'>Renew Now</a><br><br>
                Thanks,<br>Tailor Team
            ";
        }

        $mail->send();
    } catch (Exception $e) {
        // Optional: log error if needed
    }
}

echo json_encode($response);
?>
