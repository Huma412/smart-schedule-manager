<?php
require 'config.php'; // your DB connection

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id'])) {
    $taskId = intval($data['id']);

    // Delete subtasks first (assuming FK constraint)
    $stmt1 = $conn->prepare("DELETE FROM subtasks WHERE task_id = ?");
    $stmt1->bind_param("i", $taskId);
    $stmt1->execute();

    // Delete the main task
    $stmt2 = $conn->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt2->bind_param("i", $taskId);
    $stmt2->execute();

    echo json_encode(["success" => true]);
} else {
    http_response_code(400);
    echo json_encode(["error" => "Invalid ID"]);
}
?>
