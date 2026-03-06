<?php
header("Access-Control-Allow-Origin: http://localhost:3000"); // Wildcard "*" hatakar frontend URL do
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Agar OPTIONS request hai to usko yahin end kar do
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

$username = $data['username'];
$email = $data['email'];
$password = $data['password'];

if (empty($username) || empty($email) || empty($password)) {
    echo json_encode(["message" => "All fields are required."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["message" => "Invalid email format."]);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$queryCheck = "SELECT * FROM admin WHERE email = '$email'";
$result = $conn->query($queryCheck);

if ($result->num_rows > 0) {
    echo json_encode(["message" => "This email is already registered."]);
    exit;
}

$query = "INSERT INTO admin (username, email, password) VALUES ('$username', '$email', '$hashedPassword')";
if ($conn->query($query) === TRUE) {
    echo json_encode(["message" => "Registration successful!"]);
} else {
    echo json_encode(["message" => "Registration failed: " . $conn->error]);
}

$conn->close();
?>
