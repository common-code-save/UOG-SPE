<?php
require 'config.php';

// Sample admin details
$studid = "gur/02575/15";
$name   = "tamiru";
$email  = "tametare@gmail.com";
$pass   = "admin123";
$dep    = "it";
$year   = "4th";
$role   = "admin";

// Hash password securely
$hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

// Prepare statement
$sql = $conn->prepare("
    INSERT INTO users 
    (student_id, full_name, email, password_hash, department, year_of_study, role) 
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$sql->bind_param("sssssss", $studid, $name, $email, $hashed_pass, $dep, $year, $role);

if ($sql->execute()) {
    echo "✅ Admin registered successfully!";
} else {
    echo "❌ Error: " . $sql->error;
}

// Close connections
$sql->close();
$conn->close();
?>
