<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require 'apis.php'; // DB connection

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['id'])) {
        echo json_encode(["status" => "error", "message" => "Missing user ID"]);
        exit;
    }

    $id = $data['id'];
    $firstName = isset($data['firstName']) ? $data['firstName'] : '';
    $lastName = isset($data['lastName']) ? $data['lastName'] : '';
    $email = isset($data['email']) ? $data['email'] : '';
    $phone = isset($data['phone']) ? $data['phone'] : '';
    $currentPassword = isset($data['currentPassword']) ? $data['currentPassword'] : '';
    $newPassword = isset($data['newPassword']) ? $data['newPassword'] : '';

    // Step 1: Check if password change is requested
    if (!empty($newPassword)) {
        // Fetch current password hash
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user || $user['password'] !== md5($currentPassword)) {
            echo json_encode(["status" => "error", "message" => "Current password is incorrect"]);
            exit;
        }

        // Hash new password
        $hashedPassword = md5($newPassword);

        // Update with password
        $stmt = $conn->prepare("UPDATE users SET firstName = ?, lastName = ?, email = ?, phone = ?, password = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $firstName, $lastName, $email, $phone, $hashedPassword, $id);
    } else {
        // No password change
        $stmt = $conn->prepare("UPDATE users SET firstName = ?, lastName = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $firstName, $lastName, $email, $phone, $id);
    }

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Profile updated"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Update failed"]);
    }

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "PHP Error: " . $e->getMessage()]);
}
?>
