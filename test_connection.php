<?php
// Test database connection
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'cinebox'; // Change this to your database name

echo "<h2>Testing Database Connection...</h2>";

// Connect to MySQL server first (without database)
$conn_test = new mysqli($db_host, $db_user, $db_pass);

if ($conn_test->connect_error) {
    echo "<p style='color: red;'><strong>✗ MySQL Connection Failed:</strong> " . $conn_test->connect_error . "</p>";
    die();
} else {
    echo "<p style='color: green;'><strong>✓ MySQL Connected</strong></p>";
}

// Try to select database
if (!$conn_test->select_db($db_name)) {
    echo "<p style='color: red;'><strong>✗ Database Not Found:</strong> " . $db_name . "</p>";
    echo "<p>Available databases:</p>";
    
    $result = $conn_test->query("SHOW DATABASES");
    echo "<ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . $row['Database'] . "</li>";
    }
    echo "</ul>";
    echo "<p><strong>Update db_config.php with the correct database name</strong></p>";
    die();
}

echo "<p style='color: green;'><strong>✓ Database Selected: " . $db_name . "</strong></p>";

// Check if movies table exists
$result = $conn_test->query("SHOW TABLES LIKE 'movies'");

if ($result->num_rows == 0) {
    echo "<p style='color: orange;'><strong>⚠ Movies Table Not Found</strong></p>";
    echo "<p>Creating table...</p>";
    
    $create_table = "CREATE TABLE movies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        file_path VARCHAR(500) NOT NULL,
        thumbnail VARCHAR(500),
        category VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn_test->query($create_table) === TRUE) {
        echo "<p style='color: green;'><strong>✓ Movies Table Created Successfully!</strong></p>";
    } else {
        echo "<p style='color: red;'><strong>✗ Error creating table:</strong> " . $conn_test->error . "</p>";
    }
} else {
    echo "<p style='color: green;'><strong>✓ Movies Table Found</strong></p>";
    
    // Check table structure
    $result = $conn_test->query("DESCRIBE movies");
    echo "<p>Table structure:</p>";
    echo "<ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . $row['Field'] . " - " . $row['Type'] . "</li>";
    }
    echo "</ul>";
}

$conn_test->close();
echo "<p><strong>✓ All tests passed! You can now upload movies.</strong></p>";
echo "<p><a href='upload_movie.html'>Go to Upload Page</a></p>";
?>
