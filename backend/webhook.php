<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");

// Log function for cleaner logging
function logData($message) {
    file_put_contents("log.txt", date('[Y-m-d H:i:s] ') . $message . "\n", FILE_APPEND);
}

// Check if log.txt is writable
if (!is_writable("log.txt")) {
    die("Error: log.txt is not writable.");
}

// Read Webhook Data
$input = file_get_contents('php://input');
$event_json = json_decode($input, true);
logData("Webhook Triggered");

// Log Webhook Data
logData("Webhook Received: " . json_encode($event_json, JSON_PRETTY_PRINT));

// Extract Payment Data
if (!empty($event_json) && isset($event_json['payload']['payment']['entity']['id'])) {
    $payment_id = $event_json['payload']['payment']['entity']['id'];
    $status = $event_json['payload']['payment']['entity']['status'];
    $order_id = $event_json['payload']['payment']['entity']['order_id'];

    logData("Payment ID: $payment_id, Status: $status, Order ID: $order_id");

    // Database Connection
    $conn = new mysqli("localhost", "root", "", "tailor_management");

    if ($conn->connect_error) {
        logData("DB Connection Failed: " . $conn->connect_error);
        die("Database connection failed!");
    }

    // Check if Order ID Exists
    $checkOrder = $conn->prepare("SELECT id FROM orders WHERE order_id = ?");
    if (!$checkOrder) {
        logData("❌ SQL Prepare Error: " . $conn->error);
        die("SQL Error!");
    }
    $checkOrder->bind_param("s", $order_id);
    $checkOrder->execute();
    $checkOrder->store_result();

    if ($checkOrder->num_rows > 0) {
        // Update Order Status & Payment ID
        $sql = $conn->prepare("UPDATE orders SET status = ?, payment_id = ? WHERE order_id = ?");
        if (!$sql) {
            logData("❌ SQL Prepare Error: " . $conn->error);
            die("SQL Error!");
        }
        $sql->bind_param("sss", $status, $payment_id, $order_id);
        if ($sql->execute()) {
            logData("✅ Order Updated Successfully for Order ID: $order_id");
        } else {
            logData("❌ DB Update Failed: " . $conn->error);
        }
    } else {
        logData("❌ Order ID Not Found in Database: $order_id");
    }

    $checkOrder->close();
    $conn->close();

    http_response_code(200); // Success Response
} else {
    logData("❌ Webhook Data Missing or Incorrect");
    http_response_code(400); // Bad Request Response
}

?>
