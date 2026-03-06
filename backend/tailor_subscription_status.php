<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB Connection Failed"]);
    exit;
}

$tailor_id = $_GET['tailor_id'] ?? null;

if (!$tailor_id) {
    echo json_encode(["status" => "error", "message" => "Tailor ID missing"]);
    exit;
}

// Get subscription info
$sql = "SELECT subscription_status, subscription_start_date, subscription_end_date FROM tailors WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $tailor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "none", "message" => "Tailor not found"]);
    exit;
}

$row = $result->fetch_assoc();
$status = $row['subscription_status'];
$startDate = $row['subscription_start_date'];
$endDate = $row['subscription_end_date'];
$today = date('Y-m-d');

// Check if it's within 7 days of subscription start date (free trial period)
$freeTrialDays = 7;
$trialStart = strtotime($startDate);
$trialEnd = strtotime("+$freeTrialDays days", $trialStart);

$days_left = null;
if ($endDate) {
    $diff = strtotime($endDate) - strtotime($today);
    $days_left = ceil($diff / (60 * 60 * 24));
    if ($days_left < 0) {
        $days_left = 0;
        $status = 'expired'; // force expire status if end date passed
    }
}

// Set the status to "trial" if within the 7-day free trial period
if (strtotime($today) <= $trialEnd && strtotime($today) >= $trialStart) {
    $status = 'trial'; // 7-day free trial status
}

echo json_encode([
    "status" => $status,
    "days_left" => $days_left,
    "start_date" => $startDate,
    "end_date" => $endDate
]);
?>