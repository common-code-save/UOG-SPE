<?php
session_start();
require "config.php"; // DB connection
require "auth.php";   // Ensure login
include "header.php"; // Header

$user_id = $_SESSION['user_id'] ?? 0;
if (!$user_id) {
    die("<p style='color:red;'>❌ Please log in to vote.</p>");
}

$election_id = isset($_GET['election_id']) ? intval($_GET['election_id']) : 0;
?>

<style>
.container {
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
}
h2 { color: #006d70; margin-bottom: 20px; }
h3 { color: #004d4d; margin-top: 30px; }
form { margin-bottom: 20px; }
input[type="radio"] { margin-right: 8px; }
button {
    background: #006d70; color: white; border: none;
    padding: 8px 16px; margin-top: 8px;
    border-radius: 5px; cursor: pointer;
}
button:hover { background: #004d4d; }
img { border-radius: 50%; margin-right: 8px; vertical-align: middle; }
.vote-message { margin: 10px 0; font-weight: bold; }
.election-list a {
    display: block;
    margin: 6px 0;
    text-decoration: none;
    color: #006d70;
}
.election-list a:hover { text-decoration: underline; }
hr { border: none; border-top: 1px solid #ccc; margin: 20px 0; }
</style>

<div class="container">

<?php
// 🔹 If no election is selected, show list of all elections
if ($election_id === 0) {
    echo "<h2>Available Elections</h2><div class='election-list'>";
    $result = $conn->query("SELECT election_id, title, status FROM elections ORDER BY start_date DESC");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<a href='vote.php?election_id=" . $row['election_id'] . "'>"
                . htmlspecialchars($row['title']) . " (" . htmlspecialchars($row['status']) . ")</a>";
        }
    } else {
        echo "❌ No elections available.";
    }
    echo "</div></div>";
    include "footer.php";
    exit;
}

// 🔹 Verify the election exists
$check_election = $conn->prepare("SELECT title, status FROM elections WHERE election_id=?");
$check_election->bind_param("i", $election_id);
$check_election->execute();
$election_data = $check_election->get_result()->fetch_assoc();

if (!$election_data) {
    echo "<p>❌ Election not found.</p>";
    echo "</div>";
    include "footer.php";
    exit;
}

echo "<h2>Voting - " . htmlspecialchars($election_data['title']) . "</h2>";

// 🔹 Handle vote submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['position_id'], $_POST['candidate_id'])) {
    $position_id = intval($_POST['position_id']);
    $candidate_id = intval($_POST['candidate_id']);

    // Check if already voted for this position
    $check = $conn->prepare("SELECT * FROM votes WHERE voter_id=? AND position_id=?");
    $check->bind_param("ii", $user_id, $position_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        echo "<p class='vote-message' style='color:red;'>❌ You already voted for this position.</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO votes (election_id, voter_id, candidate_id, position_id)
                                VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiii", $election_id, $user_id, $candidate_id, $position_id);
        $stmt->execute();
        echo "<p class='vote-message' style='color:green;'>✅ Vote submitted successfully!</p>";
    }
}

// 🔹 Fetch positions for this election
$positions = $conn->prepare("SELECT position_id, position_name FROM positions WHERE election_id = ?");
$positions->bind_param("i", $election_id);
$positions->execute();
$positions_result = $positions->get_result();

if ($positions_result->num_rows === 0) {
    echo "<p>❌ No positions found for this election.</p>";
} else {
    while ($pos = $positions_result->fetch_assoc()) {
        echo "<h3>" . htmlspecialchars($pos['position_name']) . "</h3>";

        // Fetch approved candidates
        $candidates = $conn->prepare("
            SELECT c.candidate_id, u.full_name, c.manifesto, c.photo
            FROM candidates c
            JOIN users u ON c.user_id = u.user_id
            WHERE c.position_id = ? AND c.status = 'approved'
        ");
        $candidates->bind_param("i", $pos['position_id']);
        $candidates->execute();
        $cand_result = $candidates->get_result();

        if ($cand_result->num_rows === 0) {
            echo "<p>❌ No approved candidates for this position.</p>";
            continue;
        }

        echo "<form method='POST'>";
        while ($cand = $cand_result->fetch_assoc()) {
            echo "<label>";
            echo "<input type='radio' name='candidate_id' value='" . $cand['candidate_id'] . "' required> ";
            if (!empty($cand['photo'])) {
                echo "<img src='" . htmlspecialchars($cand['photo']) . "' width='40' height='40'> ";
            }
            echo htmlspecialchars($cand['full_name']);
            if (!empty($cand['manifesto'])) {
                echo " - " . nl2br(htmlspecialchars($cand['manifesto']));
            }
            echo "</label><br>";
        }
        echo "<input type='hidden' name='position_id' value='" . $pos['position_id'] . "'>";
        echo "<button type='submit'>Vote for " . htmlspecialchars($pos['position_name']) . "</button>";
        echo "</form><hr>";
    }
}
?>

</div>
<?php include "footer.php"; ?>
