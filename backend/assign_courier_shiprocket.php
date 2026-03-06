<?php


$token = "✅ Token: eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOjYyMzEyMTQsInNvdXJjZSI6InNyLWF1dGgtaW50IiwiZXhwIjoxNzQ0ODI4OTk1LCJqdGkiOiJ2TDhJVTdJS1d1cFhCN3VDIiwiaWF0IjoxNzQzOTY0OTk1LCJpc3MiOiJodHRwczovL3NyLWF1dGguc2hpcHJvY2tldC5pbi9hdXRob3JpemUvdXNlciIsIm5iZiI6MTc0Mzk2NDk5NSwiY2lkIjo2MDE0Mzg5LCJ0YyI6MzYwLCJ2ZXJib3NlIjpmYWxzZSwidmVuZG9yX2lkIjowLCJ2ZW5kb3JfY29kZSI6IiJ9.Wmq7ZRhph8nobdY090JjhiqryKBQacc6VfwGaCofgcc";

$shipment_id = 798993250;
$url = "https://apiv2.shiprocket.in/v1/external/courier/assign/auto/$shipment_id";


$headers = [
    "Content-Type: application/json",
    "Authorization: Bearer $token"
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>
