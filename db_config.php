<?php
// Prevent any output before JSON
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'cinebox';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection and handle failure properly
$db_error = null;
if ($conn->connect_error) {
    $db_error = $conn->connect_error;
    $conn = null;
    error_log("Database connection failed: " . $db_error);
}

// Set charset to UTF-8
if ($conn && !$conn->connect_error) {
    $conn->set_charset("utf8");
}

// Helper function to check database connection
function check_db_connection() {
    global $conn, $db_error;
    if ($conn === null || $conn === false) {
        return ['success' => false, 'error' => $db_error ?: 'Database not configured'];
    }
    return ['success' => true, 'conn' => $conn];
}

