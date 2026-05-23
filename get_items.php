<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "User not authenticated"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$mysqli = new mysqli("localhost", "root", "", "smartschedulemagger");
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed"]);
    exit;
}

$query = "
    SELECT t.id AS task_id, t.title, t.due_date, t.priority,
           s.id AS subtask_id, s.title AS subtask_title, s.is_completed, s.sequence_order
    FROM tasks t
    LEFT JOIN subtasks s ON t.id = s.task_id
    WHERE t.user_id = ?
    ORDER BY t.id, s.sequence_order
";

$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$tasks = [];
while ($row = $result->fetch_assoc()) {
    $id = $row['task_id'];
    if (!isset($tasks[$id])) {
        $tasks[$id] = [
            "id" => $id,
            "title" => $row['title'],
            "dueDate" => $row['due_date'],
            "priority" => strtolower($row['priority']),
            "subtasks" => []
        ];
    }
    if (!empty($row['subtask_id'])) {
        $tasks[$id]['subtasks'][] = [
            "id" => $row['subtask_id'],
            "title" => $row['subtask_title'],
            "isCompleted" => (bool)$row['is_completed']
        ];
    }
}

echo json_encode(array_values($tasks));
