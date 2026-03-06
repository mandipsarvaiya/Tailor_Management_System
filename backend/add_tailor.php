<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "tailor_management");

// Check database connection
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Database connection failed: " . $conn->connect_error]));
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    die(json_encode(["success" => false, "message" => "Invalid JSON input."]));
}

// Get required fields
$name = $data['name'] ?? null;
$email = $data['email'] ?? null;
$password = isset($data['password']) ? password_hash($data['password'], PASSWORD_BCRYPT) : null;
$store_name = $data['store_name'] ?? null;
$gender = $data['gender'] ?? null;
$city = $data['city'] ?? null;
$address = $data['address'] ?? null;
$phone_number = $data['phone_number'] ?? null;
// Store plain password or empty string
// Set expiry 15 min from now

if (!$name || !$email || !$password || !$store_name || !$gender || !$city || !$address || !$phone_number) {
    die(json_encode(["success" => false, "message" => "All fields are required."]));
}

// **Check if email already exists**
$email_check_query = "SELECT id FROM tailors WHERE email = ?";
$email_stmt = $conn->prepare($email_check_query);
$email_stmt->bind_param("s", $email);
$email_stmt->execute();
$email_stmt->store_result();

if ($email_stmt->num_rows > 0) {
    die(json_encode(["success" => false, "message" => "This email is already registered."]));
}
$email_stmt->close();

// Insert Query - Match Database Columns
$query = "INSERT INTO tailors (name, email, password, store_name, gender, city, address, phone_number) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);

if (!$stmt) {
    die(json_encode(["success" => false, "message" => "Prepare statement failed: " . $conn->error]));
}

// Bind parameters
$stmt->bind_param("ssssssss", $name, $email, $password, $store_name, $gender, $city, $address, $phone_number);


if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Tailor added successfully."]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to add tailor: " . $stmt->error]);
}

$stmt->close();
$conn->close();

?>
