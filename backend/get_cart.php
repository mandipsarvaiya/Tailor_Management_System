<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed: " . $conn->connect_error]));
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if (!isset($_GET['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User ID is required"]);
    exit();
}

$user_id = intval($_GET['user_id']);

$sql = "SELECT c.id, c.user_id, c.product_id, c.quantity, p.store_name, p.price, p.image_path, p.description, p.stock 
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die(json_encode(["status" => "error", "message" => "SQL Error: " . $conn->error]));
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cartItems = [];
$invalidProductIds = [];

while ($row = $result->fetch_assoc()) {
    if ($row['product_id']) {
        $cartItems[] = $row;
    } else {
        $invalidProductIds[] = $row['product_id'];
    }
}

// ✅ If invalid product IDs are found, remove them from cart
if (!empty($invalidProductIds)) {
    $placeholders = implode(",", array_fill(0, count($invalidProductIds), "?"));
    $deleteSql = "DELETE FROM cart WHERE user_id = ? AND product_id IN ($placeholders)";
    
    $deleteStmt = $conn->prepare($deleteSql);
    if ($deleteStmt) {
        $types = str_repeat("i", count($invalidProductIds) + 1);
        $deleteStmt->bind_param($types, $user_id, ...$invalidProductIds);
        $deleteStmt->execute();
    }
}

echo json_encode(["status" => "success", "cart" => $cartItems]);
?>
