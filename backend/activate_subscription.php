<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");


$conn = new mysqli("localhost", "root", "", "tailor_management");
$data = json_decode(file_get_contents("php://input"), true);

$tailor_id = $data['tailor_id'] ?? null;
$order_id = $data['order_id'] ?? null;
$payment_id = $data['payment_id'] ?? null;
$plan_duration = $data['plan_duration'] ?? 0;

if (!$tailor_id || !$order_id || !$payment_id || !$plan_duration) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// Calculate subscription end date
$start_date = date("Y-m-d");
$end_date = date("Y-m-d", strtotime("+$plan_duration days"));

// Update tailor subscription details
$sql = "UPDATE tailors SET 
        subscription_status = 'active',
        subscription_start = ?,
        subscription_end = ?,
        razorpay_order_id = ?,
        razorpay_payment_id = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssi", $start_date, $end_date, $order_id, $payment_id, $tailor_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Subscription activated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to activate subscription"]);
}
