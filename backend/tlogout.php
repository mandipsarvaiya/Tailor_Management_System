<?php
session_start();
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

// ✅ Check if tailor is logged in
if (isset($_SESSION['tailor_id'])) {
    session_destroy(); // ❌ Destroy session
    echo json_encode(["success" => true, "message" => "Tailor logged out successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "No tailor session found"]);
}
?>
