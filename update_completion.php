<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "User not authenticated"]);
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "smartschedulemagger");
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$subtask_id = isset($data['id']) ? intval($data['id']) : null;
$is_completed = isset($data['is_completed']) ? (bool)$data['is_completed'] : null;

if ($subtask_id === null || $is_completed === null) {
    http_response_code(400);
    echo json_encode(["error" => "Subtask ID and is_completed required"]);
    exit;
}

$is_completed_int = $is_completed ? 1 : 0;

$stmt = $mysqli->prepare("UPDATE subtasks SET is_completed = ? WHERE id = ?");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(["error" => "Failed to prepare statement"]);
    exit;
}

$stmt->bind_param("ii", $is_completed_int, $subtask_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Failed to update subtask"]);
}

$stmt->close();
$mysqli->close();
