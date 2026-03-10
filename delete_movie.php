<?php
require_once 'db_config.php';

header('Content-Type: application/json');
$response = array('success' => false, 'message' => '');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    // Get movie info first
    $sql_get = "SELECT * FROM movies WHERE id = $id";
    $result = $conn->query($sql_get);
    
    if ($result->num_rows > 0) {
        $movie = $result->fetch_assoc();
        
        // Delete files
        if (file_exists($movie['file_path'])) {
            unlink($movie['file_path']);
        }
        if ($movie['thumbnail'] && file_exists($movie['thumbnail'])) {
            unlink($movie['thumbnail']);
        }
        
        // Delete from database
        $sql_delete = "DELETE FROM movies WHERE id = $id";
        if ($conn->query($sql_delete) === TRUE) {
            $response['success'] = true;
            $response['message'] = 'Movie deleted successfully!';
        } else {
            $response['message'] = 'Database error: ' . $conn->error;
        }
    } else {
        $response['message'] = 'Movie not found!';
    }
} else {
    $response['message'] = 'Invalid request!';
}

echo json_encode($response);
$conn->close();
