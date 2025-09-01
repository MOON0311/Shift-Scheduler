<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require 'apis.php';

try {
    $data = json_decode(file_get_contents("php://input"));

    if (!isset($data->username) || !isset($data->password)) {
        echo json_encode(["status" => "error", "message" => "Missing username or password"]);
        exit;
    }

    $username = $data->username;
    $password = $data->password;

    // Hash the incoming password using md5 (for Mercury compatibility)
    $hashedInput = md5($password);

    // Fetch user info from DB
    $stmt = $conn->prepare("SELECT id, username, password, role, firstName, lastName, email, phone, salaryRate FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($user['password'] === $hashedInput) {
            echo json_encode([
                "status" => "success",
                "user" => [
                    "id" => $user['id'],
                    "username" => $user['username'],
                    "role" => $user['role'],
                    "firstName" => $user['firstName'],
                    "lastName" => $user['lastName'],
                    "email" => $user['email'],
                    "phone" => $user['phone'],
                    "salaryRate" => $user['salaryRate']
                ]
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Incorrect password"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "User not found"]);
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "PHP Error: " . $e->getMessage()]);
}
?>
