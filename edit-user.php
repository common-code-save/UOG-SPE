<?php
require "config.php";
require "auth.php";
requireAdmin();

$user_id = intval($_GET['user_id']);
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, department=?, role=? WHERE user_id=?");
    $stmt->bind_param("ssssi", $full_name, $email, $department, $role, $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ User updated successfully!'); window.location.href='admin_manage_users.php';</script>";
        exit();
    } else {
        echo "<script>alert('❌ Error updating user!'); window.location.href='admin_manage_users.php';</script>";
        exit();
    }
}

$user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();

include "header.php";
?>

<div class="table-container">
    <h2>✏️ Edit User</h2>
    <form method="POST">
        <label>Full Name</label><br>
        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']); ?>" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required><br><br>

        <label>Department</label><br>
        <input type="text" name="department" value="<?= htmlspecialchars($user['department']); ?>"><br><br>

        <label>Role</label><br>
        <select name="role" required>
            <option value="student" <?= $user['role']=="student"?"selected":""; ?>>Student</option>
            <option value="candidate" <?= $user['role']=="candidate"?"selected":""; ?>>Candidate</option>
            <option value="admin" <?= $user['role']=="admin"?"selected":""; ?>>Admin</option>
        </select><br><br>

        <button type="submit">💾 Save Changes</button>
    </form>
</div>

<?php include "footer.php"; ?>
