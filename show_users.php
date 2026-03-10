<?php
require_once 'db_config.php';

header('Content-Type: application/json');

if ($conn === null || $conn === false) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$result = $conn->query("SELECT id, username, email, created_at FROM users");

$users = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

echo json_encode(['users' => $users, 'count' => count($users)]);

