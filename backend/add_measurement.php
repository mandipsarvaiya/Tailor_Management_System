<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON data received."]);
    exit();
}

if (!isset($data['customer_id'])) {
    echo json_encode(["success" => false, "message" => "Customer ID is required."]);
    exit();
}

$customer_id = intval($data['customer_id']);

$columns = [];
$values = [];

foreach ($data as $key => $value) {
    if ($key !== 'customer_id') {
        $columns[] = $key;
        if ($value === null || $value === "") {
            $values[] = "NULL";
        } else {
            $values[] = "'" . $conn->real_escape_string($value) . "'";
        }
    }
}

$sql = "INSERT INTO measurements (customer_id, " . implode(", ", $columns) . ") 
        VALUES ($customer_id, " . implode(", ", $values) . ")";

file_put_contents("log.txt", $sql . PHP_EOL, FILE_APPEND);

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Measurements added successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Database Error: " . $conn->error, "query" => $sql]);
}

$conn->close();