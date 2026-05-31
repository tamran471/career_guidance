<?php
// Copy this file to config.php and fill in your local database credentials.
$host = 'localhost';
$username = 'root';
$password = 'your_database_password';
$database = 'career_guidance';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
?>
