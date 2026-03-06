<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    echo json_encode(["message" => "Database connection failed."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$email = $data['email'];
$password = $data['password'];
$gender = $data['gender'];
$address = $data['address'];
$city = $data['city'];
$phone_number = $data['phone_number'];

if (empty($name) || empty($email) || empty($password) || empty($gender) || empty($address) || empty($city) || empty($phone_number)) {
    echo json_encode(["message" => "All fields are required."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["message" => "Invalid email format."]);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$queryCheck = "SELECT * FROM users WHERE email = '$email'";
$result = $conn->query($queryCheck);

if ($result->num_rows > 0) {
    echo json_encode(["message" => "This email is already registered."]);
    exit;
}

$query = "INSERT INTO users (name, email, password, gender, address, city, phone_number)
          VALUES ('$name', '$email', '$hashedPassword', '$gender', '$address', '$city', '$phone_number')";

if ($conn->query($query) === TRUE) {
    echo json_encode(["message" => "Registration successful!"]);
} else {
    echo json_encode(["message" => "Registration failed: " . $conn->error]);
}

$conn->close();
?>
