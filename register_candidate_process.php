<?php
session_start();
require "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$position_id = $_POST['position_id'];
$manifesto = $_POST['manifesto'] ?? '';

// Handle photo upload
$photo_path = null;
if (!empty($_FILES['photo']['name'])) {
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    $filename = time() . '_' . basename($_FILES['photo']['name']);
    $target_file = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
        $photo_path = $target_file;
    }
}

// Insert into candidates table
$stmt = $conn->prepare("INSERT INTO candidates (user_id, position_id, manifesto, photo, status) VALUES (?, ?, ?, ?, 'pending')");
$stmt->bind_param("iiss", $user_id, $position_id, $manifesto, $photo_path);

$message = '';
if ($stmt->execute()) {
    $message = "✅ Candidate registration submitted successfully! Waiting for approval.";
} else {
    $message = "❌ Error: " . $stmt->error;
}

$conn->close();

// Show popup and redirect back to form or dashboard
echo "<script>
    alert('" . addslashes($message) . "');
    window.location.href='apply_candidate.php'; // redirect back to registration page
</script>";
?>
