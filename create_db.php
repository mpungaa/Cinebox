<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';

// Connect without database first
$conn = new mysqli($db_host, $db_user, $db_pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS cinebox";
if ($conn->query($sql) === TRUE) {
    echo "✓ Database 'cinebox' created or already exists!<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select the database
$conn->select_db('cinebox');

// Create movies table
$sql2 = "CREATE TABLE IF NOT EXISTS movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(500) NOT NULL,
    thumbnail VARCHAR(255),
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql2) === TRUE) {
    echo "✓ Movies table created successfully!";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();

