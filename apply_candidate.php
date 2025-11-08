<?php
session_start();
require "config.php";

// Only logged-in students can apply as candidates
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch positions for all ongoing elections
$positions = $conn->query("
    SELECT p.position_id, p.position_name, e.title AS election_title
    FROM positions p
    JOIN elections e ON p.election_id = e.election_id
    WHERE e.status='ongoing'
    ORDER BY e.start_date ASC
");
?>

<?php include 'header.php'; ?>

<h2>📝 Candidate Registration</h2>

<form action="register_candidate_process.php" method="POST" enctype="multipart/form-data">
    <label for="position_id">Select Position:</label>
    <select name="position_id" id="position_id" required>
        <option value="">--Select Position--</option>
        <option value="">Graduate Council 2025 Election</option>
        <option value="">Student Union 2025 Election</option>
        <option value="">hello</option>
        <?php while($pos = $positions->fetch_assoc()): ?>
            <option value="<?= $pos['position_id']; ?>">
                <?= htmlspecialchars($pos['position_name']) . " (" . htmlspecialchars($pos['election_title']) . ")"; ?>
            </option>
        <?php endwhile; ?>
    </select>
    <br><br>

    <label for="manifesto">Manifesto:</label><br>
    <textarea name="manifesto" id="manifesto" rows="5" cols="50" placeholder="Write your manifesto..."></textarea>
    <br><br>

    <label for="photo">Upload Photo:</label>
    <input type="file" name="photo" id="photo" accept="image/*">
    <br><br>

    <button type="submit">Register as Candidate</button>
</form>

<?php include 'footer.php'; ?>
