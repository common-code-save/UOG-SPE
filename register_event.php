<?php
session_start();
require "config.php";

// Only allow admins (you can adjust role checks as needed)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "header.php";

// Initialize message
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $location = trim($_POST['location']);

    // Handle image upload
    $image_path = null;
    if (!empty($_FILES['image']['name'])) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $filename;
        } else {
            $message = "❌ Failed to upload image.";
        }
    }

    // Insert into database
    if (empty($message)) {
        $stmt = $conn->prepare("INSERT INTO events (title, description, event_date, location, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $description, $event_date, $location, $image_path);

        if ($stmt->execute()) {
            $message = "✅ Event registered successfully!";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
    }
}
?>

<style>
.container {
    max-width: 700px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
}
h1 {
    text-align: center;
    color: #004d4d;
    margin-bottom: 25px;
}
form label {
    display: block;
    margin: 15px 0 5px;
    font-weight: bold;
}
form input[type="text"],
form input[type="date"],
form textarea,
form input[type="file"] {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
form textarea {
    resize: vertical;
    min-height: 100px;
}
form button {
    margin-top: 20px;
    padding: 10px 20px;
    background: #006d70;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
}
form button:hover {
    background: #004d4d;
}
.message {
    margin-top: 15px;
    text-align: center;
    font-weight: bold;
    color: green;
}
.message.error {
    color: red;
}
</style>

<div class="container">
    <h1>Register New Event</h1>

    <?php if(!empty($message)) {
        $class = strpos($message, '❌') === 0 ? 'message error' : 'message';
        echo "<p class='{$class}'>{$message}</p>";
    } ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <label for="title">Event Title</label>
        <input type="text" name="title" id="title" required>

        <label for="description">Description</label>
        <textarea name="description" id="description"></textarea>

        <label for="event_date">Event Date</label>
        <input type="date" name="event_date" id="event_date" required>

        <label for="location">Location</label>
        <input type="text" name="location" id="location">

        <label for="image">Event Image</label>
        <input type="file" name="image" id="image" accept="image/*">

        <button type="submit">Register Event</button>
    </form>
</div>

<?php include "footer.php"; ?>
