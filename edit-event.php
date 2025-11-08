<?php
session_start();
require "config.php";

// Optional: Restrict access (only admin allowed)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get event ID from URL
$event_id = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;

if ($event_id <= 0) {
    header("Location: events.php");
    exit();
}

// Fetch existing event data
$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: events.php");
    exit();
}

$event = $result->fetch_assoc();

// Handle update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $image = $event['image'];

    // Handle optional image upload
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);

        // Move uploaded file
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $_FILES["image"]["name"];
        }
    }

    // Update record
    $update = $conn->prepare("UPDATE events SET title=?, event_date=?, location=?, description=?, image=? WHERE event_id=?");
    $update->bind_param("sssssi", $title, $event_date, $location, $description, $image, $event_id);

    if ($update->execute()) {
        $_SESSION['success'] = "Event updated successfully!";
        header("Location: events.php?event_id=" . $event_id);
        exit();
    } else {
        $error = "Error updating event: " . $conn->error;
    }
}

include "header.php";
?>

<style>
.form-container {
    max-width: 700px;
    margin: 50px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.form-container h2 {
    text-align: center;
    margin-bottom: 20px;
}
.form-group {
    margin-bottom: 15px;
}
.form-group label {
    font-weight: bold;
}
.form-group input, .form-group textarea {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
.btn {
    padding: 10px 15px;
    background: #006d70;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
.btn:hover {
    background: #004d4d;
}
.back-link {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    color: #006d70;
}
</style>

<div class="form-container">
    <h2>Edit Event</h2>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($event['title']) ?>" required>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="event_date" value="<?= htmlspecialchars($event['event_date']) ?>" required>
        </div>
        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" value="<?= htmlspecialchars($event['location']) ?>" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5" required><?= htmlspecialchars($event['description']) ?></textarea>
        </div>
        <div class="form-group">
            <label>Image (optional)</label><br>
            <?php if (!empty($event['image']) && file_exists("uploads/" . $event['image'])): ?>
                <img src="uploads/<?= htmlspecialchars($event['image']) ?>" width="150" style="border-radius:5px;margin-bottom:10px;"><br>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*">
        </div>
        <button class="btn" type="submit">Update Event</button>
    </form>

    <a href="events.php?event_id=<?= $event_id ?>" class="back-link">← Back to event</a>
</div>

<?php include "footer.php"; ?>
