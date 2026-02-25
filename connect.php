<?php
$servername = "localhost"; // Your database server (usually "localhost")
$username   = "root";      
$password   = "";        
$dbname     = "zawadi"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("<p>❌ Connection failed: " . $conn->connect_error . "</p>");
}
?>
