<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
    exit();
}

include 'header.php';
require "config.php";

// --- Handle Search and Filter Inputs ---
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filterElection = isset($_GET['election_id']) ? intval($_GET['election_id']) : 0;

// --- Handle Delete Request via POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $delete_stmt = $conn->prepare("DELETE FROM positions WHERE position_id = ?");
    $delete_stmt->bind_param("i", $delete_id);
    $delete_stmt->execute();

    
}

// Fetch elections for filter dropdown
$elections = $conn->query("SELECT election_id, title FROM elections");

// Build SQL query dynamically
$query = "
    SELECT p.position_id, p.position_name, p.max_candidates, e.title AS election_title
    FROM positions p
    LEFT JOIN elections e ON p.election_id = e.election_id
    WHERE 1
";

$params = [];
$types = "";

// Apply filters if any
if ($filterElection > 0) {
    $query .= " AND p.election_id = ?";
    $types .= "i";
    $params[] = $filterElection;
}

if (!empty($search)) {
    $query .= " AND p.position_name LIKE ?";
    $types .= "s";
    $params[] = "%" . $search . "%";
}

$query .= " ORDER BY p.position_id DESC";

// Prepare and execute query safely
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<style>
    body {
        background: #f4f6f9;
        font-family: Arial, sans-serif;
    }

    .container {
        max-width: 1100px;
        margin: 40px auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
    }

    h1 {
        color: #065f65;
        margin-bottom: 20px;
        text-align: center;
    }

    .controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .search-bar, .filter-form {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    input[type="text"], select {
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }

    .btn {
        background: #065f65;
        color: #fff;
        border: none;
        padding: 8px 15px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    .btn:hover {
        background: #007777;
    }

    .add-btn {
        display: inline-block;
        background: #065f65;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: background 0.3s;
    }

    .add-btn:hover {
        background: #007777;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }

    table th, table td {
        padding: 12px 15px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    table th {
        background: #065f65;
        color: white;
        font-size: 16px;
    }

    table tr:hover {
        background: #f1f1f1;
    }

    .action-links a {
        margin-right: 10px;
        text-decoration: none;
        font-weight: bold;
    }

    .edit-link {
        color: #ff9800;
    }

    .delete-link {
        color: #f44336;
        cursor: pointer;
    }

    .edit-link:hover,
    .delete-link:hover {
        text-decoration: underline;
    }

    .success {
        background: #d4edda;
        color: #155724;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 10px;
        text-align: center;
    }

    /* Modal Styling */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0; top: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: white;
        padding: 20px 30px;
        border-radius: 10px;
        max-width: 400px;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .modal-content h3 {
        color: #333;
        margin-bottom: 15px;
    }

    .modal-content p {
        color: #666;
        margin-bottom: 20px;
    }

    .modal-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
    }

    .cancel-btn {
        background: #999;
    }

    .cancel-btn:hover {
        background: #777;
    }
</style>

<div class="container">
    <h1>📋 Manage Positions</h1>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">🗑 Position deleted successfully!</p>
    <?php endif; ?>

    <div class="controls">
        <form method="get" class="filter-form">
            <label for="election_id"><strong>Filter by Election:</strong></label>
            <select name="election_id" id="election_id" onchange="this.form.submit()">
                <option value="0">All Elections</option>
                <?php while ($e = $elections->fetch_assoc()): ?>
                    <option value="<?= $e['election_id']; ?>" <?= ($filterElection == $e['election_id']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($e['title']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </form>

        <form method="get" class="search-bar">
            <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" placeholder="🔍 Search position name...">
            <button type="submit" class="btn">Search</button>
            <a href="manage_positions.php" class="btn" style="background:#999;">Reset</a>
        </form>

        <a href="add_position.php" class="add-btn">➕ Add New Position</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Position Name</th>
            <th>Election</th>
            <th>Max Candidates</th>
            <th>Actions</th>
        </tr>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['position_id']); ?></td>
                    <td><?= htmlspecialchars($row['position_name']); ?></td>
                    <td><?= htmlspecialchars($row['election_title'] ?? 'N/A'); ?></td>
                    <td><?= htmlspecialchars($row['max_candidates']); ?></td>
                    <td class="action-links">
                        <a href="edit_position.php?id=<?= $row['position_id']; ?>" class="edit-link">✏️ Edit</a>
                        <span class="delete-link" onclick="openModal(<?= $row['position_id']; ?>)">🗑 Delete</span>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" style="text-align:center;">No positions found.</td></tr>
        <?php endif; ?>
    </table>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal" id="deleteModal">
    <div class="modal-content">
        <h3>⚠️ Confirm Delete</h3>
        <p>Are you sure you want to delete this position?</p>
        <form method="post" id="deleteForm">
            <input type="hidden" name="delete_id" id="delete_id">
            <div class="modal-buttons">
                <button type="submit" class="btn">Yes, Delete</button>
                <button type="button" class="btn cancel-btn" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById('delete_id').value = id;
    document.getElementById('deleteModal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('deleteModal').style.display = 'none';
}
window.onclick = function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target === modal) {
        closeModal();
    }
}
</script>

<?php include 'footer.php'; ?>
