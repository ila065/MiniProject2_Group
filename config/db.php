<?php
// connect to database
$conn = new mysqli("localhost", "root", "", "pcrs");

// check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// start session for user login
session_start();
?>
