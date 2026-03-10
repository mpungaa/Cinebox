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

$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email']);
    exit;
}
if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
    exit;
}
if (strlen($username) < 3) {
    echo json_encode(['success' => false, 'message' => 'Username must be at least 3 characters']);
    exit;
}

// Check existing user
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}
$stmt->bind_param('ss', $email, $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email or username already in use']);
    $stmt->close();
    exit;
}
$stmt->close();

// Insert user
$hash = password_hash($password, PASSWORD_DEFAULT);
$ins = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
if (!$ins) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}
$ins->bind_param('sss', $username, $email, $hash);
if ($ins->execute()) {
    $_SESSION['user_id'] = $ins->insert_id;
    $_SESSION['username'] = $username;
    
    // Send confirmation email
    $to = $email;
    $subject = "Welcome to CINEBOX - Registration Successful!";
    $message = "
    <html>
    <head>
        <title>Welcome to CINEBOX</title>
    </head>
    <body style='font-family: Arial, sans-serif; background-color: #04121a; color: #ffffff; padding: 20px;'>
        <div style='max-width: 600px; margin: 0 auto; background: #1a1a1a; border-radius: 15px; padding: 30px;'>
            <h2 style='color: #e60830; text-align: center;'>Welcome to CINEBOX!</h2>
            <p>Hello <strong>$username</strong>,</p>
            <p>Thank you for registering with CINEBOX! Your account has been successfully created.</p>
            <div style='background: #2a2a2a; padding: 15px; border-radius: 10px; margin: 20px 0;'>
                <p style='margin: 5px 0;'><strong>Username:</strong> $username</p>
                <p style='margin: 5px 0;'><strong>Email:</strong> $email</p>
            </div>
            <p>You can now browse and download movies from our collection.</p>
            <p style='text-align: center; margin-top: 30px;'>
                <a href='http://localhost/cinebox.net/index.html' style='background: #e60830; color: #fff; padding: 12px 30px; text-decoration: none; border-radius: 25px;'>Start Watching</a>
            </p>
            <p style='margin-top: 30px; font-size: 12px; color: #888;'>
                If you did not create this account, please ignore this email.
            </p>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\nFrom: CINEBOX <noreply@cinebox.net>\r\n";
    
    // Try to send email (will work if mail server is configured)
    @mail($to, $subject, $message, $headers);
    
    echo json_encode(['success' => true, 'message' => 'Account created! Please login.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Could not create account: ' . $ins->error]);
}
$ins->close();
ob_end_flush();

