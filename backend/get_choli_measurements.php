<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . $conn->connect_error]);
    exit;
}

$measurements = [];

if (isset($_GET['name']) || isset($_GET['contact'])) {
    $query = "SELECT m.* FROM choli_measurements m 
              JOIN customers c ON m.customer_id = c.id 
              WHERE 1";

    $params = [];
    $types = "";

    if (!empty($_GET['name'])) {
        $query .= " AND c.name LIKE ?";
        $params[] = "%" . $_GET['name'] . "%";
        $types .= "s";
    }

    if (!empty($_GET['contact'])) {
        $query .= " AND c.contact LIKE ?";
        $params[] = "%" . $_GET['contact'] . "%";
        $types .= "s";
    }

    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        echo json_encode(["success" => false, "message" => "SQL Prepare Failed: " . $conn->error]);
        exit;
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    if (!$stmt->execute()) {
        echo json_encode(["success" => false, "message" => "SQL Execute Failed: " . $stmt->error]);
        exit;
    }

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $measurements[] = $row;
    }

    $stmt->close();
}

echo json_encode([
    "success" => count($measurements) > 0,
    "measurements" => $measurements
]);

$conn->close();
?>
