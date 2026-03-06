<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

require 'vendor/autoload.php'; // Make sure Razorpay SDK is installed

use Razorpay\Api\Api;

// Connect to database
$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}

// Get data from POST request
$data = json_decode(file_get_contents("php://input"), true);
$tailorId = $data['tailor_id'] ?? '';
$razorpay_order_id = $data['razorpay_order_id'] ?? '';
$razorpay_payment_id = $data['razorpay_payment_id'] ?? '';

if (!$tailorId || !$razorpay_order_id || !$razorpay_payment_id) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

// Razorpay credentials
$keyId = "rzp_test_YbmdK39EeEqIxk";
$keySecret = "5VCEeiFcnvxcddptCfTPlIDv"; // Replace this with your real Razorpay Secret
$api = new Api($keyId, $keySecret);

try {
    // Fetch the payment details from Razorpay
    $payment = $api->payment->fetch($razorpay_payment_id);

    // Check if the payment was captured
    if ($payment['status'] === 'captured') {
        // Prepare dates for subscription
        $start_date = date('Y-m-d'); // Subscription start date
        $end_date = date('Y-m-d', strtotime('+30 days')); // Subscription end date (1 month)

        // Update tailor's subscription status and dates
        $stmt = $conn->prepare("UPDATE tailors SET subscription_status = 'active', subscription_start_date = ?, subscription_end_date = ? WHERE id = ?");
        if ($stmt === false) {
            die(json_encode(["status" => "error", "message" => "SQL prepare failed: " . $conn->error]));
        }
        $stmt->bind_param("ssi", $start_date, $end_date, $tailorId);
        if ($stmt->execute() === false) {
            die(json_encode(["status" => "error", "message" => "SQL execution failed: " . $stmt->error]));
        }

        // Optionally, update the order status to 'paid'
        $stmt2 = $conn->prepare("UPDATE subscription_orders SET payment_id = ?, status = 'paid' WHERE order_id = ?");
        if ($stmt2 === false) {
            die(json_encode(["status" => "error", "message" => "SQL prepare failed for orders: " . $conn->error]));
        }
        $stmt2->bind_param("ss", $razorpay_payment_id, $razorpay_order_id);
        if ($stmt2->execute() === false) {
            die(json_encode(["status" => "error", "message" => "SQL execution failed for orders: " . $stmt2->error]));
        }

        // Respond with success
        echo json_encode(["status" => "success", "message" => "Subscription activated"]);
    } else {
        // Payment was not captured, show error
        echo json_encode(["status" => "error", "message" => "Payment not captured"]);
    }
} catch (Exception $e) {
    // Handle any Razorpay API error
    echo json_encode(["status" => "error", "message" => "Verification failed: " . $e->getMessage()]);
}
?>
