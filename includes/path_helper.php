<?php
// Function to get the base URL of the application
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $script_name = dirname($_SERVER['SCRIPT_NAME']);
    return $protocol . '://' . $host . $script_name;
}

// Function to get the absolute path to a file
function getAbsolutePath($relativePath) {
    return getBaseUrl() . '/' . ltrim($relativePath, '/');
}
?> 