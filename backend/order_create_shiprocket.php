<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept");
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

// 🔐 Your Shiprocket Token
$token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOjYyMzEyMTQsInNvdXJjZSI6InNyLWF1dGgtaW50IiwiZXhwIjoxNzQ0ODMwNTcxLCJqdGkiOiJ2anM3aTR4RXFHYTdYS2ZFIiwiaWF0IjoxNzQzOTY2NTcxLCJpc3MiOiJodHRwczovL3NyLWF1dGguc2hpcHJvY2tldC5pbi9hdXRob3JpemUvdXNlciIsIm5iZiI6MTc0Mzk2NjU3MSwiY2lkIjo2MDE0Mzg5LCJ0YyI6MzYwLCJ2ZXJib3NlIjpmYWxzZSwidmVuZG9yX2lkIjowLCJ2ZW5kb3JfY29kZSI6IiJ9.ni3EZjkf2mfR-y47LJF9h94uROn6zmUcSCmhK7k0Flo"; // Replace with your actual token

$payload = [
    "order_id" => $data['order_id'],
    "order_date" => date("Y-m-d"),
    "pickup_location" => "Home", // Setup in Shiprocket Panel
    "billing_customer_name" => $data['address']['name'],
    "billing_last_name" => "NA", // ✅ Required
    "billing_address" => $data['address']['address'],
    "billing_city" => "YourCity", // ✅ Put actual city
    "billing_pincode" => $data['address']['pincode'],
    "billing_state" => "YourState", // ✅ Put actual state
    "billing_country" => "India",
    "billing_email" => $data['address']['email'],
    "billing_phone" => $data['address']['phone'],
    "shipping_is_billing" => true, // ✅ Required
    "order_items" => array_map(function($item) {
        return [
            "name" => $item['store_name'],
            "sku" => "SKU_" . uniqid(), // ✅ Required unique value
            "units" => (int)$item['quantity'], // ✅ Required
            "selling_price" => 100
        ];
    }, $data['products']),
    "payment_method" => "Prepaid",
    "sub_total" => $data['totalAmount'],
    "length" => 10,
    "breadth" => 10,
    "height" => 10,
    "weight" => 1
];

// ✅ Send request to Shiprocket
$ch = curl_init("https://apiv2.shiprocket.in/v1/external/orders/create/adhoc");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $token"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
$response = curl_exec($ch);
curl_close($ch);

// 🔁 Return Shiprocket Response to frontend
echo $response;
