<?php
header('Content-Type: application/json');


$host = 'localhost';
$dbname = 'smartschedulemagger';   
$user = 'root';                  
$pass = '';                     


try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'DB connection failed: ' . $e->getMessage()]);
    exit;
}


$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$dob = $_POST['dob'] ?? '';
$password = $_POST['password'] ?? '';


if (!$first_name || !$last_name || !$username || !$dob || !$password) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}


$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Username already taken.']);
    exit;
}


$password_hash = password_hash($password, PASSWORD_DEFAULT);


$stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, username, dob, password_hash, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
try {
    $stmt->execute([$first_name, $last_name, $username, $dob, $password_hash]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Signup failed: ' . $e->getMessage()]);
}

?>