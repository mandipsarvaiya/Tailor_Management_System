<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

$conn = new mysqli("localhost", "root", "", "tailor_management"); // ✅ Database connection

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['user_id']) || !isset($data['product_id']) || !isset($data['quantity'])) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit();
}

$user_id = intval($data['user_id']);
$product_id = intval($data['product_id']);
$quantity = intval($data['quantity']);

// ✅ Get the stock limit of the product
$stock_check_sql = "SELECT stock FROM products WHERE id = ?";
$stock_check_stmt = $conn->prepare($stock_check_sql);
$stock_check_stmt->bind_param("i", $product_id);
$stock_check_stmt->execute();
$stock_check_result = $stock_check_stmt->get_result();
$stock_row = $stock_check_result->fetch_assoc();

if (!$stock_row) {
    echo json_encode(["status" => "error", "message" => "Product not found"]);
    exit();
}

$available_stock = $stock_row['stock'];

// ✅ Check if quantity exceeds available stock
if ($quantity > $available_stock) {
    echo json_encode(["status" => "error", "message" => "Only $available_stock units available"]);
    exit();
}

// ✅ Check if product already exists in the cart
$check_sql = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ii", $user_id, $product_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    // ✅ If product already exists, update quantity
    $row = $check_result->fetch_assoc();
    $new_quantity = $row['quantity'] + $quantity;

    // ✅ Recheck if the new quantity exceeds stock limit
    if ($new_quantity > $available_stock) {
        echo json_encode(["status" => "error", "message" => "Cannot exceed available stock of $available_stock units"]);
        exit();
    }

    $update_sql = "UPDATE cart SET quantity = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ii", $new_quantity, $row['id']);
    
    if ($update_stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Cart updated"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update cart"]);
    }
} else {
    // ✅ Insert new item into cart with `added_at`
    $insert_sql = "INSERT INTO cart (user_id, product_id, quantity, added_at) VALUES (?, ?, ?, NOW())";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param("iii", $user_id, $product_id, $quantity);

    if ($insert_stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Product added to cart"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to add product to cart"]);
    }
}

$conn->close();
?>
