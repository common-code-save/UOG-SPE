<?php
require "config.php"; // should contain $conn = new mysqli(...);

// USERS table
/*$sql = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    department VARCHAR(100),
    year_of_study INT,
    role ENUM('student','candidate','admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!$conn->query($sql)) { die("Error creating users table: " . $conn->error); }

// ELECTIONS table
$sql = "CREATE TABLE IF NOT EXISTS elections (
    election_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    status ENUM('upcoming','ongoing','closed') DEFAULT 'upcoming'
)";
if (!$conn->query($sql)) { die("Error creating elections table: " . $conn->error); }

// POSITIONS table
$sql = "CREATE TABLE IF NOT EXISTS positions (
    position_id INT AUTO_INCREMENT PRIMARY KEY,
    election_id INT NOT NULL,
    position_name VARCHAR(100) NOT NULL,
    max_candidates INT DEFAULT 1,
    FOREIGN KEY (election_id) REFERENCES elections(election_id) ON DELETE CASCADE
)";
if (!$conn->query($sql)) { die("Error creating positions table: " . $conn->error); }

// CANDIDATES table
$sql = "CREATE TABLE IF NOT EXISTS candidates (
    candidate_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    position_id INT NOT NULL,
    manifesto TEXT,
    photo VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (position_id) REFERENCES positions(position_id) ON DELETE CASCADE
)";
if (!$conn->query($sql)) { die("Error creating candidates table: " . $conn->error); }

// VOTES table
$sql = "CREATE TABLE IF NOT EXISTS votes (
    vote_id INT AUTO_INCREMENT PRIMARY KEY,
    election_id INT NOT NULL,
    voter_id INT NOT NULL,
    candidate_id INT NOT NULL,
    position_id INT NOT NULL,
    vote_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (election_id) REFERENCES elections(election_id) ON DELETE CASCADE,
    FOREIGN KEY (voter_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (candidate_id) REFERENCES candidates(candidate_id) ON DELETE CASCADE,
    FOREIGN KEY (position_id) REFERENCES positions(position_id) ON DELETE CASCADE,
    UNIQUE (voter_id, position_id) -- one vote per student per position
)";
if (!$conn->query($sql)) { die("Error creating votes table: " . $conn->error); }

// ADMINS table
$sql = "CREATE TABLE IF NOT EXISTS admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    privilege_level ENUM('superadmin','moderator') DEFAULT 'moderator',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
)";
$sql="CREATE TABLE candidates (
    candidate_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    position_id INT NOT NULL,
    manifesto TEXT,
    photo VARCHAR(255),
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (position_id) REFERENCES positions(position_id) ON DELETE CASCADE
)";*/
$sql="CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    location VARCHAR(150),
    image VARCHAR(255)
)";


if (!$conn->query($sql)) { die("Error creating admins table: " . $conn->error); }

echo "✅ All tables created successfully!";
$conn->close();
?>
