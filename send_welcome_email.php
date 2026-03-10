<?php
/**
 * PHPMailer Gmail SMTP Configuration
 * This file handles sending welcome emails using Gmail SMTP
 */

function sendWelcomeEmail($to, $username, $email) {
    // Gmail SMTP settings
    $smtpHost = 'smtp.gmail.com';
    $smtpPort = 587;
    $smtpUsername = 'your-email@gmail.com'; // Replace with your Gmail
    $smtpPassword = 'your-app-password';    // Replace with your App Password
    
    // Email content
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
    
    // Use PHP mail() function (simpler, works with local mail server)
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: CINEBOX <noreply@cinebox.net>\r\n";
    $headers .= "Reply-To: noreply@cinebox.net\r\n";
    
    // Try to send email
    $result = mail($to, $subject, $message, $headers);
    
    return $result;
}
?>

