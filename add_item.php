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

// Parse JSON
$data = json_decode(file_get_contents("php://input"), true);
$title = $data['title'] ?? '';
$due_date = $data['due_date'] ?? null;  
$priority = ucfirst(strtolower($data['priority'] ?? 'Medium'));
$subtasks = $data['subtasks'] ?? [];

if (empty($title)) {
    http_response_code(400);
    echo json_encode(["error" => "Title is required"]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Insert task
$stmt = $mysqli->prepare("INSERT INTO tasks (user_id, title, due_date, priority) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $user_id, $title, $due_date, $priority);
$stmt->execute();
$task_id = $stmt->insert_id;

// Insert subtasks
$sub_stmt = $mysqli->prepare("INSERT INTO subtasks (task_id, title, sequence_order, is_completed) VALUES (?, ?, ?, ?)");
foreach ($subtasks as $index => $subtask) {
    $subtask_title = $subtask['title'] ?? '';
    $is_completed = $subtask['is_completed'] ?? 0;
    $sub_stmt->bind_param("isii", $task_id, $subtask_title, $index, $is_completed);
    $sub_stmt->execute();
}

echo json_encode(["success" => true]);
