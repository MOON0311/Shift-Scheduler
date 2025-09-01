<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require 'apis.php';

try {
    $query = "SELECT id, firstName, lastName, username, email, phone, salaryRate FROM users WHERE role = 'worker'";
    $result = $conn->query($query);

    $employees = [];

    while ($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }

    echo json_encode($employees);

    $conn->close();

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Error: " . $e->getMessage()]);
}
?>
