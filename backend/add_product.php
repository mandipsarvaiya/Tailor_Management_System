<?php

// ✅ Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    exit(0);
}

// ✅ Output buffering & error display
ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ✅ JSON & CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

// ✅ DB connection
$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

// ✅ Only POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

// ✅ Collect POST data
$tailor_id   = isset($_POST['tailor_id']) ? intval($_POST['tailor_id']) : 0;
$store_name  = $_POST['store_name'] ?? '';
$category    = $_POST['category'] ?? '';
$description = $_POST['description'] ?? '';
$price       = isset($_POST['price']) ? floatval($_POST['price']) : 0;
$stock       = isset($_POST['stock']) ? intval($_POST['stock']) : 0;
$colors      = $_POST['colors'] ?? '[]';
$sizes       = $_POST['sizes'] ?? '[]';
$sizevalue   = $_POST['sizevalue'] ?? '';
$image_path  = "";

// ✅ Required fields check
if (
    !$tailor_id || empty($store_name) || empty($category) ||
    empty($description) || !$price || !$stock || !isset($_FILES["image"])
) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// ✅ Handle image upload
if ($_FILES["image"]["error"] === 0) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $image_name = basename($_FILES["image"]["name"]);
    $unique_name = time() . "_" . $image_name;
    $target_file = $target_dir . $unique_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image_path = $target_file;
    } else {
        echo json_encode(["status" => "error", "message" => "Image upload failed"]);
        exit;
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid image upload"]);
    exit;
}

$query = "INSERT INTO products 
(tailor_id, store_name, category, description, price, stock, image_path, colors, sizes, sizevalue, created_at) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($query);
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]);
    exit;
}

$stmt->bind_param(
    "isssdisssi", // ✅ सही टाइपिंग
    $tailor_id,
    $store_name,
    $category,
    $description,
    $price,
    $stock,
    $image_path,
    $colors,
    $sizes,
    $sizevalue
);



// ✅ Execute
if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Product added successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Insert failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();