<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "bloodbank";


// Create connection
$conn = new mysqli("localhost", "root", "", "bloodbank", 3307);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>