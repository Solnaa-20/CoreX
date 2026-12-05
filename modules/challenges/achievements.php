
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../core/login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// Retrieve all achievements and whether this student has earned them
$stmt = $conn->prepare(
    "SELECT
        a.achievement_id,
        a.name,
        a.description,
        a.criteria,
        ua.earned_at
     FROM achievements a
     LEFT JOIN user_achievements ua
        ON a.achievement_id = ua.achievement_id
        AND ua.user_id = ?
     ORDER BY a.achievement_id ASC"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Achievements | CoreX</title>

    <link rel="stylesheet" href="challenge.css">
</head>

<body>

    <header class="page-header">
        <h1>My Achievements</h1>
        <p>Celebrate your progress in Challenge Arena!</p>
    </header>

    <main class="container">

    <!-- Back to Dashboard Button -->
    <div class="dashboard-navigation">
        <a href="../../core/dashboard.php" class="dashboard-back-btn">
            <span>&larr;</span> Dashboard
        </a>
    </div>

    <section class="challenge-grid">

            <?php while ($achievement = $result->fetch_assoc()): ?>

                <article class="challenge-card">

                    <h2>
                        🏆 <?php echo htmlspecialchars($achievement['name']); ?>
                    </h2>

                    <p>
                        <?php echo htmlspecialchars($achievement['description']); ?>
                    </p>

                    <p>
                        <strong>Requirement:</strong>
                        <?php echo htmlspecialchars($achievement['criteria']); ?>
                    </p>

                    <?php if ($achievement['earned_at']): ?>

                        <div class="feedback success">
                            Achievement Unlocked!
                            <br>
                            Earned on:
                            <?php echo htmlspecialchars($achievement['earned_at']); ?>
                        </div>

                    <?php else: ?>

                        <div class="feedback error">
                            Not yet unlocked
                        </div>

                    <?php endif; ?>

                </article>

            <?php endwhile; ?>

        </section>

       <div class="navigation-links">
            <a href="challenges.php">Back to Challenges</a>
             <a href="leaderboard.php">View Leaderboard</a>
        </div>

    </main>

</body>
</html>

<?php
$stmt->close();
?>
