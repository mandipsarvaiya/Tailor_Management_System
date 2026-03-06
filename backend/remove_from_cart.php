<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$conn = new mysqli("localhost", "root", "", "tailor_management");

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data["cart_id"])) {
    $cart_id = $data["cart_id"];

    $query = "DELETE FROM cart WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $cart_id);
    
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Item removed from cart"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to remove item"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Cart ID missing"]);
}
?>
