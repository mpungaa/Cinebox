<?php
require_once 'db_config.php';

header('Content-Type: text/plain');

if ($conn && !$conn->connect_error) {
    echo "SUCCESS: Database connected!";
} else {
    echo "FAILED: " . ($conn ? $conn->connect_error : 'No connection object');
}

