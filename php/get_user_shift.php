<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0); // Handle preflight CORS
}

require 'apis.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['user_id'])) {
        echo json_encode(["status" => "error", "message" => "Missing user_id"]);
        exit;
    }

    $stmt = $conn->prepare("
        SELECT s.id, s.day, s.start_time, s.end_time,
               u.id AS user_id, u.firstName, u.lastName
        FROM shifts s
        JOIN users u ON s.user_id = u.id
        WHERE s.user_id = ?
        ORDER BY FIELD(day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), s.start_time
    ");
    $stmt->bind_param("i", $data['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    $shifts = [];
    while ($row = $result->fetch_assoc()) {
        $shifts[] = [
            'id' => $row['id'],
            'day' => $row['day'],
            'startTime' => $row['start_time'],
            'endTime' => $row['end_time'],
            'employee' => [
                'id' => $row['user_id'],
                'firstName' => $row['firstName'],
                'lastName' => $row['lastName']
            ]
        ];
    }

    echo json_encode($shifts);

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
