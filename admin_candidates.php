<?php
require "config.php";
require "auth.php";

// Only admins allowed
requireAdmin();

// Handle approve/reject
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $candidate_id = intval($_POST['candidate_id']);
    $action = $_POST['action'];

    if ($action === "approve") {
        $stmt = $conn->prepare("UPDATE candidates SET status='approved' WHERE candidate_id=?");
        $stmt->bind_param("i", $candidate_id);
        $stmt->execute();
    } elseif ($action === "reject") {
        $stmt = $conn->prepare("UPDATE candidates SET status='rejected' WHERE candidate_id=?");
        $stmt->bind_param("i", $candidate_id);
        $stmt->execute();
    }

    // Redirect to refresh table
    header("Location: manage_candidates.php?msg=done");
    exit();
}

// Fetch all candidates with their user info & position
$candidates = $conn->query("
    SELECT c.candidate_id, c.status, c.manifesto, c.photo, 
           u.full_name, u.department, u.year_of_study, 
           p.position_name, e.title AS election_title
    FROM candidates c
    JOIN users u ON c.user_id = u.user_id
    JOIN positions p ON c.position_id = p.position_id
    JOIN elections e ON p.election_id = e.election_id
    ORDER BY e.start_date DESC
");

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
h2 {
    color: #006d70;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}
th {
    background: #006d70;
    color: white;
}
img {
    max-width: 60px;
    border-radius: 50%;
}
button {
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
.approve-btn {
    background: #28a745;
    color: white;
}
.reject-btn {
    background: #dc3545;
    color: white;
}
.status {
    font-weight: bold;
}
</style>

<div class="container">
    <h2>👥 Manage Candidate Applications</h2>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'done'): ?>
        <script>alert("✅ Action completed!");</script>
    <?php endif; ?>

    <table>
        <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Department</th>
            <th>Year</th>
            <th>Position</th>
            <th>Election</th>
            <th>Manifesto</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = $candidates->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php if (!empty($row['photo'])): ?>
                        <img src="<?= htmlspecialchars($row['photo']); ?>" alt="Candidate Photo">
                    <?php else: ?>
                        📷
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['full_name']); ?></td>
                <td><?= htmlspecialchars($row['department']); ?></td>
                <td><?= htmlspecialchars($row['year_of_study']); ?></td>
                <td><?= htmlspecialchars($row['position_name']); ?></td>
                <td><?= htmlspecialchars($row['election_title']); ?></td>
                <td><?= nl2br(htmlspecialchars($row['manifesto'])); ?></td>
                <td class="status"><?= ucfirst($row['status'] ?? "pending"); ?></td>
                <td>
                    <?php if ($row['status'] !== "approved"): ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="candidate_id" value="<?= $row['candidate_id']; ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="approve-btn">Approve</button>
                        </form>
                    <?php endif; ?>

                    <?php if ($row['status'] !== "rejected"): ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="candidate_id" value="<?= $row['candidate_id']; ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="reject-btn">Reject</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "footer.php"; ?>
