<?php
require_once 'db_config.php';
header('Content-Type: application/json');
session_start();

$action = $_GET['action'] ?? 'form';

if ($action === 'reset') {
    $email = $_POST['email'] ?? '';
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email']);
        exit;
    }
    
    // Check if user exists
    $stmt = $conn->prepare("SELECT id, username FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'No account found with this email']);
        exit;
    }
    
    $user = $result->fetch_assoc();
    
    // Generate reset token
    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
    
    // Save token to database
    $update = $conn->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
    $update->bind_param('ssi', $token, $expires, $user['id']);
    $update->execute();
    
    // Send reset email
    $reset_link = "http://localhost/cinebox.net/reset_password.php?token=" . $token;
    
    $to = $email;
    $subject = "CINEBOX - Password Reset";
    $message = "
    <html>
    <head>
        <title>Password Reset - CINEBOX</title>
    </head>
    <body style='font-family: Arial, sans-serif; background-color: #04121a; color: #ffffff; padding: 20px;'>
        <div style='max-width: 600px; margin: 0 auto; background: #1a1a1a; border-radius: 15px; padding: 30px;'>
            <h2 style='color: #e60830; text-align: center;'>CINEBOX Password Reset</h2>
            <p>Hello <strong>{$user['username']}</strong>,</p>
            <p>You requested to reset your password. Click the button below to create a new password:</p>
            <p style='text-align: center; margin: 30px 0;'>
                <a href='$reset_link' style='background: #e60830; color: #fff; padding: 15px 30px; text-decoration: none; border-radius: 25px; display: inline-block;'>Reset Password</a>
            </p>
            <p>Or copy this link: <br><small>$reset_link</small></p>
            <p style='color: #888; font-size: 12px;'>This link expires in 1 hour.</p>
            <hr style='border-color: #333;'>
            <p style='color: #888; font-size: 12px;'>If you didn't request this, please ignore this email.</p>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\nFrom: CINEBOX <noreply@cinebox.net>\r\n";
    
    $sent = @mail($to, $subject, $message, $headers);
    
    echo json_encode(['success' => true, 'message' => 'Password reset link sent to your email!']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - CINEBOX</title>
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
        
        .forgot-container {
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
        
        .message.error {
            background: rgba(255, 0, 0, 0.1);
            color: #f00;
            border: 1px solid #f00;
        }
        
        .loading {
            color: #aaa;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="forgot-container">
        <div class="logo">CINEBOX</div>
        <h2>Forgot Password?</h2>
        <p>Enter your email address and we'll send you a link to reset your password.</p>
        
        <div id="message"></div>
        
        <form id="forgot-form">
            <input type="email" id="email" class="input-field" placeholder="Enter your email" required>
            <button type="submit" class="submit-btn" id="submit-btn">Send Reset Link</button>
        </form>
        
        <a href="index_new.html" class="back-link">← Back to Login</a>
    </div>

    <script>
        document.getElementById('forgot-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            var email = document.getElementById('email').value;
            var btn = document.getElementById('submit-btn');
            var messageDiv = document.getElementById('message');
            
            btn.disabled = true;
            btn.textContent = 'Sending...';
            messageDiv.innerHTML = '';
            
            var formData = new FormData();
            formData.append('email', email);
            
            fetch('forgot_password.php?action=reset', {
                method: 'POST',
                body: formData
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                messageDiv.innerHTML = '<div class="message ' + (data.success ? 'success' : 'error') + '">' + data.message + '</div>';
                
                if (data.success) {
                    document.getElementById('email').value = '';
                }
            })
            .catch(function(error) {
                messageDiv.innerHTML = '<div class="message error">Error sending request. Please try again.</div>';
            })
            .finally(function() {
                btn.disabled = false;
                btn.textContent = 'Send Reset Link';
            });
        });
    </script>
</body>
</html>
