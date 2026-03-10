<?php
ob_start();
require_once 'db_config.php';
$output = ob_get_clean();

$fp = fopen('test_result.txt', 'w');

if ($conn === null || $conn === false) {
    fwrite($fp, "Database connection FAILED\n");
    fwrite($fp, "Error: " . (isset($db_error) ? $db_error : "Unknown"));
} else {
    fwrite($fp, "Database connection SUCCESS!\n");
    
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result && $result->num_rows > 0) {
        fwrite($fp, "Users table exists.\n");
    } else {
        fwrite($fp, "Users table does NOT exist!\n");
    }
}

fclose($fp);
echo "Done";
?>

