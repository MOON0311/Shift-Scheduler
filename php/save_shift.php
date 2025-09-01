<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require 'apis.php'; // use your database connection file

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['user_id'], $data['day'], $data['start_time'], $data['end_time'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO shifts (user_id, day, start_time, end_time, status) VALUES (?, ?, ?, ?, 'assigned')");
    $stmt->bind_param("isss", $data['user_id'], $data['day'], $data['start_time'], $data['end_time']);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Shift saved"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to save shift"]);
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
