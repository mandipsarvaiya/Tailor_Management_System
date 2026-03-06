<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed."]);
    exit;
}

$search = $_GET['query'] ?? '';

$query = "SELECT id, name, email, store_name FROM tailors WHERE name LIKE ? OR email LIKE ? OR store_name LIKE ?";
$stmt = $conn->prepare($query);
$search_param = "%{$search}%";
$stmt->bind_param("sss", $search_param, $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();

$tailors = [];
while ($row = $result->fetch_assoc()) {
    $tailors[] = $row;
}

echo json_encode(["success" => true, "tailors" => $tailors]);

$stmt->close();
$conn->close();
?>
