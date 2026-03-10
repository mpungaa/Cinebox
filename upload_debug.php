<?php
// Simple debug upload
ob_clean();
header('Content-Type: application/json; charset=utf-8');

error_reporting(E_ALL);
ini_set('display_errors', 0);

$response = array('success' => false, 'message' => '', 'debug' => array());

// Log request
$response['debug']['method'] = $_SERVER['REQUEST_METHOD'];
$response['debug']['post_keys'] = array_keys($_POST);
$response['debug']['files_keys'] = array_keys($_FILES);

try {
    // Check for file uploads
    if (count($_FILES) == 0) {
        throw new Exception('No files uploaded');
    }

    if (!isset($_FILES['movie_file'])) {
        throw new Exception('movie_file not in $_FILES. Available: ' . implode(', ', array_keys($_FILES)));
    }

    if (!isset($_FILES['thumbnail'])) {
        throw new Exception('thumbnail not in $_FILES');
    }

    // Check file errors
    if ($_FILES['movie_file']['error'] != 0) {
        throw new Exception('Movie file error: ' . $_FILES['movie_file']['error']);
    }

    if ($_FILES['thumbnail']['error'] != 0) {
        throw new Exception('Thumbnail error: ' . $_FILES['thumbnail']['error']);
    }

    // Check POST data
    if (empty($_POST['title'])) {
        throw new Exception('Title is empty');
    }

    if (empty($_POST['description'])) {
        throw new Exception('Description is empty');
    }

    if (empty($_POST['category'])) {
        throw new Exception('Category is empty');
    }

    // Create directories
    @mkdir('uploads', 0755, true);
    @mkdir('uploads/movies', 0755, true);
    @mkdir('uploads/thumbnails', 0755, true);

    // Test file moves
    $test_movie = 'uploads/movies/test_' . uniqid() . '.mp4';
    $test_thumb = 'uploads/thumbnails/test_' . uniqid() . '.jpg';

    if (!@move_uploaded_file($_FILES['movie_file']['tmp_name'], $test_movie)) {
        throw new Exception('Failed to move movie file to: ' . $test_movie);
    }

    if (!@move_uploaded_file($_FILES['thumbnail']['tmp_name'], $test_thumb)) {
        @unlink($test_movie);
        throw new Exception('Failed to move thumbnail to: ' . $test_thumb);
    }

    // Clean up
    @unlink($test_movie);
    @unlink($test_thumb);

    $response['success'] = true;
    $response['message'] = 'All checks passed! Files can be uploaded.';

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
exit;
