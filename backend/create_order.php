<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ✅ Database Connection
$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database Connection Failed: " . $conn->connect_error]));
}

require('vendor/autoload.php');
use Razorpay\Api\Api;

// ✅ Razorpay API Credentials
$keyId = "rzp_test_YbmdK39EeEqIxk";
$keySecret = "5VCEeiFcnvxcddptCfTPlIDv";
$api = new Api($keyId, $keySecret);

// ✅ Get JSON Input
$data = json_decode(file_get_contents("php://input"), true);

// ✅ Input Validation
if (!isset($data['amount'], $data['user_id'], $data['products']) || !is_array($data['products'])) {
    echo json_encode(["status" => "error", "message" => "Amount, User ID, and valid Products array are required"]);
    exit;
}

// ✅ Sanitize Inputs
$user_id = (int) $data['user_id'];
$amount = (float) $data['amount'] * 100; // INR to Paisa
$currency = "INR";

// ✅ Extract Product IDs & Quantities
$product_ids = [];
$quantities = [];
foreach ($data['products'] as $product) {
    if (isset($product['id'], $product['quantity'])) {
        $product_ids[] = (int) $product['id'];
        $quantities[$product['id']] = (int) $product['quantity'];
    }
}

// ✅ Check If Products Exist
if (empty($product_ids)) {
    echo json_encode(["status" => "error", "message" => "No valid products found"]);
    exit;
}

$placeholders = implode(',', array_fill(0, count($product_ids), '?'));
$sql = "SELECT id FROM products WHERE id IN ($placeholders)";
$productCheck = $conn->prepare($sql);
$productCheck->bind_param(str_repeat('i', count($product_ids)), ...$product_ids);
$productCheck->execute();
$result = $productCheck->get_result();

$existing_product_ids = [];
while ($row = $result->fetch_assoc()) {
    $existing_product_ids[] = $row['id'];
}
$productCheck->close();

// ✅ Validate Product IDs
$missing_products = array_diff($product_ids, $existing_product_ids);
if (!empty($missing_products)) {
    echo json_encode(["status" => "error", "message" => "Invalid Product IDs: " . implode(', ', $missing_products)]);
    exit;
}

// ✅ Check If User Exists
$userCheck = $conn->prepare("SELECT id FROM users WHERE id = ?");
$userCheck->bind_param("i", $user_id);
$userCheck->execute();
$userCheck->store_result();
if ($userCheck->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "User ID does not exist in users table"]);
    exit;
}
$userCheck->close();

try {
    // ✅ Create Razorpay Order
    $order = $api->order->create([
        'amount' => $amount,
        'currency' => $currency,
        'payment_capture' => 1
    ]);

    $order_id = $order['id'];

    // ✅ Store Order in Database
    $stmt = $conn->prepare("INSERT INTO orders (order_id, user_id, product_id, quantity, amount, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
    if (!$stmt) {
        die(json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]));
    }

    foreach ($product_ids as $product_id) {
        $quantity = $quantities[$product_id];
        $stmt->bind_param("siidi", $order_id, $user_id, $product_id, $quantity, $amount);
        if (!$stmt->execute()) {
            echo json_encode(["status" => "error", "message" => "Failed to store order in database: " . $stmt->error]);
            exit;
        }
    }

    echo json_encode([
        'status' => 'success',
        'order_id' => $order_id,
        'amount' => $amount / 100,
        'currency' => $currency
    ]);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    exit;
}

$conn->close();
?>
