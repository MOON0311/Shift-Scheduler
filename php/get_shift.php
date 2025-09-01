<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require 'apis.php';

try {
    $sql = "SELECT s.id AS shift_id, s.*, u.firstName, u.lastName, u.username, u.email, u.id as user_id
            FROM shifts s
            JOIN users u ON s.user_id = u.id";

    $result = $conn->query($sql);
    $shifts = [];

    while ($row = $result->fetch_assoc()) {
        $shifts[] = [
            'id' => $row['shift_id'],
            'day' => $row['day'],
            'startTime' => $row['start_time'],
            'endTime' => $row['end_time'],
            'employee' => [
                'id' => $row['user_id'],
                'firstName' => $row['firstName'],
                'lastName' => $row['lastName'],
                'username' => $row['username'],
                'email' => $row['email']
            ]
        ];
    }

    echo json_encode($shifts);

    $conn->close();
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>