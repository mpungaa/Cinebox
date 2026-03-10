<?php
require_once 'db_config.php';

if ($conn && !$conn->connect_error) {
    echo "Database connected OK";
} else {
    echo "Database connection FAILED: " . ($conn ? $conn->connect_error : 'null connection');
}
