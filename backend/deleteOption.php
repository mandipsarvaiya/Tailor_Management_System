<?php

// CORS Headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// DB connection
$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Get incoming JSON data
$data = json_decode(file_get_contents("php://input"));

$id = $data->id ?? null;
$type = $data->type ?? null;

if (!$id || !$type) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit;
}

// Determine table based on type
$table = '';

if ($type === 'category') {
    $table = 'categories';
} elseif ($type === 'color') {
    $table = 'colors';
} elseif ($type === 'size') {
    $table = 'sizes';
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid type']);
    exit;
}

// Prepare and execute delete statement
$sql = "DELETE FROM $table WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Prepare failed']);
    exit;
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>