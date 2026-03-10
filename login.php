<?php
// Prevent any output before JSON
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once 'db_config.php';
header('Content-Type: application/json');
session_start();

// Check database connection first
if ($conn === null || $conn === false) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed. Please contact administrator.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$email_or_username = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email_or_username)) {
    echo json_encode(['success' => false, 'message' => 'Username or email is required']);
    exit;
}
if (empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Password is required']);
    exit;
}

// Check if input contains @ - treat as email, otherwise treat as username
if (strpos($email_or_username, '@') !== false) {
    // It's an email
    $stmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param('s', $email_or_username);
} else {
    // It's a username
    $stmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param('s', $email_or_username);
}
$stmt->execute();
$result = $stmt->get_result();
if ($result && $row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password_hash'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        echo json_encode(['success' => true, 'message' => 'Signed in']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Incorrect credentials']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No account found']);
}
$stmt->close();

