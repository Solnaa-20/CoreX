
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

// Check if the student is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../core/login.php");
    exit();
}

// Get students ranked by their total points
$sql = "SELECT
            users.user_id,
            users.name,
            SUM(submissions.score) AS total_points,
            COUNT(CASE WHEN submissions.score > 0 THEN 1 END)
                AS completed_challenges
        FROM users
        INNER JOIN submissions
            ON users.user_id = submissions.user_id
        WHERE submissions.score > 0
        GROUP BY users.user_id, users.name
        ORDER BY total_points DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Unable to load the leaderboard. Please try again later.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard | CoreX</title>
    <link rel="stylesheet" href="challenge.css">
</head>

<body>

    <header class="page-header">
        <h1>Challenge Arena Leaderboard</h1>
        <p>See who's leading the competition!</p>
    </header>

    <main class="container">

        <section class="leaderboard-section">

            <h2>Top Students</h2>

            <?php if ($result->num_rows > 0): ?>

                <div class="leaderboard-table">

                    <table>
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Student</th>
                                <th>Correct Attempts</th>
                                <th>Total Points</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            $rank = 1;

                            while ($student = $result->fetch_assoc()):
                            ?>

                                <tr>
                                    <td><?php echo $rank; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($student['name']); ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$student['completed_challenges']; ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$student['total_points']; ?>
                                    </td>
                                </tr>

                            <?php
                                $rank++;
                            endwhile;
                            ?>

                        </tbody>
                    </table>

                </div>

            <?php else: ?>

                <p class="empty-message">
                    No student scores available yet. Complete a challenge to appear here!
                </p>

            <?php endif; ?>

        </section>
        <div class="navigation-links">
            <a href="challenges.php">Back to Challenges</a>
            <a href="achievements.php">My Achievements</a>
        </div>

    </main>

</body>
</html>
