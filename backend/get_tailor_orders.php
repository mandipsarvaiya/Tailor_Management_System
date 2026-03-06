<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

// Database connection
$conn = new mysqli("localhost", "root", "", "tailor_management");

// Check connection
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

// Validate tailor_id
if (!isset($_GET['tailor_id']) || !is_numeric($_GET['tailor_id'])) {
    echo json_encode(["success" => false, "message" => "Invalid or missing tailor_id"]);
    exit;
}

$tailor_id = intval($_GET['tailor_id']);

// SQL to fetch orders for tailor's products including category
$sql = "
    SELECT 
        o.order_id,
        o.quantity,
        o.amount,
        o.status,
        o.order_date,
        p.description AS product_name,
        p.category,
        u.name AS user_name
    FROM orders o
    INNER JOIN products p ON o.product_id = p.id
    INNER JOIN users u ON o.user_id = u.id
    WHERE p.tailor_id = ?
    ORDER BY o.order_date DESC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Failed to prepare SQL"]);
    exit;
}

$stmt->bind_param("i", $tailor_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

echo json_encode(["success" => true, "orders" => $orders]);

$stmt->close();
$conn->close();
?>
