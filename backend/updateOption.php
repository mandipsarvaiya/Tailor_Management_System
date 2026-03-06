<?php
// Allow CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight request (OPTIONS)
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
$name = $data->name ?? null;

if (!$id || !$type || !$name) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit;
}

// Decide table and column based on type
$table = '';
$column = '';

if ($type === 'category') {
    $table = 'categories';
    $column = 'name';
} elseif ($type === 'color') {
    $table = 'colors';
    $column = 'color_name';
} elseif ($type === 'size') {
    $table = 'sizes';
    $column = 'size_name';
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid type']);
    exit;
}

// Prepare and execute update query
$sql = "UPDATE $table SET $column = ? WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Prepare failed']);
    exit;
}

$stmt->bind_param("si", $name, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>