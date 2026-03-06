<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

require 'vendor/autoload.php';  // Razorpay SDK

use Razorpay\Api\Api;

// Connect to DB
$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}

// Get data from POST request
$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    echo json_encode(["status" => "error", "message" => "Invalid JSON data received"]);
    exit;
}

$tailorId = isset($data['tailor_id']) ? $data['tailor_id'] : '';
$amount = isset($data['amount']) ? $data['amount'] : 1;

if (!$tailorId || $amount === '') {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// Razorpay keys
$keyId = "rzp_test_YbmdK39EeEqIxk";
$keySecret = "5VCEeiFcnvxcddptCfTPlIDv";
$api = new Api($keyId, $keySecret);

// Create Razorpay order
$orderData = [
    'receipt' => 'order_rcptid_' . uniqid(),
    'amount' => $amount * 100, // Amount in paise
    'currency' => 'INR',
    'payment_capture' => 1
];

try {
    // Create the Razorpay order
    $order = $api->order->create($orderData);
    $orderId = $order['id'];

    // Save Razorpay order ID to the database
    $stmt = $conn->prepare("UPDATE tailors SET razorpay_order_id = ? WHERE id = ?");
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "SQL prepare failed: " . $conn->error]);
        exit;
    }

    $stmt->bind_param("si", $orderId, $tailorId);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "order_id" => $orderId,
        "amount" => $amount,
        "currency" => $order['currency']
    ]);
} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Razorpay Error: " . $e->getMessage()
    ]);
}
?>
