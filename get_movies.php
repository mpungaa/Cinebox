<?php
require_once 'db_config.php';

header('Content-Type: application/json');

// Check database connection
if ($conn === null || $conn === false) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT id, title, description, file_path, thumbnail, category FROM movies ORDER BY id DESC";
$result = $conn->query($sql);

$movies = array();

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Use category as genre for compatibility
        $row['genre'] = $row['category'];
        $movies[] = $row;
    }
}

echo json_encode($movies);
$conn->close();

