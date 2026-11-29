
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

// Check if the student is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../core/login.php");
    exit();
}

// Create a CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user_id = (int) $_SESSION['user_id'];
$message = "";
$message_type = "";

// Get the challenge ID
$challenge_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $challenge_id = filter_input(INPUT_POST, 'challenge_id', FILTER_VALIDATE_INT);

    // Check the CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid request. Please refresh the page and try again.");
    }
}

if (!$challenge_id || $challenge_id < 1) {
    header("Location: challenges.php");
    exit();
}

// Retrieve the selected challenge
$stmt = $conn->prepare(
    "SELECT challenge_id, lab_type, title, description,
            difficulty, points, answer_data
     FROM challenges
     WHERE challenge_id = ? AND is_active = 1"
);

if (!$stmt) {
    die("Unable to load the challenge.");
}

$stmt->bind_param("i", $challenge_id);
$stmt->execute();

$result = $stmt->get_result();
$challenge = $result->fetch_assoc();

$stmt->close();

if (!$challenge) {
    die("Challenge not found or is no longer available.");
}

// Process the submitted answer
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_answer = trim($_POST['answer'] ?? '');

    if ($student_answer === '') {
        $message = "Please enter an answer.";
        $message_type = "error";

    } else {

        // Decode the expected answer stored in the database
        $answer_data = json_decode($challenge['answer_data'], true);

        if (
            !is_array($answer_data) ||
            ($answer_data['type'] ?? '') !== 'text' ||
            !isset($answer_data['answer'])
        ) {
            $message = "This challenge is not configured correctly.";
            $message_type = "error";

        } else {

            // Compare answers without considering capitalisation
            $correct_answer = strtolower(trim((string)$answer_data['answer']));
            $submitted_answer = strtolower($student_answer);

            $is_correct = ($submitted_answer === $correct_answer);

            // Award points for every correct attempt
            
// Award points for every correct attempt
$score = $is_correct ? (int)$challenge['points'] : 0;

// Store the student's submitted answer in the result column
$result_text = $student_answer;

// Save the submission
$insert = $conn->prepare(
    "INSERT INTO submissions
     (user_id, challenge_id, result, score)
     VALUES (?, ?, ?, ?)"
);

if (!$insert) {
    die("Unable to save your submission.");
}

$insert->bind_param(
    "iisi",
    $user_id,
    $challenge_id,
    $result_text,
    $score
);

if ($insert->execute()) {

    if ($is_correct) {
        $message = "Correct answer! You earned " . $score . " points!";
        $message_type = "success";
    } else {
        $message = "Incorrect answer. Please try again!";
        $message_type = "error";
    }

} else {
    $message = "Your submission could not be saved. Please try again.";
    $message_type = "error";
}

$insert->close();
        }
    }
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
                    <?php echo (int)$challenge['points']; ?> points
                </span>
            </div>

            <?php if ($message !== ''): ?>
                <div class="feedback <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="challenge_api.php?id=<?php echo (int)$challenge_id; ?>">

                <input
                    type="hidden"
                    name="challenge_id"
                    value="<?php echo (int)$challenge_id; ?>"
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
