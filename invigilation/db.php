<?php
// Database connection details
$servername = "localhost";
$username = "if0_38248793";
$password = "";
$dbname = "f0_38248793_exam_invigilation";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>