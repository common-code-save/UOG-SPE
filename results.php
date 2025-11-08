<?php
session_start();
require "config.php";

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$full_name = $_SESSION['full_name'];
$role = $_SESSION['role'];

include "header.php";

// Fetch all closed or ongoing elections
$elections = $conn->query("SELECT * FROM elections WHERE status IN ('ongoing','closed') ORDER BY end_date DESC");
?>

<style>
/* Body and main for full height expansion */
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}

main {
    min-height: 80vh; /* Slightly expand height */
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    background: #f4f4f4; /* Optional background for full height */
}

/* Existing container and election styles */
.container {
    max-width: 1000px;
    margin: 30px auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
}

.election-box {
    margin-bottom: 40px;
    border: 1px solid #ddd;
    padding: 20px;
    border-radius: 6px;
}

.election-box h2 {
    color: #006d70;
    margin-bottom: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}

th {
    background: #006d70;
    color: #fff;
}

tr:nth-child(even) {
    background: #f9f9f9;
}

.winner {
    font-weight: bold;
    color: green;
}
</style>

<main>
<div class="container">
    <h1>📊 Election Results</h1>

    <?php if ($elections->num_rows > 0): ?>
        <?php while ($election = $elections->fetch_assoc()): ?>
            <div class="election-box">
                <h2><?= htmlspecialchars($election['title']); ?> 
                    (<?= ucfirst($election['status']); ?>)
                </h2>
                <p><?= nl2br(htmlspecialchars($election['description'])); ?></p>

                <?php
                // Fetch positions under this election
                $positions = $conn->prepare("SELECT * FROM positions WHERE election_id=?");
                $positions->bind_param("i", $election['election_id']);
                $positions->execute();
                $positionsResult = $positions->get_result();

                if ($positionsResult->num_rows > 0):
                    while ($position = $positionsResult->fetch_assoc()):
                ?>
                        <h3>📌 <?= htmlspecialchars($position['position_name']); ?></h3>
                        <table>
                            <tr>
                                <th>Candidate</th>
                                <th>Votes</th>
                            </tr>
                            <?php
                            // Fetch candidates & vote count
                            $candidates = $conn->prepare("
                                SELECT c.candidate_id, u.full_name, COUNT(v.vote_id) AS total_votes
                                FROM candidates c
                                JOIN users u ON c.user_id = u.user_id
                                LEFT JOIN votes v ON c.candidate_id = v.candidate_id
                                WHERE c.position_id=?
                                GROUP BY c.candidate_id, u.full_name
                                ORDER BY total_votes DESC
                            ");
                            $candidates->bind_param("i", $position['position_id']);
                            $candidates->execute();
                            $candResult = $candidates->get_result();

                            if ($candResult->num_rows > 0):
                                $first = true;
                                while ($cand = $candResult->fetch_assoc()):
                            ?>
                                    <tr>
                                        <td class="<?= $first ? 'winner' : ''; ?>">
                                            <?= htmlspecialchars($cand['full_name']); ?>
                                            <?= $first ? " 🏆" : ""; ?>
                                        </td>
                                        <td><?= $cand['total_votes']; ?></td>
                                    </tr>
                            <?php
                                    $first = false;
                                endwhile;
                            else:
                                echo "<tr><td colspan='2'>No candidates for this position.</td></tr>";
                            endif;
                            ?>
                        </table>
                <?php
                    endwhile;
                else:
                    echo "<p>No positions available for this election.</p>";
                endif;
                ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No elections results available yet.</p>
    <?php endif; ?>
</div>
</main>

<?php include "footer.php"; ?>
