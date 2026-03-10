<?php
require_once 'db_config.php';
session_start();

$token = $_GET['token'] ?? '';
$message = '';
$error = '';

// Verify token
if (empty($token)) {
    $error = 'Invalid reset link';
} else {
    $stmt = $conn->prepare("SELECT id, username FROM users WHERE reset_token = ? AND reset_expires > NOW()");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $error = 'Invalid or expired reset link';
    } else {
        $user = $result->fetch_assoc();
    }
}

// Handle password reset
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reset') {
    $token = $_POST['token'] ?? '';
    $new_password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (strlen($new_password) < 8) {
        $error = 'Password must be at least 8 characters';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Update password
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET password_hash = ?, reset_token = NULL, reset_expires = NULL WHERE reset_token = ?");
        $update->bind_param('ss', $hash, $token);
        
        if ($update->execute()) {
            $message = 'Password reset successful! <a href="index_new.html">Click here to login</a>';
        } else {
            $error = 'Error resetting password';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - CINEBOX</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: #04121a;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .reset-container {
            background: #1a1a1a;
            padding: 40px;
            border-radius: 15px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        
        .logo {
            font-size: 32px;
            font-weight: bold;
            color: #e60830;
            margin-bottom: 30px;
        }
        
        h2 {
            color: #fff;
            margin-bottom: 15px;
        }
        
        p {
            color: #aaa;
            margin-bottom: 25px;
            font-size: 14px;
        }
        
        .input-field {
            width: 100%;
            padding: 15px;
            background: #2a2a2a;
            border: 1px solid #333;
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .input-field:focus {
            outline: none;
            border-color: #e60830;
        }
        
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: #e60830;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .submit-btn:hover {
            background: #cc0628;
        }
        
        .submit-btn:disabled {
            background: #666;
            cursor: not-allowed;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .message.success {
            background: rgba(0, 255, 0, 0.1);
            color: #0f0;
            border: 1px solid #0f0;
        }
        
        .message.success a {
            color: #0f0;
        }
        
        .message.error {
            background: rgba(255, 0, 0, 0.1);
            color: #f00;
            border: 1px solid #f00;
        }
        
        .back-link {
            display: block;
            margin-top: 20px;
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
        }
        
        .back-link:hover {
            color: #e60830;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="logo">CINEBOX</div>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
            <a href="forgot_password.php" class="back-link">← Request new reset link</a>
        <?php elseif ($message): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php else: ?>
            <h2>Create New Password</h2>
            <p>Hello <strong><?php echo htmlspecialchars($user['username']); ?></strong>! Enter your new password below.</p>
            
            <form method="POST">
                <input type="hidden" name="action" value="reset">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                
                <input type="password" name="password" class="input-field" placeholder="New Password" required minlength="8">
                <input type="password" name="confirm_password" class="input-field" placeholder="Confirm New Password" required minlength="8">
                
                <button type="submit" class="submit-btn">Reset Password</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
