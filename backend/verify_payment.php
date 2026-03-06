<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$razorpay_payment_id = $data['razorpay_payment_id'] ?? null;
$order_id = $data['order_id'] ?? null;

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

if (!$razorpay_payment_id || !$order_id) {
    echo json_encode(["status" => "error", "message" => "Missing payment_id or order_id"]);
    exit;
}

$stmt = $conn->prepare("UPDATE orders SET status = 'paid', payment_id = ? WHERE order_id = ?");
if ($stmt) {
    $stmt->bind_param("ss", $razorpay_payment_id, $order_id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Update failed"]);
}

$conn->close();
?>
