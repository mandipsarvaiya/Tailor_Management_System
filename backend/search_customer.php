<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "tailor_management");
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

// Check if 'search' and 'tailor_id' are provided
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search']) && isset($_GET['tailor_id'])) {
    $query = trim($_GET['search']);
    $tailor_id = intval($_GET['tailor_id']); // Ensure it's an integer

    // **Use `customers` instead of `users`**
    $sql = "SELECT name, email, phone_number FROM customers WHERE tailor_id=? AND (name LIKE ? OR email LIKE ? OR phone_number LIKE ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(["success" => false, "message" => "SQL Prepare Failed: " . $conn->error]);
        exit;
    }

    $searchTerm = "%" . $query . "%";
    $stmt->bind_param("isss", $tailor_id, $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    $customers = [];
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }

    if (count($customers) > 0) {
        echo json_encode(["success" => true, "customers" => $customers]);
    } else {
        echo json_encode(["success" => false, "message" => "No customers found"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}

$conn->close();
?>
