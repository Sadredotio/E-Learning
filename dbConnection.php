<?php
// Database configuration
// This will be provided by your hosting
$db_host = "localhost"; 
$db_user = "root";      
$db_password = "";      
$db_name = "lms_db";

// Creating connection
$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

// Check connection
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");
?>
