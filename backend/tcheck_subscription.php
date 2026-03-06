<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");


$conn = new mysqli("localhost", "root", "", "tailor_management");

$email = $_POST['email'];
$response = [];

$query = "SELECT subscription_status, trial_start_date, subscription_end_date FROM tailors WHERE email=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $today = date('Y-m-d');
    if ($row['subscription_status'] === 'trial') {
        $trialEnd = date('Y-m-d', strtotime($row['trial_start_date'] . ' +30 days'));
        if ($today > $trialEnd) {
            // Mark expired
            $query = "UPDATE tailor SET subscription_status = 'expired' WHERE id = ?";
            // run query here
        }
    }
    
    $response = ['status' => 'success', 'data' => $row];
} else {
    $response = ['status' => 'error', 'message' => 'Tailor not found'];
}

echo json_encode($response);
?>
