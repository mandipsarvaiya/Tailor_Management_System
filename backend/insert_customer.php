<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert Customer (insert_customer.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['insert'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $tailor_id = $_POST['tailor_id'];
    $date = date("d-m-Y"); // Date format DD-MM-YYYY
    
    $sql = "INSERT INTO users (name, email, phone_number, address, tailor_id, date) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssis", $name, $email, $phone_number, $address, $tailor_id, $date);
    echo ($stmt->execute()) ? "Customer Added Successfully" : "Error: " . $conn->error;
}
$conn->close();
?>