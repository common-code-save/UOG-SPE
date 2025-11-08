<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require "config.php";

// Fetch active elections
$sql = "SELECT * FROM elections WHERE status IN ('upcoming','ongoing')";

$result = $conn->query($sql);
?>

<?php include 'header.php'; ?>

<style>
  /* Make sure footer always stays at the bottom */
  body, html {
    height: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
  }

  main {
    flex: 1; /* takes available space, pushes footer down */
    padding: 40px;
    background: #f4f4f4;
  }

  .dashboard {
    max-width: 800px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
  }

  .dashboard h1 {
    margin-bottom: 20px;
    color: #004d4d;
  }

  .dashboard ul {
    list-style: none;
    padding: 0;
  }

  .dashboard li {
    margin-bottom: 20px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background: #fafafa;
  }

  .dashboard a {
    color: #ff4081;
    text-decoration: none;
    font-weight: bold;
  }

  .dashboard a:hover {
    text-decoration: underline;
  }
</style>

<main>
  <div class="dashboard">
      <h1>🗳 Ongoing Elections</h1>

      <?php if ($result->num_rows > 0): ?>
          <ul>
              <?php while($row = $result->fetch_assoc()): ?>
                  <li>
                      <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                      <?php echo htmlspecialchars($row['description']); ?><br>
                      <a href="vote.php?election_id=<?php echo $row['election_id']; ?>">Vote Now</a>
                  </li>
              <?php endwhile; ?>
          </ul>
      <?php else: ?>
          <p>No active elections at the moment.</p>
      <?php endif; ?>
  </div>
</main>

<?php include 'footer.php'; ?>
