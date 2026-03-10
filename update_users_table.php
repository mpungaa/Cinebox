<?php
require_once 'db_config.php';
header('Content-Type: text/plain');

// Add reset_token and reset_expires columns if they don't exist
$sql = "ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token VARCHAR(255) NULL,
ADD COLUMN IF NOT EXISTS reset_expires DATETIME NULL";

if ($conn->query($sql) === TRUE) {
    echo "Users table updated successfully.";
} else {
    echo "Error updating table: " . $conn->error;
}
?>

