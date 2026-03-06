<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Database connection
$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed: " . $conn->connect_error]));
}

// Check if order_id is provided
if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    echo json_encode(["error" => "Order ID required"]);
    exit;
}

$order_id = $_GET['order_id'];

$query = "SELECT o.order_id, o.status, o.order_date, o.amount, o.payment_id, o.quantity, o.user_id, p.store_name, 
                 o.estimated_delivery, o.tracking_id, o.courier_partner
          FROM orders o 
          LEFT JOIN products p ON o.product_id = p.id 
          WHERE o.order_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $order = $result->fetch_assoc();
    echo json_encode(["success" => true, "order" => $order]);
} else {
    echo json_encode(["error" => "Order not found"]);
}

$stmt->close();
$conn->close();
?>
