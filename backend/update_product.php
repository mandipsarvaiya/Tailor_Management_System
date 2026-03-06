<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

// ✅ Check request method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

// ✅ Required fields check
$required = ['product_id', 'tailor_id', 'store_name', 'category', 'description', 'price', 'stock'];
foreach ($required as $field) {
    if (!isset($_POST[$field]) || $_POST[$field] === '') {
        echo json_encode(["status" => "error", "message" => "Missing or empty field: $field"]);
        exit;
    }
}

// ✅ Extract data
$product_id = intval($_POST['product_id']);
$tailor_id = intval($_POST['tailor_id']);
$store_name = $_POST['store_name'];
$category = $_POST['category'];
$description = $_POST['description'];
$price = floatval($_POST['price']);
$stock = intval($_POST['stock']);
$colors = $_POST['colors'] ?? null;
$sizes = $_POST['sizes'] ?? null;
$sizevalue = $_POST['sizevalue'] ?? null;

// ✅ Image upload if provided
$image_path = null;
if (!empty($_FILES['image']['name'])) {
    $image_name = time() . "_" . basename($_FILES["image"]["name"]);
    $image_path = "uploads/" . $image_name;

    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {
        echo json_encode(["status" => "error", "message" => "Image upload failed"]);
        exit;
    }
}

// ✅ Build dynamic update query
$update_fields = [];
$params = [];
$types = "";

// Required fields
$update_fields[] = "store_name=?";
$params[] = $store_name;
$types .= "s";

$update_fields[] = "category=?";
$params[] = $category;
$types .= "s";

$update_fields[] = "description=?";
$params[] = $description;
$types .= "s";

$update_fields[] = "price=?";
$params[] = $price;
$types .= "d";

$update_fields[] = "stock=?";
$params[] = $stock;
$types .= "i";

// Optional fields
if ($image_path !== null) {
    $update_fields[] = "image_path=?";
    $params[] = $image_path;
    $types .= "s";
}
if ($colors !== null) {
    $update_fields[] = "colors=?";
    $params[] = $colors;
    $types .= "s";
}
if ($sizes !== null) {
    $update_fields[] = "sizes=?";
    $params[] = $sizes;
    $types .= "s";
}
if ($sizevalue !== null) {
    $update_fields[] = "sizevalue=?";
    $params[] = $sizevalue;
    $types .= "s";
}

// WHERE clause
$update_fields[] = "updated_at=NOW()"; // optional update timestamp
$update_sql = implode(", ", $update_fields);
$query = "UPDATE products SET $update_sql WHERE id=? AND tailor_id=?";
$params[] = $product_id;
$params[] = $tailor_id;
$types .= "ii";

// ✅ Prepare statement
$stmt = $conn->prepare($query);
if (!$stmt) {
    echo json_encode(["status" => "error", "query" => $query, "message" => "Prepare failed: " . $conn->error]);
    exit;
}

// ✅ Bind parameters dynamically
$stmt->bind_param($types, ...$params);

// ✅ Execute
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(["status" => "success", "message" => "Product updated successfully"]);
    } else {
        // If no rows were updated, check if product exists
        $check_query = $conn->prepare("SELECT id FROM products WHERE id=? AND tailor_id=?");
        $check_query->bind_param("ii", $product_id, $tailor_id);
        $check_query->execute();
        $result = $check_query->get_result();
        if ($result->num_rows === 0) {
            echo json_encode(["status" => "error", "message" => "No matching product found"]);
        } else {
            echo json_encode(["status" => "error", "message" => "No changes made"]);
        }
        $check_query->close();
    }
} else {
    echo json_encode(["status" => "error", "message" => "Execute failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>