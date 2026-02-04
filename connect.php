<?php
// Database credentials
$host = "localhost";
$user = "root";
$password = "root75";
$dbname = "lm";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
