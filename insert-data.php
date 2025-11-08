<?php
require "config.php";

// --- USERS ---
$users = [
    ['STU001', 'Alice Johnson', 'alice@example.com', password_hash('password123', PASSWORD_DEFAULT), 'Computer Science', 2, 'student'],
    ['STU002', 'Bob Smith', 'bob@example.com', password_hash('password123', PASSWORD_DEFAULT), 'Information Technology', 3, 'student'],
    ['STU003', 'Charlie Brown', 'charlie@example.com', PASSWORD_DEFAULT, 'Electrical Engineering', 1, 'student'],
    ['STU004', 'Admin User', 'admin@example.com', password_hash('adminpass', PASSWORD_DEFAULT), 'Administration', 0, 'admin'],
];

$stmt = $conn->prepare("INSERT INTO users (student_id, full_name, email, password_hash, department, year_of_study, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
foreach ($users as $u) {
    $stmt->bind_param("sssssis", $u[0], $u[1], $u[2], $u[3], $u[4], $u[5], $u[6]);
    $stmt->execute();
}
echo "✅ Users inserted.<br>";

// --- ELECTIONS ---
$elections = [
    ['Student Union 2025', 'Annual student union election for 2025', '2025-10-10 09:00:00', '2025-10-15 17:00:00', 'upcoming']
];

$stmt = $conn->prepare("INSERT INTO elections (title, description, start_date, end_date, status) VALUES (?, ?, ?, ?, ?)");
foreach ($elections as $e) {
    $stmt->bind_param("sssss", $e[0], $e[1], $e[2], $e[3], $e[4]);
    $stmt->execute();
}
echo "✅ Elections inserted.<br>";

// --- POSITIONS ---
$positions = [
    [1, 'President', 1],
    [1, 'Vice President', 1],
    [1, 'Secretary', 1]
];

$stmt = $conn->prepare("INSERT INTO positions (election_id, position_name, max_candidates) VALUES (?, ?, ?)");
foreach ($positions as $p) {
    $stmt->bind_param("isi", $p[0], $p[1], $p[2]);
    $stmt->execute();
}
echo "✅ Positions inserted.<br>";

// --- CANDIDATES ---
$candidates = [
    [1, 1, 'I will improve student facilities and campus life.', 'uploads/alice.jpg', 'pending'],
    [2, 1, 'Focus on academic support and sports programs.', 'uploads/bob.jpg', 'pending'],
    [3, 2, 'Ensure transparency and better communication.', 'uploads/charlie.jpg', 'pending']
];

$stmt = $conn->prepare("INSERT INTO candidates (user_id, position_id, manifesto, photo, status) VALUES (?, ?, ?, ?, ?)");
foreach ($candidates as $c) {
    $stmt->bind_param("iisss", $c[0], $c[1], $c[2], $c[3], $c[4]);
    $stmt->execute();
}
echo "✅ Candidates inserted.<br>";

$conn->close();
echo "<br>All dummy data inserted successfully!";
?>
