<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ✅ Database Connection
$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database Connection Failed: " . $conn->connect_error]));
}

// ✅ Get JSON Input
$data = json_decode(file_get_contents("php://input"), true);

// ✅ Input Validation
if (!isset($data['order_id'], $data['payment_id'])) {
    echo json_encode(["status" => "error", "message" => "Order ID and Payment ID are required"]);
    exit;
}

// ✅ Sanitize Inputs
$order_id = $conn->real_escape_string($data['order_id']);
$payment_id = $conn->real_escape_string($data['payment_id']);

// ✅ Update Order Status
$sql = "UPDATE orders SET status = 'captured', payment_id = ? WHERE order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $payment_id, $order_id);
if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Payment updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to update payment: " . $stmt->error]);
}

$conn->close();
?>
