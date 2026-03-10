<?php
// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
    http_response_code(200);
    exit();
}

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db_config.php';

$response = array('success' => false, 'message' => '');

try {
    if (!$conn || $conn->connect_error) {
        throw new Exception('Database connection failed');
    }

    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        throw new Exception('Invalid request method');
    }

    if (empty($_POST['title'])) {
        throw new Exception('Movie title is required');
    }

    if (empty($_POST['description'])) {
        throw new Exception('Movie description is required');
    }

    if (empty($_POST['category'])) {
        throw new Exception('Category is required');
    }

    if (empty($_POST['movie_url'])) {
        throw new Exception('Movie URL is required');
    }

    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $category = $conn->real_escape_string($_POST['category']);
    $movie_url = $conn->real_escape_string($_POST['movie_url']);

    // Create thumbnails directory if not exists
    if (!is_dir('uploads')) mkdir('uploads', 0755, true);
    if (!is_dir('uploads/thumbnails')) mkdir('uploads/thumbnails', 0755, true);

    // Handle thumbnail upload
    $thumbnail_path = '';
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        $allowed_thumb_ext = array('jpg', 'jpeg', 'png', 'gif');
        $thumb_ext = strtolower(pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION));

        if (!in_array($thumb_ext, $allowed_thumb_ext)) {
            throw new Exception('Invalid thumbnail format. Allowed: JPG, PNG, GIF');
        }

        $thumbnail_filename = uniqid('thumb_') . '.' . $thumb_ext;
        $thumbnail_path = 'uploads/thumbnails/' . $thumbnail_filename;

        if (!move_uploaded_file($_FILES['thumbnail']['tmp_name'], $thumbnail_path)) {
            throw new Exception('Failed to upload thumbnail');
        }
    } else {
        throw new Exception('Please select a thumbnail image');
    }

    // Save movie URL as file_path in database
    $sql = "INSERT INTO movies (title, description, file_path, thumbnail, category) 
            VALUES ('$title', '$description', '$movie_url', '$thumbnail_path', '$category')";

    if ($conn->query($sql) === TRUE) {
        $response['success'] = true;
        $response['message'] = '✓ Movie uploaded successfully! Redirecting...';
    } else {
        if ($thumbnail_path && file_exists($thumbnail_path)) {
            @unlink($thumbnail_path);
        }
        throw new Exception('Database error: ' . $conn->error);
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
exit();

