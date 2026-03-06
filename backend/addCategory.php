<?php
// Include the database connection
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]);
    exit;
}

// Get the raw POST data and decode it as JSON
$data = json_decode(file_get_contents("php://input"), true);

// Check if category name is provided in the request
if (isset($data['category']) && !empty($data['category'])) {
    $category_name = $data['category'];  // Using category from the JSON payload
    
    // Prepare SQL query to insert the category into the database
    $query = "INSERT INTO categories (name) VALUES (?)";
    $stmt = $conn->prepare($query);
    
    if ($stmt === false) {
        echo json_encode(["status" => "error", "message" => "Query preparation failed: " . $conn->error]);
        exit;
    }

    $stmt->bind_param("s", $category_name);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Category added successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to add category: " . $stmt->error]);
    }
    
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Category name is required"]);
}

$conn->close();
?>