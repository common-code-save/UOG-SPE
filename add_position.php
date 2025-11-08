<?php
session_start();

// Security check: only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
    exit();
}

require "config.php";
include 'header.php';

// Fetch available elections for dropdown
$elections = $conn->query("SELECT election_id, title FROM elections ORDER BY title ASC");

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Safely retrieve POST data
    $election_id = !empty($_POST['election_id']) ? intval($_POST['election_id']) : 0;
    $position_name = isset($_POST['position_name']) ? trim((string)$_POST['position_name']) : '';
    $max_candidates = !empty($_POST['max_candidates']) ? intval($_POST['max_candidates']) : 1;

    if ($election_id > 0 && $position_name !== '') {
        $stmt = $conn->prepare("INSERT INTO positions (election_id, position_name, max_candidates) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $election_id, $position_name, $max_candidates);

        if ($stmt->execute()) {
            $message = "<p class='success'>✅ Position added successfully!</p>";
        } else {
            $message = "<p class='error'>❌ Error adding position: " . htmlspecialchars($conn->error) . "</p>";
        }
        $stmt->close();
    } else {
        $message = "<p class='error'>⚠️ Please select an election and enter a position name.</p>";
    }
}
?>

<style>
body { background: #f4f6f9; font-family: Arial, sans-serif; }
.container {
    max-width: 600px; margin: 40px auto; background: #fff;
    padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
h1 { color: #065f65; text-align: center; margin-bottom: 20px; }
form label { font-weight: bold; display: block; margin: 10px 0 5px; }
form input, form select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 6px; }
button { background: #065f65; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; }
button:hover { background: #007777; }
.back-btn { display: inline-block; margin-top: 15px; text-decoration: none; background: #ff4081; padding: 8px 15px; border-radius: 6px; color: #fff; font-weight: bold; }
.back-btn:hover { background: #e73370; }
.success { background: #d4edda; color: #155724; padding: 10px; border-radius: 6px; }
.error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 6px; }
</style>

<div class="container">
    <h1>➕ Add New Position</h1>
    <?= $message; ?>

    <form method="post">
        <label for="election_id">Election</label>
        <select name="election_id" id="election_id" required>
            <option value="">-- Select Election --</option>
            <?php while ($row = $elections->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($row['election_id']); ?>">
                    <?= htmlspecialchars($row['title']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="position_name">Position Name</label>
        <input type="text" id="position_name" name="position_name" placeholder="Enter position name" required>

        <label for="max_candidates">Max Candidates</label>
        <input type="number" id="max_candidates" name="max_candidates" value="1" min="1">

        <button type="submit">Save Position</button>
    </form>

    <a href="manage_positions.php" class="back-btn">⬅ Back to Manage Positions</a>
</div>

<?php include 'footer.php'; ?>
