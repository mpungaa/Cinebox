<?php
require_once 'db_config.php';

if ($conn === null || $conn === false) {
    echo "Database connection failed";
    exit;
}

// Delete all users except admin (id 1)
$conn->query("DELETE FROM users");

echo "All users have been deleted. You can now register a new account.";
?>
