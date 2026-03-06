<?php
// Shiprocket Login API endpoint
$url = "https://apiv2.shiprocket.in/v1/external/auth/login";

// Tumhara API user ka email & password
$data = [
    "email" => "ffproject004@gmail.com",       // <-- yeh tumhara email hai
    "password" => "Ffp@10"          // <-- yeh wahi password jo API user create karte waqt diya tha
];

// CURL request bhej rahe hain
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

// Token Print
if (isset($result['token'])) {
    echo "✅ Token: " . $result['token'];
} else {
    echo "❌ Token fetch failed: " . $response;
}
?>
