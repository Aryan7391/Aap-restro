<?php

// Check if a session is already active, and start one if it's not.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Create constants to store non-repeating values.
define('SITEURL', 'http://localhost/aaprestro/');
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'food_order');

// Database connection.
$conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD) or die(mysqli_error());
$db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error());

?>
