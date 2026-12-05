
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

// Check that the student is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../core/login.php");
    exit();
}

// Retrieve all active challenges
$sql = "SELECT challenge_id, lab_type, title, description,
               difficulty, points
        FROM challenges
        WHERE is_active = 1
        ORDER BY challenge_id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Unable to load challenges. Please try again later.");
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Challenge Arena | CoreX</title>
    <link rel="stylesheet" href="challenge.css">
</head>

<body>

    <header class="page-header">
        <h1>Challenge Arena</h1>
        <p>Test your skills and earn points!</p>
    </header>

    <main class="container">
        <div class="dashboard-navigation">
            <a href="../../core/dashboard.php" class="dashboard-back-btn">
                <span>&larr;</span> Dashboard
            </a>
        </div>

        <section class="filters">
            <input
                type="text"
                id="searchInput"
                placeholder="Search challenges..."
            >

            <select id="labFilter">
                <option value="all">All Labs</option>
                <option value="logic">LogicLab</option>
                <option value="cipher">CipherLab</option>
                <option value="algolab">AlgoLab</option>
                <option value="algorithm">Older AlgoLab Samples</option>
            </select>

            <select id="difficultyFilter">
                <option value="all">All Difficulties</option>
                <option value="beginner">Beginner</option>
                <option value="intermediate">Intermediate</option>
                <option value="advanced">Advanced</option>
            </select>
        </section>

        <section class="challenge-grid" id="challengeGrid">

            <?php if ($result->num_rows > 0): ?>

                <?php while ($challenge = $result->fetch_assoc()): ?>

                    <article
                        class="challenge-card"
                        data-lab="<?php echo htmlspecialchars($challenge['lab_type']); ?>"
                        data-difficulty="<?php echo htmlspecialchars($challenge['difficulty']); ?>"
                    >

                        <span class="lab-label">
                            <?php
                            $lab_names = [
                                'logic' => 'LogicLab',
                                'cipher' => 'CipherLab',
                                'algolab' => 'AlgoLab',
                                'algorithm' => 'AlgoLab'
                            ];

                            echo htmlspecialchars(
                                $lab_names[$challenge['lab_type']] ?? $challenge['lab_type']
                            );
                            ?>
                        </span>

                        <h2>
                            <?php echo htmlspecialchars($challenge['title']); ?>
                        </h2>

                        <p>
                            <?php echo htmlspecialchars($challenge['description']); ?>
                        </p>

                        <div class="challenge-info">
                            <span>
                                Difficulty:
                                <?php echo htmlspecialchars($challenge['difficulty']); ?>
                            </span>

                            <span>
                                <?php echo (int)$challenge['points']; ?> points
                            </span>
                        </div>

                     <a
                        class="start-button"
                        href="challenge.php?id=<?php echo (int)$challenge['challenge_id']; ?>"
                    >
                        View Challenge
                    </a>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p class="empty-message">
                    No challenges are available yet. Check back soon!
                </p>

            <?php endif; ?>

        </section>

    </main>

    <script src="challenge.js"></script>
    <div class="navigation-links">
    <a href="leaderboard.php">View Leaderboard</a>
    <a href="achievements.php">My Achievements</a>
</div>

</body>
</html>
