<?php require "header.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Event Details - UoG Election Portal</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="content">
<?php
// Get the event parameter from the URL
$event = isset($_GET['event']) ? $_GET['event'] : '';

// Define event details
$events = [
    "campaign_launch" => [
        "title" => "Student Union Election 2025 Campaign Launch",
        "date" => "October 15, 2025",
        "venue" => "Main Campus Hall",
        "description" => "Join us for the official launch of the Student Union Election 2025 campaigns. Candidates will present their platforms and interact with students. Your participation ensures a democratic and fair election."
    ],
    "leadership_workshop" => [
        "title" => "Leadership Workshop",
        "date" => "November 5, 2025",
        "venue" => "Student Activity Center",
        "description" => "This interactive workshop will help students develop leadership and organizational skills, teamwork strategies, and effective communication techniques for campus and beyond."
    ],
    "green_campus" => [
        "title" => "Green Campus Awareness Program",
        "date" => "November 20, 2025",
        "venue" => "Campus Grounds",
        "description" => "Participate in activities promoting environmental awareness, sustainable campus initiatives, and green practices to make the University of Gondar eco-friendlier."
    ],
    "digital_bootcamp" => [
        "title" => "Digital Skills Bootcamp",
        "date" => "December 1, 2025",
        "venue" => "Computer Lab 2",
        "description" => "Enhance your digital skills through hands-on sessions on coding, office productivity tools, and online collaboration. Open to all students eager to improve their tech proficiency."
    ]
];

// Check if the event exists
if(array_key_exists($event, $events)) {
    $details = $events[$event];
    echo "<section>";
    echo "<h2>{$details['title']}</h2>";
    echo "<p><strong>Date:</strong> {$details['date']}</p>";
    echo "<p><strong>Venue:</strong> {$details['venue']}</p>";
    echo "<p>{$details['description']}</p>";
    echo "<a href='events.php' class='btn'>Back to Events</a>";
    echo "</section>";
} else {
    echo "<section>";
    echo "<h2>Event Not Found</h2>";
    echo "<p>Sorry, the event you are looking for does not exist.</p>";
    echo "<a href='events.php' class='btn'>Back to Events</a>";
    echo "</section>";
}
?>
</main>

<?php require "footer.php"; ?>
</body>
</html>
