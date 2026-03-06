<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed: " . $conn->connect_error]));
}

if (isset($_GET['query'])) {
    $query = trim($_GET['query']);

    if (!empty($query)) {
        // Search term ko wildcards ke saath format karte hain
        $searchTerm = "%" . $conn->real_escape_string($query) . "%";

        // SQL Query: Store name ya description dono se search karo
        $sql = "SELECT id, store_name, description, price, image_path 
                FROM products 
                WHERE store_name LIKE '$searchTerm' OR description LIKE '$searchTerm'";

        $result = $conn->query($sql);

        $products = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }

        echo json_encode(["status" => "success", "products" => $products]);
    } else {
        echo json_encode(["status" => "error", "message" => "Search query cannot be empty."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No search query provided."]);
}

$conn->close();