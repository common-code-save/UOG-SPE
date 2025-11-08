<?php
require "config.php";
require "auth.php";

// Only admins allowed
requireAdmin();

$message = "";

// Handle Add / Edit / Delete
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];

    if ($action == "add") {
        $stmt = $conn->prepare("INSERT INTO elections (title, description, start_date, end_date, status) VALUES (?, ?, ?, ?, 'upcoming')");
        $stmt->bind_param("ssss", $_POST['title'], $_POST['description'], $_POST['start_date'], $_POST['end_date']);
        $stmt->execute();
        $message = "✅ Election added!";
    }
    elseif ($action == "edit") {
        $stmt = $conn->prepare("UPDATE elections SET title=?, description=?, start_date=?, end_date=?, status=? WHERE election_id=?");
        $stmt->bind_param("sssssi", $_POST['title'], $_POST['description'], $_POST['start_date'], $_POST['end_date'], $_POST['status'], $_POST['election_id']);
        $stmt->execute();
        $message = "✏️ Election updated!";
    }
    elseif ($action == "delete") {
        $stmt = $conn->prepare("DELETE FROM elections WHERE election_id=?");
        $stmt->bind_param("i", $_POST['election_id']);
        $stmt->execute();
        $message = "🗑️ Election deleted!";
    }
}

// Fetch elections
$elections = $conn->query("SELECT * FROM elections ORDER BY start_date DESC");

include "header.php";
?>

<style>
.container {
    max-width: 1000px;
    margin: 40px auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}
th {
    background: #006d70;
    color: white;
}
form {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
input, textarea, select, button {
    padding: 6px;
    width: 100%;
}
.form-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
}
.form-actions button,
.form-actions a {
    padding: 8px 14px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    color: white;
    cursor: pointer;
}
.form-actions button {
    background: #006d70;
}
.form-actions a {
    background: #888;
}
.form-actions a:hover {
    background: #555;
}
</style>

<div class="container">
    <h2>🗳️ Manage Elections</h2>

    <!-- Add Election -->
    <h3>Add New Election</h3>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <input type="text" name="title" placeholder="Election Title" required>
        <textarea name="description" placeholder="Description"></textarea>
        <label>Start Date</label>
        <input type="datetime-local" name="start_date" required>
        <label>End Date</label>
        <input type="datetime-local" name="end_date" required>
        
        <div class="form-actions">
            <button type="submit">Add Election</button>
            <a href="dashboard.php">Cancel</a>
        </div>
    </form>
</div>

<?php if (!empty($message)): ?>
<script>
    // Display popup alert
    alert("<?php echo $message; ?>");
</script>
<?php endif; ?>

<?php require "footer.php"; ?>
