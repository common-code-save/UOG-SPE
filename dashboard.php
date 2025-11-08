<?php
require "auth.php";  // ✅ always use this
requireLogin();      // ✅ check login using shared function

$full_name = $_SESSION['full_name'];
$role      = $_SESSION['role'];
?>

<?php include 'header.php'; ?>

<style>
    body {
        background-color: rgba(85, 81, 85, 1);
    }
    .dashboard-container {
        display: flex;
        max-width: 1100px;
        margin: 40px auto;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
    }
    .sidebar {
        width: 250px;
        background: #006d70;
        color: #fff;
        padding: 20px;
        border-radius: 8px 0 0 8px;
    }
    .sidebar h2 {
        font-size: 18px;
        margin-bottom: 20px;
    }
    .sidebar a {
        display: block;
        padding: 10px 15px;
        margin: 8px 0;
        color: #fff;
        text-decoration: none;
        border-radius: 4px;
        transition: background 0.3s;
    }
    .sidebar a:hover {
        background: #004d50;
    }
    .main-content {
        flex: 1;
        padding: 30px;
        text-align: center;
    }
    .main-content h1 {
        color: #006d70;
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

<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2><?php echo ucfirst($role); ?> Menu</h2>

        <?php if ($role === "student"): ?>
            <a href="elections.php">🗳 View Elections</a>
            <a href="results.php">📊 View Results</a>
            <a href="vote.php">🗳 Vote</a>
            

        <?php elseif ($role === "candidate"): ?>
            <a href="my_campaign.php">📢 Manage Campaign</a>
            <a href="votes_status.php">📊 Track Votes</a>

        <?php elseif ($role === "admin"): ?>
            <a href="admin_panel.php">⚙️ Admin Panel</a>
            <a href="admin_manage_users.php">👥 Manage Users</a>
            <a href="manage_elections.php">🗳 Manage Elections</a>
            <a href="manage_positions.php">📌 Manage Positions</a>
            <a href="apply_candidate.php">📝 Apply as Candidate</a>
            <a href="admin_candidates.php">🗳 Manage Candidates</a>
            <a href="register_event.php">📝 register_event</a>
            <!-- 🚫 Removed Apply Candidate for Admins (they cannot apply) -->
        <?php endif; ?>

        <a href="logout.php" class="logout-btn">🚪 Log Out</a>
    </div>

    <!-- Main content -->
    <div class="main-content">
        <h1>Welcome, <?php echo htmlspecialchars($full_name); ?> 🎉</h1>
        <p>You are logged in as: <strong><?php echo ucfirst($role); ?></strong></p>

        <?php if ($role === "student"): ?>
            <p>You can view ongoing elections, vote for candidates, and apply as a candidate.</p>

        <?php elseif ($role === "candidate"): ?>
            <p>You can upload your manifesto, update your profile, and track votes.</p>

        <?php elseif ($role === "admin"): ?>
            <p>You can create elections, manage candidates, and oversee voting.</p>

        <?php else: ?>
            <p>Unknown role. Please contact the system administrator.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
