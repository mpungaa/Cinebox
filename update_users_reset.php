<?php
require_once 'db_config.php';

$sql = "ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token VARCHAR(255) NULL";
$conn->query($sql);

$sql2 = "ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_expires DATETIME NULL";
$conn->query($sql2);

echo "Reset password columns added successfully!";
?>
