<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

// Database Connection
$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Database Connection Failed"]));
}

$tailor_id = isset($_GET['tailor_id']) ? $_GET['tailor_id'] : null;

if (!$tailor_id) {
    echo json_encode(["success" => false, "message" => "Tailor ID is required"]);
    exit();
}

$query = "SELECT id, name, contact, address FROM customers WHERE tailor_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $tailor_id);
$stmt->execute();
$result = $stmt->get_result();

$customers = [];
while ($row = $result->fetch_assoc()) {
    $customers[] = $row;
}

echo json_encode(["success" => true, "customers" => $customers]);

$stmt->close();
$conn->close();
?>
