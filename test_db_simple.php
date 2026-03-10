<?php
require_once 'db_config.php';

if ($conn === null || $conn === false) {
    echo "Database connection FAILED";
    echo "\nError: " . (isset($db_error) ? $db_error : "Unknown");
} else {
    echo "Database connection SUCCESS!";
    
    // Check if users table exists
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result->num_rows > 0) {
        echo "\nUsers table exists.";
    } else {
        echo "\nUsers table does NOT exist!";
    }
}
?>

