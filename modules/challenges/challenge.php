
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

// Make sure the student is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../core/login.php");
    exit();
}

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user_id = (int) $_SESSION['user_id'];
$message = $_SESSION['challenge_message'] ?? "";
$message_type = $_SESSION['challenge_message_type'] ?? "";

// Clear the messages after retrieving them
unset($_SESSION['challenge_message']);
unset($_SESSION['challenge_message_type']);

// Get challenge ID from URL
$challenge_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$challenge_id || $challenge_id < 1) {
    header("Location: challenges.php");
    exit();
}

// Retrieve challenge details
$stmt = $conn->prepare(
    "SELECT challenge_id, lab_type, title, description,
            difficulty, points
     FROM challenges
     WHERE challenge_id = ? AND is_active = 1"
);

if (!$stmt) {
    die("Unable to load challenge.");
}

$stmt->bind_param("i", $challenge_id);
$stmt->execute();

$result = $stmt->get_result();
$challenge = $result->fetch_assoc();

$stmt->close();

if (!$challenge) {
    die("Challenge not found or is no longer available.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($challenge['title']); ?> | CoreX
    </title>

    <link rel="stylesheet" href="challenge.css">
</head>

<body>

    <header class="page-header">
        <h1>Challenge Arena</h1>
        <p>Complete the challenge and earn points!</p>
    </header>

    <main class="container">

        <section class="challenge-card">

            <span class="lab-label">
                <?php echo htmlspecialchars($challenge['lab_type']); ?>
            </span>

            <h2>
                <?php echo htmlspecialchars($challenge['title']); ?>
            </h2>

            <p>
                <?php echo nl2br(htmlspecialchars($challenge['description'])); ?>
            </p>

            <div class="challenge-info">
                <span>
                    Difficulty:
                    <?php echo htmlspecialchars($challenge['difficulty']); ?>
                </span>

                <span>
                    <?php echo (int) $challenge['points']; ?> Points
                </span>
            </div>

            <?php if ($message !== ''): ?>
                <div class="feedback <?php echo htmlspecialchars($message_type); ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="challenge_api.php">

                <input
                    type="hidden"
                    name="challenge_id"
                    value="<?php echo (int) $challenge_id; ?>"
                >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
                >

                <label for="answer">Your Answer:</label>

                <textarea
                    id="answer"
                    name="answer"
                    rows="4"
                    placeholder="Type your answer here..."
                    required
                ></textarea>

                <button type="submit" class="start-button">
                    Submit Answer
                </button>

            </form>

            <p>
                <a href="challenges.php">Back to Challenges</a>
            </p>

        </section>

    </main>

</body>
</html>
