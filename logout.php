<?php
// Include the constants file to access SITEURL
include('config/constants.php');

// Start the session
session_start();

// Unset all session variables
$_SESSION['user'] = ""; // Optionally clear the username
session_unset(); // Unset all session variables
session_destroy(); // Destroy the session

// Redirect to home page
header("location: " . SITEURL); // Use the defined constant
exit(); // Always call exit after header redirection
?>
