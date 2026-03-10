<?php
require_once 'db_config.php';

if ($conn === null || $conn === false) {
    die("Database connection failed");
}

// Sample movies to add
$movies = [
    ['title' => 'The Great Adventure', 'description' => 'An exciting adventure movie', 'category' => 'action', 'thumbnail' => 'https://via.placeholder.com/200x300?text=Action+Movie'],
    ['title' => 'Love in Paris', 'description' => 'A romantic story', 'category' => 'romance', 'thumbnail' => 'https://via.placeholder.com/200x300?text=Romance+Movie'],
    ['title' => 'Space Warriors', 'description' => 'Sci-fi adventure in space', 'category' => 'sci-fi', 'thumbnail' => 'https://via.placeholder.com/200x300?text=SciFi+Movie'],
    ['title' => 'Funny Business', 'description' => 'A hilarious comedy', 'category' => 'comedy', 'thumbnail' => 'https://via.placeholder.com/200x300?text=Comedy+Movie'],
    ['title' => 'Ghost House', 'description' => 'A scary horror movie', 'category' => 'horror', 'thumbnail' => 'https://via.placeholder.com/200x300?text=Horror+Movie'],
    ['title' => 'Cartoon World', 'description' => 'Fun for kids', 'category' => 'animation', 'thumbnail' => 'https://via.placeholder.com/200x300?text=Cartoon'],
    ['title' => 'Season 1 Episode 1', 'description' => 'First episode of the series', 'category' => 'season', 'thumbnail' => 'https://via.placeholder.com/200x300?text=Season'],
    ['title' => 'Bollywood Dream', 'description' => 'Indian blockbuster', 'category' => 'indian', 'thumbnail' => 'https://via.placeholder.com/200x300?text=Indian+Movie'],
];

$count = 0;
foreach ($movies as $movie) {
    $stmt = $conn->prepare("INSERT INTO movies (title, description, file_path, thumbnail, category) VALUES (?, ?, ?, ?, ?)");
    $file_path = 'movies/' . strtolower(str_replace(' ', '_', $movie['title'])) . '.mp4';
    $stmt->bind_param('sssss', $movie['title'], $movie['description'], $file_path, $movie['thumbnail'], $movie['category']);
    
    if ($stmt->execute()) {
        $count++;
    }
    $stmt->close();
}

echo "Added $count sample movies to the database!";
echo "<br><a href='index.html'>Go to Homepage</a>";

$conn->close();

