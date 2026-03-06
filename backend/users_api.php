<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tailor_management";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "error" => "Connection failed: " . $conn->connect_error]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST': // Add user
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data || !isset($data['name'], $data['email'], $data['password'])) {
            echo json_encode(["success" => false, "message" => "Invalid input"]);
            exit;
        }

        $name = $conn->real_escape_string($data['name']);
        $email = $conn->real_escape_string($data['email']);
        $password = password_hash($data['password'], PASSWORD_BCRYPT);

        $gender = isset($data['gender']) ? $conn->real_escape_string($data['gender']) : '';
        $address = isset($data['address']) ? $conn->real_escape_string($data['address']) : '';
        $city = isset($data['city']) ? $conn->real_escape_string($data['city']) : '';
        $phone_number = isset($data['phone_number']) ? $conn->real_escape_string($data['phone_number']) : '';

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            echo json_encode(["success" => false, "message" => "Email already exists!"]);
            exit;
        }
        $stmt->close();

        $stmt = $conn->prepare("INSERT INTO users (name, gender, address, city, phone_number, email, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $name, $gender, $address, $city, $phone_number, $email, $password);
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "User added successfully!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to add user!"]);
        }
        $stmt->close();
        break;

    case 'GET': // Fetch users
        $search = isset($_GET['search']) ? "%" . $conn->real_escape_string($_GET['search']) . "%" : "%";
        $stmt = $conn->prepare("SELECT id, name, email, gender, address, city, phone_number FROM users WHERE name LIKE ? OR email LIKE ?");
        $stmt->bind_param("ss", $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode(["success" => true, "users" => $users]);
        $stmt->close();
        break;

    case 'PUT': // Update user
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data || !isset($data['id'], $data['name'], $data['email'])) {
            echo json_encode(["success" => false, "message" => "Invalid input"]);
            exit;
        }

        $id = intval($data['id']);
        $name = $conn->real_escape_string($data['name']);
        $email = $conn->real_escape_string($data['email']);
        $gender = isset($data['gender']) ? $conn->real_escape_string($data['gender']) : '';
        $address = isset($data['address']) ? $conn->real_escape_string($data['address']) : '';
        $city = isset($data['city']) ? $conn->real_escape_string($data['city']) : '';
        $phone_number = isset($data['phone_number']) ? $conn->real_escape_string($data['phone_number']) : '';

        if (!empty($data['password'])) {
            $password = password_hash($data['password'], PASSWORD_BCRYPT);
            $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ?, gender = ?, address = ?, city = ?, phone_number = ? WHERE id = ?");
            $stmt->bind_param("sssssssi", $name, $email, $password, $gender, $address, $city, $phone_number, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, gender = ?, address = ?, city = ?, phone_number = ? WHERE id = ?");
            $stmt->bind_param("ssssssi", $name, $email, $gender, $address, $city, $phone_number, $id);
        }

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "User updated successfully"]);
        } else {
            echo json_encode(["success" => false, "error" => "Failed to update user"]);
        }
        $stmt->close();
        break;

    case 'DELETE': // Delete user
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            echo json_encode(["success" => false, "message" => "Invalid user ID"]);
            exit;
        }

        $id = intval($_GET['id']);
        if ($id <= 0) {
            echo json_encode(["success" => false, "message" => "Invalid user ID"]);
            exit;
        }

        $stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            echo json_encode(["success" => false, "message" => "User not found"]);
            $stmt->close();
            exit;
        }
        $stmt->close();

        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "User deleted successfully"]);
        } else {
            echo json_encode(["success" => false, "error" => "Failed to delete user"]);
        }
        $stmt->close();
        break;

    default:
        echo json_encode(["success" => false, "message" => "Invalid request method"]);
        break;
}

$conn->close();
?>
