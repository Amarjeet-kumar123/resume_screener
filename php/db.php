<?php
$servername = "localhost";
$username = "root"; // XAMPP default
$password = "";     // XAMPP default blank
$dbname = "resume_screener";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
