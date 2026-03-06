<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$conn = new mysqli("localhost", "root", "", "tailor_management");

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed.']));
}

// API to place an order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $order_id = uniqid('ORD');
    $product_id = $_POST['product_id'];
    $user_id = $_POST['user_id'];
    $amount = $_POST['amount'];
    $payment_id = $_POST['payment_id'] ?? NULL;
    $quantity = $_POST['quantity'];
    $status = 'Pending';

    // Order placed but tracking details not assigned yet
    $query = "INSERT INTO orders (order_id, product_id, user_id, status, order_date, amount, payment_id, quantity, estimated_delivery, tracking_id, courier_partner) 
    VALUES (?, ?, ?, ?, NOW(), ?, ?, ?, 'Not Assigned', 'Not Assigned', 'Not Assigned')";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("siisssi", $order_id, $product_id, $user_id, $status, $amount, $payment_id, $quantity);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Order placed successfully!', 'order_id' => $order_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to place order.', 'error' => $stmt->error]);
    }
}

// API to update order status and assign tracking details
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $query = "UPDATE orders SET status = ? WHERE order_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $status, $order_id);

    if ($stmt->execute()) {
        if ($status === 'Shipped') {
            $tracking_id = uniqid('TRK');
            $courier_partner = 'XYZ Logistics';
            $estimated_delivery = date('Y-m-d', strtotime('+5 days'));
        
            $updateQuery = "UPDATE orders SET estimated_delivery = ?, tracking_id = ?, courier_partner = ? WHERE order_id = ?";
            $stmt2 = $conn->prepare($updateQuery);
            $stmt2->bind_param("ssss", $estimated_delivery, $tracking_id, $courier_partner, $order_id);
        

            if ($stmt2->execute()) {
                echo json_encode(['success' => true, 'message' => 'Order status updated with tracking details.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Tracking update failed.', 'error' => $stmt2->error]);
            }
            
        } else {
            echo json_encode(['success' => true, 'message' => 'Order status updated.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update order status.', 'error' => $stmt->error]);
    }
}

// API to fetch tracking details
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['track_order'])) {
    $order_id = $_GET['order_id'];
    $query = "SELECT order_id, status, 
                     COALESCE(estimated_delivery, 'Not Available') AS estimated_delivery, 
                     COALESCE(tracking_id, 'Not Assigned') AS tracking_id, 
                     COALESCE(courier_partner, 'Not Assigned') AS courier_partner 
              FROM orders WHERE order_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode($result->fetch_assoc());
    } else {
        echo json_encode(['success' => false, 'message' => 'Order not found.']);
    }
}
?>
