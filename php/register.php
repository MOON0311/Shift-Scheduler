<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require 'apis.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    // Validate required fields
    $required = ['firstName', 'lastName', 'username', 'email', 'phone', 'role'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            echo json_encode(["status" => "error", "message" => "Missing field: $field"]);
            exit;
        }
    }

    $username = $data['username'];

    // Check for duplicate username
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Username already exists."]);
        $check->close();
        exit;
    }

    $check->close();

    // Create default password and hash it
    $defaultPassword = $username . "123";
    $hashedPassword = md5($defaultPassword);

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (firstName, lastName, username, password, email, phone, salaryRate, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "ssssssds",
        $data['firstName'],
        $data['lastName'],
        $username,
        $hashedPassword,
        $data['email'],
        $data['phone'],
        $data['salaryRate'],
        $data['role']
    );

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "User registered successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database insert failed."]);
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "PHP Error: " . $e->getMessage()]);
}
?>
