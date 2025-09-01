<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0); // Handle preflight
}

require 'apis.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['id'], $data['start_time'], $data['end_time'])) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE shifts SET start_time = ?, end_time = ? WHERE id = ?");
    $stmt->bind_param("ssi", $data['start_time'], $data['end_time'], $data['id']);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Shift updated"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update shift"]);
    }

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
