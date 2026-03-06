<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ✅ Database Connection
$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed", "error" => $conn->connect_error]));
}

// ✅ Read JSON input
$jsonData = file_get_contents("php://input");
$data = json_decode($jsonData, true);

if (!$data) {
    echo json_encode(["status" => "error", "message" => "Invalid JSON data"]);
    exit();
}

// ✅ Extracting required fields
$order_id = $data['order_id'] ?? null;
$payment_id = $data['payment_id'] ?? null;
$amount = (int) ($data['totalAmount'] ?? 0);
$customer_email = $data['address']['email'] ?? null;
$products = $data['products'] ?? [];

if (!$order_id || !$payment_id || !$customer_email) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit();
}

// ✅ Invoice ID

$invoice_id = uniqid("INV");
$invoice_url = "http://localhost/backend/invoice.php?id=" . $invoice_id;





// ✅ Prepare SQL statement
$sql = "INSERT INTO invoices (order_id, payment_id, customer_email, amount, product_id, tailor_id, store_name, quantity, invoice_id, invoice_url) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die(json_encode(["status" => "error", "message" => "SQL Prepare Failed", "error" => $conn->error]));
}

// ✅ Insert each product into the invoice table
foreach ($products as $product) {
    $product_id = (int) ($product['product_id'] ?? 0);
    
    // ✅ Ensure tailor_id is NULL if not available
    $tailor_id = isset($product['tailor_id']) && $product['tailor_id'] !== null ? (int) $product['tailor_id'] : 1;


    $store_name = $product['store_name'] ?? "";
    $quantity = (int) ($product['quantity'] ?? 1);

    if (!$product_id || empty($store_name)) {
        continue; // Skip invalid product entries
    }

    $stmt->bind_param("sssiiissss", $order_id, $payment_id, $customer_email, $amount, $product_id, $tailor_id, $store_name, $quantity, $invoice_id, $invoice_url);
    
    if (!$stmt->execute()) {
        echo json_encode([
            "status" => "error",
            "message" => "Database insert failed",
            "error" => $stmt->error  // 🔴 Yeh error print karega
        ]);
        exit();
    }
}

// ✅ Send invoice email
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'smandip2004@gmail.com';

    // ⚠️ Use App Password Instead of Real Password
    $mail->Password = 'errg zgie doyf xpxf';  // Use a secure method, not hardcoded

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('smandip2004@gmail.com', 'Tailor Management');
    $mail->addAddress($customer_email);

    // ✅ Build email body
    $productDetails = "";
    foreach ($products as $product) {
        $productDetails .= "
            <p><strong>Product:</strong> {$product['store_name']}</p>
            <p><strong>Quantity:</strong> {$product['quantity']}</p>
            <hr>";
    }

    $mail->isHTML(true);
    $mail->Subject = "Your Invoice - $invoice_id";
    $mail->Body = "
        <h3>Invoice Details</h3>
        <p><strong>Order ID:</strong> $order_id</p>
        <p><strong>Payment ID:</strong> $payment_id</p>
        <p><strong>Total Amount:</strong> ₹$amount</p>
        $productDetails
        <p><strong>Invoice ID:</strong> $invoice_id</p>
        <p><strong>Download Invoice:</strong> <a href='$invoice_url' target='_blank'>Click here</a></p>
    ";

    if ($mail->send()) {
        echo json_encode(["status" => "success", "message" => "Invoice stored and email sent successfully", "invoice_id" => $invoice_id]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invoice stored but email failed to send"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Mailer Error: {$mail->ErrorInfo}"]);
}

$stmt->close();
$conn->close();
?>
