<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "tailor_management");

// 🔥 JSON Data Read Karo
$json = file_get_contents("php://input");
$data = json_decode($json, true);

// 🔍 **Debugging ke liye** (Check karo kya JSON data mil raha hai)
if ($data === null) {
    echo json_encode(["success" => false, "message" => "Invalid JSON received", "received" => $json]);
    exit;
}

// 🔥 Validate input
$email = isset($data['email']) ? $data['email'] : null;
$password = isset($data['password']) ? $data['password'] : null;

if (!$email || !$password) {
    echo json_encode(["success" => false, "message" => "Please enter email and password"]);
    exit;
}

// 🔥 Query Database
$query = "SELECT * FROM tailors WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
        $_SESSION['tailor_id'] = $row['id'];
        $_SESSION['tailor_name'] = $row['name'];
        $_SESSION['store_name'] = $row['store_name'];

        echo json_encode([
            "success" => true,
            "message" => "Login successful!",
            "tailor_id" => $row['id'],
            "tailor_name" => $row['name'],
            "store_name" => $row['store_name']
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Invalid email or password"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Tailor not found"]);
}

$stmt->close();
$conn->close();
?>
