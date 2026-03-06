<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
require 'config.php';
require 'razorpay/Razorpay.php'; // make sure Razorpay library is included

use Razorpay\Api\Api;

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$razorpay_order_id = $data['order_id'];
$razorpay_payment_id = $data['payment_id'];
$tailor_id = $data['tailor_id'];

if (!$razorpay_order_id || !$razorpay_payment_id || !$tailor_id) {
    echo json_encode(["status" => "error", "message" => "Missing required data."]);
    exit;
}

try {
    $api = new Api("rzp_test_YbmdK39EeEqIxk", "your_secret_key");

    // Verify payment
    $payment = $api->payment->fetch($razorpay_payment_id);

    if ($payment && $payment->status === 'captured') {
        $subscription_start = date('Y-m-d');
        $subscription_end = date('Y-m-d', strtotime('+30 days'));

        $stmt = $conn->prepare("UPDATE tailors SET subscription_status='active', subscription_start_date=?, subscription_end_date=?, razorpay_order_id=?, razorpay_payment_id=? WHERE id=?");
        $stmt->bind_param("ssssi", $subscription_start, $subscription_end, $razorpay_order_id, $razorpay_payment_id, $tailor_id);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Subscription activated"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database update failed"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Payment not captured"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Exception: " . $e->getMessage()]);
}
?>
