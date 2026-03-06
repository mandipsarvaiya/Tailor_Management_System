<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$products = $data['products'] ?? [];

file_put_contents("log.txt", print_r($products, true)); // 🔍 Log for debugging

if (empty($products)) {
    echo json_encode(["status" => "error", "message" => "No products provided"]);
    exit;
}
file_put_contents("log.txt", print_r($products, true)); // Log input

foreach ($products as $item) {
    $product_id = intval($item['product_id'] ?? 0);
    $quantity = intval($item['quantity'] ?? 0);

    if (!$product_id || !$quantity) {
        file_put_contents("stock_log.txt", "❌ Invalid product_id or quantity: $product_id, $quantity\n", FILE_APPEND);
        continue;
    }

    $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        file_put_contents("stock_log.txt", "❌ Product not found: $product_id\n", FILE_APPEND);
        $stmt->close();
        continue;
    }

    $row = $result->fetch_assoc();
    $current_stock = $row['stock'];
    $stmt->close();

    if ($current_stock < $quantity) {
        file_put_contents("stock_log.txt", "❌ Not enough stock for product ID $product_id. Available: $current_stock, Needed: $quantity\n", FILE_APPEND);
        continue;
    }

    $new_stock = $current_stock - $quantity;

    $update_stmt = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $update_stmt->bind_param("ii", $new_stock, $product_id);
    $update_stmt->execute();

    if ($update_stmt->affected_rows > 0) {
        file_put_contents("stock_log.txt", "✅ Stock updated for product ID $product_id. New stock: $new_stock\n", FILE_APPEND);
    } else {
        file_put_contents("stock_log.txt", "⚠️ UPDATE failed for product ID $product_id\n", FILE_APPEND);
    }

    $update_stmt->close();
}

echo json_encode(["status" => "success", "message" => "Stock updated for purchased products"]);
$conn->close();
