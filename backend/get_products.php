<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (!isset($_GET['tailor_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Tailor ID is required']);
        exit();
    }

    $tailor_id = intval($_GET['tailor_id']);
    $query = "SELECT id, store_name, category, description, price, stock, image_path, created_at, colors, sizes, sizevalue, tailor_id
              FROM products 
              WHERE tailor_id = ? 
              ORDER BY created_at DESC";

    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $tailor_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $products = [];
    while ($row = $result->fetch_assoc()) {
        if (!empty($row['image_path'])) {
            $row['image_path'] = "http://localhost/backend/uploads/" . basename($row['image_path']);
        }
        $products[] = $row;
    }

    echo json_encode(['status' => 'success', 'products' => $products]);
}

$conn->close();
?>