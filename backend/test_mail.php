<?php
// PHPMailer load karo
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Composer autoload file ko include karo (agar composer use kiya hai)
require 'vendor/autoload.php'; // Agar Composer use kiya hai
// Ya agar manually PHPMailer ko download kiya hai toh include karo
// require 'PHPMailer/PHPMailer.php'; 
// require 'PHPMailer/SMTP.php';
// require 'PHPMailer/Exception.php';

$mail = new PHPMailer(true); // PHPMailer object create karo

try {
    // SMTP Debugging (optional, tum debug karna chahte ho toh enable karo)
    $mail->SMTPDebug = 2; 
    
    // SMTP Server setup
    $mail->isSMTP(); // SMTP ka use karo
    $mail->Host = 'smtp.gmail.com'; // Gmail SMTP server
    $mail->SMTPAuth = true; // SMTP authentication enable karo
    $mail->Username = 'smandip2004@gmail.com'; // Tumhara Gmail address
    $mail->Password = 'errg zgie doyf xpxf'; // Tumhara Gmail password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS encryption
    $mail->Port = 587; // Port number

    // Sender aur receiver address set karo
    $mail->setFrom('smandip2004@gmail.com', 'mandip');
    $mail->addAddress('geeta23277@gmail.com', 'geeta'); // Receiver ka address

    // Email content
    $mail->isHTML(true); // HTML content use kar rahe hain
    $mail->Subject = 'Test Email from PHPMailer';
    $mail->Body    = 'This is a <b>test email</b> sent from PHPMailer using Gmail SMTP!';

    // Email bhejo
    $mail->send();
    echo 'Email has been sent successfully!';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>