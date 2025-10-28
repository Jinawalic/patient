<?php
// Database configuration
$host     = 'localhost';   // or '127.0.0.1'
$username = 'root';        // change if you're not using XAMPP/WAMP/LAMP default
$password = '';            // your MySQL password, often empty for local servers
$dbname   = 'pris';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
