<?php
require_once 'db_config.php';
header('Content-Type: text/html');
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Users - CINEBOX Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background: #04121a; color: #fff; padding: 20px; }
        h2 { color: #e60830; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; }
        th, td { border: 1px solid #444; padding: 10px; text-align: left; }
        th { background: #1a1a1a; }
        tr:nth-child(even) { background: #1a1a1a; }
        .success { color: #0f0; }
        .error { color: #f00; }
        a { color: #e60830; }
    </style>
</head>
<body>
    <h2>👥 Registered Users in CINEBOX</h2>
    
    <?php
    if ($conn === null || $conn === false) {
        echo '<p class="error">❌ Database connection failed!</p>';
        exit;
    }
    
    echo '<p class="success">✓ Database connected successfully</p>';
    
    // Get all users
    $result = $conn->query("SELECT id, username, email, created_at FROM users ORDER BY id DESC");
    
    if ($result && $result->num_rows > 0) {
        echo '<p>Total users: ' . $result->num_rows . '</p>';
        echo '<table>';
        echo '<tr><th>ID</th><th>Username</th><th>Email</th><th>Created At</th></tr>';
        
        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['id']) . '</td>';
            echo '<td>' . htmlspecialchars($row['username']) . '</td>';
            echo '<td>' . htmlspecialchars($row['email']) . '</td>';
            echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
    } else {
        echo '<p>No users found in the database.</p>';
    }
    ?>
    
    <p><a href="index.html">← Back to Home</a></p>
</body>
</html>

