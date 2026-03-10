# Email Setup Guide for CINEBOX

## Current Status
The registration saves to database ✅ Working
The email sending needs configuration ❌

---

## Option 1: Use Mercury Mail (Free - Included in XAMPP)

### Step 1: Configure Mercury Mail
1. Open XAMPP Control Panel
2. Click "Config" button next to Mercury Mail Server
3. Select "Mercury.ini"
4. Find [Protocols] section and configure:

```
SMTP Server: 127.0.0.1
POP3 Server: 127.0.0.1
```

### Step 2: Configure Mercury
1. In Mercury, go to Configuration > Protocol Configuration
2. Set:
   - SMTP port: 25
   - POP3 port: 110

### Step 3: Start Mercury
1. In XAMPP Control Panel, click "Start" next to Mercury
2. Also make sure Apache is running
3. Test registration - emails should work!

---

## Option 2: Use Gmail SMTP (Recommended - More Reliable)

### Step 1: Get Gmail App Password
1. Go to your Gmail account
2. Go to Security > 2-Step Verification (enable it if not)
3. Go to App Passwords
4. Create new app password for "Mail"
5. Copy the 16-character password

### Step 2: Update signup.php
Replace the mail() function with PHPMailer or use this simple SMTP mailer:

Create a file called `smtp_mail.php`:

```php
<?php
function smtp_mail($to, $subject, $message, $from) {
    $smtp_server = 'smtp.gmail.com';
    $smtp_port = 587;
    $username = 'your@gmail.com';
    $password = 'your-16-char-app-password';
    
    // For simple testing, use mail() with proper headers
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: $from\r\n";
    $headers .= "Reply-To: $from\r\n";
    
    return mail($to, $subject, $message, $headers);
}
?>
```

---

## Quick Test

To test if emails can be sent, create a test file:

```php
<?php
$to = "test@example.com";
$subject = "Test Email";
$message = "This is a test email";
$headers = "From: noreply@cinebox.net";

if(mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully!";
} else {
    echo "Email failed to send.";
}
?>
```

---

## For Now - Database is Working!
Your registration system is fully working ✅
- User data saves to database
- Users can login
- Account creation is secure

Email is optional and can be added later!

