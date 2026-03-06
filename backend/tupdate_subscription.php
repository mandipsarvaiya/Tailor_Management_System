<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
$conn = new mysqli("localhost", "root", "", "tailor_management");

$email = $_POST['email'];
$duration = $_POST['duration']; // 30 or 365

$end_date = date('Y-m-d', strtotime("+$duration days"));

$query = "UPDATE tailors SET subscription_status='active', subscription_end_date=? WHERE email=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $end_date, $email);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Subscription updated']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Update failed']);
}
?>
