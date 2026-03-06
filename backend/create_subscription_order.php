<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
$conn = new mysqli("localhost", "root", "", "tailor_management");

require('config.php'); // Razorpay keys here
require('vendor/autoload.php'); // Razorpay PHP SDK

use Razorpay\Api\Api;

$data = json_decode(file_get_contents("php://input"), true);

$tailor_id = $data['tailor_id'] ?? null;
$amount = $data['amount'] ?? null;
$plan_duration = $data['plan_duration'] ?? null;

if (!$tailor_id || !$amount || !$plan_duration) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

try {
    $api = new Api($keyId, $keySecret);

    $order = $api->order->create([
        'receipt' => 'subscription_' . time(),
        'amount' => $amount * 100, // in paise
        'currency' => 'INR',
        'payment_capture' => 1
    ]);

    echo json_encode([
        "status" => "success",
        "order_id" => $order['id'],
        "amount" => $amount,
        "currency" => "INR"
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
