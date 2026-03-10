<?php
require_once 'db_config.php';

$sql = "ALTER TABLE users ADD COLUMN IF NOT EXISTS google_id VARCHAR(255) NULL";

if ($conn->query($sql) === TRUE) {
    echo "Google ID column added successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>
