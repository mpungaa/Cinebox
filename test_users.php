<?php
require_once 'db_config.php';

$fp = fopen('users_result.txt', 'w');

if ($conn === null || $conn === false) {
    fwrite($fp, "DB Connection Failed\n");
} else {
    fwrite($fp, "DB Connected\n");
    
    $result = $conn->query("SELECT id, username, email, created_at FROM users ORDER BY id DESC LIMIT 10");
    
    if ($result && $result->num_rows > 0) {
        fwrite($fp, "Found " . $result->num_rows . " users\n\n");
        while ($row = $result->fetch_assoc()) {
            fwrite($fp, "ID: " . $row['id'] . "\n");
            fwrite($fp, "Username: " . $row['username'] . "\n");
            fwrite($fp, "Email: " . $row['email'] . "\n");
            fwrite($fp, "Created: " . $row['created_at'] . "\n");
            fwrite($fp, "---\n");
        }
    } else {
        fwrite($fp, "No users found\n");
    }
}

fclose($fp);
echo "Done - check users_result.txt";
?>

