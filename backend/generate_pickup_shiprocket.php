<?php
$shipment_id = 798993250; // same shipment_id
$token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOjYyMzEyMTQsInNvdXJjZSI6InNyLWF1dGgtaW50IiwiZXhwIjoxNzQ0ODIxODc5LCJqdGkiOiJVcU94NURweGRXMFBWcFJyIiwiaWF0IjoxNzQzOTU3ODc5LCJpc3MiOiJodHRwczovL3NyLWF1dGguc2hpcHJvY2tldC5pbi9hdXRob3JpemUvdXNlciIsIm5iZiI6MTc0Mzk1Nzg3OSwiY2lkIjo2MDE0Mzg5LCJ0YyI6MzYwLCJ2ZXJib3NlIjpmYWxzZSwidmVuZG9yX2lkIjowLCJ2ZW5kb3JfY29kZSI6IiJ9.jDynKeuYU1aUafj5jXk-8d4s6zxuymP3IhPxkr-eulg"; // token without "✅ Token:" text

$url = "https://apiv2.shiprocket.in/v1/external/courier/generate/pickup";

$data = [
    "shipment_id" => $shipment_id
];

$headers = [
    "Content-Type: application/json",
    "Authorization: $token"
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>
