<?php
require_once 'db_config.php';

echo "Checking database...<br>";

if (!$conn || $conn->connect_error) {
    echo "Database connection failed: " . $conn->connect_error;
    exit;
}

echo "Connected successfully!<br>";

$result = $conn->query("SHOW TABLES");
if ($result) {
    echo "Tables in database:<br>";
    while ($row = $result->fetch_array()) {
        echo "- " . $row[0] . "<br>";
    }
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

