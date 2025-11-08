<?php
require "config.php";
require "auth.php";
requireAdmin();

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        echo "<script>alert('🗑 User deleted successfully!'); window.location.href='admin_manage_users.php';</script>";
        exit();
    } else {
        echo "<script>alert('❌ Error deleting user!'); window.location.href='admin_manage_users.php';</script>";
        exit();
    }
}

// Fetch users
$users = $conn->query("SELECT * FROM users");
include "header.php";
?>

<style>
.table-container {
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
.actions a {
    padding: 6px 12px;
    margin: 0 5px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: bold;
}
.edit-btn {
    background: #4CAF50;
    color: white;
}
.delete-btn {
    background: #f44336;
    color: white;
}
</style>

<div class="table-container">
    <h2>👥 Manage Users</h2>
    <table>
        <tr>
            <th>User ID</th>
            <th>Student ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $users->fetch_assoc()): ?>
        <tr>
            <td><?= $row['user_id']; ?></td>
            <td><?= htmlspecialchars($row['student_id']); ?></td>
            <td><?= htmlspecialchars($row['full_name']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['department']); ?></td>
            <td><?= ucfirst($row['role']); ?></td>
            <td class="actions">
                <a href="edit-user.php?user_id=<?= $row['user_id']; ?>" class="edit-btn">Edit</a>
                <a href="admin_manage_users.php?delete_id=<?= $row['user_id']; ?>" 
                   class="delete-btn" 
                   onclick="return confirm('⚠️ Are you sure you want to delete this user?');">
                   Delete
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "footer.php"; ?>
