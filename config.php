<?php
// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'Pavi2003';
$db_name = 'darko';

// Create connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to utf8mb4
mysqli_set_charset($conn, "utf8mb4");

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?> 