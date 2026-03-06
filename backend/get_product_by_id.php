<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Check if ID is provided
if (!isset($_GET['id'])) {
    echo json_encode(["status" => "error", "message" => "Product ID is required."]);
    exit();
}

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed."]);
    exit();
}

$product_id = intval($_GET['id']);

// Fetch product by ID
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $product = $result->fetch_assoc();

    // Fetch size name from sizes table (if size_id exists)
    $sizeName = null;
    if (!empty($product['size_id'])) {
        $sizeIds = explode(',', $product['size_id']);
        $placeholders = implode(',', array_fill(0, count($sizeIds), '?'));

        $types = str_repeat('i', count($sizeIds));
        $sizeQuery = "SELECT GROUP_CONCAT(name SEPARATOR ', ') AS sizes FROM sizes WHERE id IN ($placeholders)";
        $sizeStmt = $conn->prepare($sizeQuery);
        $sizeStmt->bind_param($types, ...array_map('intval', $sizeIds));
        $sizeStmt->execute();
        $sizeResult = $sizeStmt->get_result();

        if ($sizeResult->num_rows > 0) {
            $row = $sizeResult->fetch_assoc();
            $sizeName = $row['sizes'];
        }
        $sizeStmt->close();
    }

    // Attach sizes and sizevalue to the product array
    $product['sizes'] = $product['sizes'] ?? null;
    $product['sizevalue'] = $product['sizevalue'] ?? null;

    echo json_encode([
        "status" => "success",
        "product" => $product
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Product not found."]);
}

$stmt->close();
$conn->close();
?>