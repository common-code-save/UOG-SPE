<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
    exit();
}
include 'header.php';
?>

<style>
    body {
        background-color: #f4f4f9;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }

    .admin-container {
        display: flex;
        max-width: 1200px;
        margin: 30px auto;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Sidebar */
    .sidebar {
        width: 260px;
        background: #065f65;
        color: white;
        padding: 20px;
    }

    .sidebar h2 {
        font-size: 20px;
        margin-bottom: 20px;
        text-align: center;
        border-bottom: 2px solid #ff4081;
        padding-bottom: 10px;
    }

    .sidebar a {
        display: block;
        padding: 12px 15px;
        margin: 8px 0;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        transition: background 0.3s;
        font-weight: bold;
    }

    .sidebar a:hover {
        background: #007777;
    }

    /* Main content */
    .main-content {
        flex: 1;
        padding: 30px;
    }

    .main-content h1 {
        color: #065f65;
        margin-bottom: 15px;
    }

    .main-content p {
        color: #333;
        font-size: 16px;
        margin-bottom: 25px;
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .card {
        background: #ffffff;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 6px 16px rgba(0, 0, 0, 0.15);
    }

    .card h3 {
        color: #065f65;
        margin-bottom: 10px;
    }

    .card p {
        color: #666;
        font-size: 14px;
    }

    .logout-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 18px;
        background: #ff4081;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: background 0.3s;
    }

    .logout-btn:hover {
        background: #e73370;
    }
</style>

<div class="admin-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Menu</h2>
        <a href="admin_panel.php">⚙️ Dashboard</a>
        <a href="admin_manage_users.php">👥 Manage Users</a>
        <a href="manage_positions.php">📌 Manage Positions</a>
        <a href="manage_elections.php">🗳 Manage Elections</a>
        <a href="admin_candidates.php">📊 Manage Candidates</a>
        <a href="reports.php">📑 Reports</a>
        <a href="settings.php">⚙️ Settings</a>
        <a href="logout.php" class="logout-btn">🚪 Log Out</a>
    </div>

    <!-- Main content -->
    <div class="main-content">
        <h1>⚙️ Admin Panel</h1>
        <p>Welcome, <strong><?= htmlspecialchars($_SESSION['full_name']); ?></strong>.  
        From here you can manage elections, users, and positions.</p>

        <div class="card-grid">
            <div class="card">
                <h3>👥 Manage Users</h3>
                <p>Add, update, or remove users in the system.</p>
            </div>
            <div class="card">
                <h3>🗳 Manage Elections</h3>
                <p>Create and oversee student elections.</p>
            </div>
            <div class="card">
                <h3>📌 Manage Positions</h3>
                <p>Define and assign election positions.</p>
            </div>
            <div class="card">
                <h3>📊 Manage Candidates</h3>
                <p>Approve or reject candidate applications.</p>
            </div>
            <div class="card">
                <h3>📑 Reports</h3>
                <p>Generate election and voting reports.</p>
            </div>
            <div class="card">
                <h3>⚙️ Settings</h3>
                <p>Customize portal settings and preferences.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
