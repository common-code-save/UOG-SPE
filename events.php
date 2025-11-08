<?php
session_start();
require "config.php";

// Get event ID from URL
$event_id = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;

// If single event is requested, check if it exists before any output
$event = null;
if ($event_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM events WHERE event_id=?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if (!$result || $result->num_rows == 0) {
        // Redirect if event not found
        header("Location: events.php");
        exit();
    }

    $event = $result->fetch_assoc();
}

// Include header AFTER redirect check
include "header.php";
?>

<style>
/* Container styling */
.container {
    max-width: 1000px;
    margin: 40px auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
}

/* Event cards (list view) */
.events-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}
.event-card {
    position: relative;
    border-radius: 10px;
    overflow: hidden;
    max-width: 280px;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.3s;
    text-decoration: none;
    color: inherit;
}
.event-card:hover { transform: translateY(-5px); }
.event-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
    border-bottom: 2px solid #006d70;
}
.event-info {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 12px;
    background: rgba(0,0,0,0.6);
    color: #fff;
}
.event-info span { font-size: 12px; font-weight: bold; color: #ffd700; margin-bottom: 3px; }
.event-info h4 { font-size: 16px; font-weight: bold; margin: 5px 0; }
.event-info p { font-size: 13px; margin: 3px 0 0; }

/* Single event view */
.event-detail {
    text-align: left;
    margin-top: 20px;
}
.event-detail img {
    width: 100%;
    max-height: 400px;
    object-fit: contain;
    margin-bottom: 20px;
    border-radius: 8px;
}
.back-link {
    display: inline-block;
    margin-top: 20px;
    padding: 8px 12px;
    background: #006d70;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
}
.back-link:hover { background: #004d4d; }

.btn-edit {
    display: inline-block;
    margin-top: 10px;
    padding: 6px 12px;
    background: #007bff;
    color: #fff;
    border-radius: 4px;
    text-decoration: none;
    font-size: 14px;
}
.btn-edit:hover { background: #0056b3; }
</style>

<div class="container">

<?php
if ($event_id > 0 && $event) {
    // Single event view
    echo "<h1>" . htmlspecialchars($event['title']) . "</h1>";

    // Display image
    if (!empty($event['image']) && file_exists("uploads/" . $event['image'])) {
        echo "<img src='uploads/" . htmlspecialchars($event['image']) . "' alt='Event Image'>";
    } else {
        echo "<img src='image/default_event.jpg' alt='No Image'>";
    }

    echo "<div class='event-detail'>";
    echo "<p><strong>Date:</strong> " . htmlspecialchars($event['event_date']) . "</p>";
    echo "<p><strong>Location:</strong> " . htmlspecialchars($event['location']) . "</p>";
    echo "<p>" . nl2br(htmlspecialchars($event['description'])) . "</p>";

    // ✅ Show Edit button if admin is logged in
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        echo "<a href='edit-event.php?event_id=" . $event['event_id'] . "' class='btn-edit'>✏️ Edit Event</a>";
    }

    echo "<br><a class='back-link' href='events.php'>← Back to all events</a>";
    echo "</div>";

} else {
    // List all events
    $events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");

    echo "<h1>Upcoming Events</h1>";
    echo "<div class='events-container'>";
    if ($events && $events->num_rows > 0) {
        while ($row = $events->fetch_assoc()) {
            echo "<div class='event-card'>";
            // Click to open event details
            echo "<a href='events.php?event_id=" . $row['event_id'] . "'>";

            if (!empty($row['image']) && file_exists("uploads/" . $row['image'])) {
                echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['title']) . "'>";
            } else {
                echo "<img src='image/default_event.jpg' alt='No Image'>";
            }

            echo "<div class='event-info'>";
            echo "<span>" . date('d M Y', strtotime($row['event_date'])) . "</span>";
            echo "<h4>" . htmlspecialchars($row['title']) . "</h4>";
            echo "<p>📍 " . htmlspecialchars($row['location']) . "</p>";
            echo "</div></a>";

            // ✅ Admin-only Edit button under each card
            if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                echo "<a href='edit-event.php?event_id=" . $row['event_id'] . "' class='btn-edit'>✏️ Edit</a>";
            }

            echo "</div>";
        }
    } else {
        echo "<p>No events found.</p>";
    }
    echo "</div>";
}
?>

</div>

<?php include "footer.php"; ?>
