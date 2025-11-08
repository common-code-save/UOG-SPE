<?php
$servername = "localhost"; 
$username   = "root";      // default in XAMPP/WAMP
$password   = "";          // default empty
$dbname     = "student_union"; // database name

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {

} else {
    echo "Error creating database: " . $conn->error;
}

// Select database
$conn->select_db($dbname);
?>
