<?php
require_once 'db_config.php';
header('Content-Type: application/json');

if ($conn === null || $conn === false) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$result = $conn->query("SELECT id, username, email, created_at FROM users ORDER BY id DESC LIMIT 10");

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode(['success' => true, 'users' => $users, 'count' => count($users)]);
?>

