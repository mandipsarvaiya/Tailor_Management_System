<?php
header("Access-Control-Allow-Origin:*");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "tailor_management");

if (!isset($_GET['order_id'])) {
    echo json_encode(["status" => "error", "message" => "Order ID required."]);
    exit;
}

$order_id = $_GET['order_id'];
$stmt = $conn->prepare("SELECT delivery_status FROM orders WHERE order_id = ?");
$stmt->bind_param("s", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Order not found."]);
    exit;
}

$row = $result->fetch_assoc();
$status = $row['delivery_status'];

// Mapping of statuses to messages and dates
$statusMap = [
    "Processing" => [
        "status" => "Processing",
        "message" => "Your order is being prepared",
        "date" => date("Y-m-d H:i:s", strtotime("-2 days"))
    ],
    "Dispatched" => [
        "status" => "Dispatched",
        "message" => "Order dispatched from warehouse",
        "date" => date("Y-m-d H:i:s", strtotime("-1 day"))
    ],
    "Out for Delivery" => [
        "status" => "Out for Delivery",
        "message" => "Delivery is on the way",
        "date" => date("Y-m-d H:i:s")
    ],
    "Delivered" => [
        "status" => "Delivered",
        "message" => "Package delivered successfully",
        "date" => date("Y-m-d H:i:s")
    ]
];

$history = [];

// Adding history based on status
switch ($status) {
    case "Delivered":
        $history[] = $statusMap["Processing"];
        $history[] = $statusMap["Dispatched"];
        $history[] = $statusMap["Out for Delivery"];
        $history[] = $statusMap["Delivered"];
        break;
    case "Out for Delivery":
        $history[] = $statusMap["Processing"];
        $history[] = $statusMap["Dispatched"];
        $history[] = $statusMap["Out for Delivery"];
        break;
    case "Dispatched":
        $history[] = $statusMap["Processing"];
        $history[] = $statusMap["Dispatched"];
        break;
    case "Processing":
    default:
        $history[] = $statusMap["Processing"];
        break;
}

echo json_encode([
    "status" => "success",
    "tracking" => [
        "current_status" => $status,
        "history" => $history
    ]
]);
?>
