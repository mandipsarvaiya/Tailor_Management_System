<?php
// Allow CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "tailor_management";

$conn = new mysqli($servername, $username, $password, $database);

// Check for database connection errors
if ($conn->connect_error) {
    die(json_encode(["error" => "Database Connection Failed: " . $conn->connect_error]));
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle OPTIONS request for CORS
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$sql = "SELECT 
    orders.id, 
    orders.order_id,
    orders.user_id, 
    orders.product_id, 
    users.name AS user_name, 
    products.store_name AS store_name, 
    orders.status, 
    orders.order_date, 
    orders.amount, 
    orders.payment_id 
FROM orders 
LEFT JOIN users ON orders.user_id = users.id 
LEFT JOIN products ON orders.product_id = products.id
ORDER BY orders.order_date DESC";

$result = $conn->query($sql);

if (!$result) {
    die(json_encode(["error" => "Query Failed: " . $conn->error]));
}

$total_orders = $result->num_rows;
if ($total_orders === 0) {
    echo json_encode(["error" => "No orders found."]);
    exit();
}

// Store orders in an array
$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

// Send JSON response
echo json_encode($orders, JSON_PRETTY_PRINT);
$conn->close();
?>
