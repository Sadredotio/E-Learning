<?php
// Load environment variables
// $db_host = "localhost";
// $db_user = "root";
// $db_password = "";
// $db_name = "lms_db";
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_password = getenv('DB_PASSWORD') ?: '';
$db_name = getenv('DB_NAME') ?: 'lms_db';

// Creating connection
$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

// Check connection
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // echo "connected";
}



?>
