<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "tailor_management");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id'])) {
    echo json_encode(["success" => false, "message" => "Customer ID required"]);
    exit;
}

$id = $data['id'];

// Delete measurements first (if exist)
$conn->query("DELETE FROM measurements WHERE customer_id = $id");
$conn->query("DELETE FROM choli_measurements WHERE customer_id = $id");

// Now delete the customer
$sql = "DELETE FROM customers WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Customer deleted successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to delete customer"]);
}
?>
