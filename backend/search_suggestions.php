<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "tailor_management");

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");


if (isset($_GET['query'])) {
    $search = $_GET['query'];
    $stmt = $conn->prepare("SELECT store_name FROM tailors WHERE store_name LIKE ?");
    $searchTerm = "%" . $search . "%";
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    $stores = [];
    while ($row = $result->fetch_assoc()) {
        $stores[] = $row['store_name'];
    }

    echo json_encode($stores);
} else {
    echo json_encode([]);
}
?>

