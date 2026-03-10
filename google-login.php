<?php
// Google OAuth Login Handler
session_start();
require_once 'db_config.php';

// Check database connection
if ($conn === null || $conn === false) {
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Database Error - CINEBOX</title>
        <style>
            body { font-family: Arial, sans-serif; background: #04121a; color: #fff; padding: 40px; text-align: center; }
            .error-box { background: #1a1a1a; padding: 30px; border-radius: 15px; max-width: 400px; margin: 0 auto; }
            h2 { color: #e60830; }
            a { color: #e60830; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class="error-box">
            <h2>⚠️ Database Connection Error</h2>
            <p>Unable to connect to the database.</p>
            <p>Please contact the administrator or try again later.</p>
            <p><a href="index.html">← Back to Home</a></p>
        </div>
    </body>
    </html>';
    exit;
}

// CONFIGURATION - Replace with your Google OAuth credentials
// Get these from: https://console.cloud.google.com/
$client_id = 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com';
$client_secret = 'YOUR_GOOGLE_CLIENT_SECRET';
$redirect_uri = 'http://localhost/cinebox.net/google-login.php';

// Check if credentials are set (not placeholders) - be more explicit
$is_placeholder = (strpos($client_id, 'YOUR_') !== false) || (strpos($client_secret, 'YOUR_') !== false);

if ($is_placeholder) {
    http_response_code(200);
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Setup Google Login - CINEBOX</title>
        <style>
            body { font-family: Arial, sans-serif; background: #04121a; color: #fff; padding: 40px; text-align: center; }
            .setup-box { background: #1a1a1a; padding: 30px; border-radius: 15px; max-width: 500px; margin: 0 auto; }
            h2 { color: #e60830; margin-bottom: 20px; }
            .step { text-align: left; margin: 15px 0; padding: 15px; background: #2a2a2a; border-radius: 8px; }
            code { background: #333; padding: 3px 8px; border-radius: 4px; font-size: 14px; }
            a { color: #e60830; text-decoration: none; }
            a:hover { text-decoration: underline; }
            .note { background: #1a3a2a; padding: 15px; border-radius: 8px; margin: 20px 0; border: 1px solid #0f0; }
        </style>
    </head>
    <body>
        <div class="setup-box">
            <h2>⚠️ Google Login Not Configured</h2>
            <div class="note">
                <strong>📝 Note:</strong> Google OAuth requires credentials. Without them, the button will show this message.
            </div>
            
            <div class="step">
                <strong>Step 1:</strong> Go to <a href="https://console.cloud.google.com/" target="_blank">Google Cloud Console</a> and sign in
            </div>
            <div class="step">
                <strong>Step 2:</strong> Create a new project
            </div>
            <div class="step">
                <strong>Step 3:</strong> Go to "APIs & Services" → "OAuth consent screen" and configure
            </div>
            <div class="step">
                <strong>Step 4:</strong> Go to "Credentials" → "Create credentials" → "OAuth client ID"
            </div>
            <div class="step">
                <strong>Step 5:</strong> Set Application type to "Web application" and add your redirect URI
            </div>
            <div class="step">
                <strong>Step 6:</strong> Copy the Client ID and Client Secret, then edit <code>google-login.php</code>
            </div>
            
            <p style="margin-top: 25px;"><a href="index_new.html">← Back to Home</a></p>
        </div>
    </body>
    </html>';
    exit;
}

$error = $_GET['error'] ?? '';
$code = $_GET['code'] ?? '';
$state = $_GET['state'] ?? '';

// Check for errors
if ($error) {
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Google Login Error - CINEBOX</title>
        <style>
            body { font-family: Arial, sans-serif; background: #04121a; color: #fff; padding: 40px; text-align: center; }
            .error-box { background: #1a1a1a; padding: 30px; border-radius: 15px; max-width: 400px; margin: 0 auto; }
            h2 { color: #e60830; }
            a { color: #e60830; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class="error-box">
            <h2>⚠️ Google Login Error</h2>
            <p>Error: ' . htmlspecialchars($error) . '</p>
            <p>To use Google Login, you need to set up OAuth credentials in google-login.php</p>
            <p><a href="index.html">← Back to Home</a></p>
        </div>
    </body>
    </html>';
    exit;
}

// If we have a code, exchange it for tokens
if ($code) {
    // Verify state to prevent CSRF
    if (!isset($_SESSION['google_state']) || $state !== $_SESSION['google_state']) {
        echo "<script>alert('Invalid state - please try again'); window.location.href='index.html';</script>";
        exit;
    }
    
    // Exchange code for tokens
    $token_url = 'https://oauth2.googleapis.com/token';
    $token_data = [
        'code' => $code,
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'redirect_uri' => $redirect_uri,
        'grant_type' => 'authorization_code'
    ];
    
    $token_response = http_build_query($token_data);
    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $token_response
        ]
    ]);
    
    $token_result = file_get_contents($token_url, false, $context);
    $token = json_decode($token_result, true);
    
    if (isset($token['access_token'])) {
        // Get user info from Google
        $userinfo_url = 'https://www.googleapis.com/oauth2/v2/userinfo';
        $context = stream_context_create([
            'http' => [
                'header' => "Authorization: Bearer " . $token['access_token']
            ]
        ]);
        
        $userinfo = json_decode(file_get_contents($userinfo_url, false, $context), true);
        
        if (isset($userinfo['email'])) {
            // Check if user exists
            $email = $userinfo['email'];
            $name = $userinfo['name'] ?? 'Google User';
            $google_id = $userinfo['id'];
            
            $stmt = $conn->prepare("SELECT id, username FROM users WHERE email = ?");
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                // User exists, log them in
                $user = $result->fetch_assoc();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['logged_in'] = true;
            } else {
                // Create new user
                $username = strtolower(str_replace(' ', '_', $name)) . '_' . substr($google_id, 0, 5);
                $hash = password_hash($google_id, PASSWORD_DEFAULT);
                
                $ins = $conn->prepare("INSERT INTO users (username, email, password_hash, google_id) VALUES (?, ?, ?, ?)");
                $ins->bind_param('ssss', $username, $email, $hash, $google_id);
                
                if ($ins->execute()) {
                    $_SESSION['user_id'] = $ins->insert_id;
                    $_SESSION['username'] = $username;
                    $_SESSION['logged_in'] = true;
                }
            }
            
            // Redirect to homepage
            echo "<script>window.location.href='index.html';</script>";
            exit;
        }
    }
    
    echo "<script>alert('Failed to get user info from Google'); window.location.href='index.html';</script>";
    exit;
}

// Generate state for CSRF protection
$_SESSION['google_state'] = bin2hex(random_bytes(16));

// Build authorization URL
$auth_url = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
    'client_id' => $client_id,
    'redirect_uri' => $redirect_uri,
    'response_type' => 'code',
    'scope' => 'email profile',
    'state' => $_SESSION['google_state'],
    'access_type' => 'offline',
    'prompt' => 'consent'
]);

// Redirect to Google
header('Location: ' . $auth_url);
exit;
