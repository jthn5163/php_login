<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');

// Create connection
$mysqli = new mysqli('localhost', 'root', '', 'form');

// Check connection
if ($mysqli->connect_error) {
    http_response_code(500);
    die(json_encode(['error' => 'Database connection failed: ' . $mysqli->connect_error]));
}
?>