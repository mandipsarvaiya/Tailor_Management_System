<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORS Headers
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// DB Connection
$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Database connection failed!"]));
}

// Get data
$data = json_decode(file_get_contents("php://input"), true);
$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
$store_name = $data['store_name'] ?? '';

$gender = $data['gender'] ?? '';
$address = $data['address'] ?? '';
$city = $data['city'] ?? '';
$phone_number = $data['phone_number'] ?? '';

// Validation
if (
    empty($name) || empty($email) || empty($password) || empty($store_name) ||
    empty($gender) || empty($address) || empty($city) || empty($phone_number)
) {
    echo json_encode(["success" => false, "message" => "All fields are required!"]);
    exit;
}

// Check if email exists
$checkStmt = $conn->prepare("SELECT id FROM tailors WHERE email = ?");
$checkStmt->bind_param("s", $email);
$checkStmt->execute();
$checkStmt->store_result();
if ($checkStmt->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Email already registered!"]);
    exit;
}
$checkStmt->close();

// Insert new tailor with new fields
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
$stmt = $conn->prepare("INSERT INTO tailors (name, email, password, store_name, gender, address, city, phone_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $name, $email, $hashed_password, $store_name, $gender, $address, $city, $phone_number);

if ($stmt->execute()) {
    $newTailorId = $stmt->insert_id;

    // Optional: 7-day free trial
    $start_date = date('Y-m-d');
    $end_date = date('Y-m-d', strtotime('+7 days'));
    $subscription_status = 'trial';

    $updateSub = $conn->prepare("UPDATE tailors SET subscription_status=?, subscription_start_date=?, subscription_end_date=? WHERE id=?");
    $updateSub->bind_param("sssi", $subscription_status, $start_date, $end_date, $newTailorId);
    $updateSub->execute();
    $updateSub->close();

    // Set session ✅
    $_SESSION['tailor'] = [
        "id" => $newTailorId,
        "name" => $name,
        "email" => $email,
        "store_name" => $store_name
    ];

    echo json_encode([
        "success" => true,
        "message" => "Registration successful!",
        "user" => $_SESSION['tailor']
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Registration failed!"]);
}

$stmt->close();
$conn->close();
?>
