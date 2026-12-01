
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

// Make sure the student is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../core/login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: challenges.php");
    exit();
}

// Check CSRF token
if (
    !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    die("Invalid request. Please refresh the page and try again.");
}

// Get submitted information
$challenge_id = filter_input(INPUT_POST, 'challenge_id', FILTER_VALIDATE_INT);
$student_answer = trim($_POST['answer'] ?? '');

if (!$challenge_id || $challenge_id < 1) {
    die("Invalid challenge selected.");
}

if ($student_answer === '') {
    $_SESSION['challenge_message'] = "Please enter an answer.";
    $_SESSION['challenge_message_type'] = "error";

    header("Location: challenge.php?id=" . $challenge_id);
    exit();
}

// Retrieve the correct challenge and expected answer
$stmt = $conn->prepare(
    "SELECT points, answer_data
     FROM challenges
     WHERE challenge_id = ? AND is_active = 1"
);

if (!$stmt) {
    die("Unable to check this challenge.");
}

$stmt->bind_param("i", $challenge_id);
$stmt->execute();

$result = $stmt->get_result();
$challenge = $result->fetch_assoc();

$stmt->close();

if (!$challenge) {
    die("Challenge not found.");
}

// Decode the expected answer
$answer_data = json_decode($challenge['answer_data'], true);

if (
    !is_array($answer_data) ||
    ($answer_data['type'] ?? '') !== 'text' ||
    !isset($answer_data['answer'])
) {
    die("This challenge is not configured correctly.");
}

// Compare answers without considering capitalisation
$correct_answer = strtolower(trim((string) $answer_data['answer']));
$submitted_answer = strtolower($student_answer);

$is_correct = ($submitted_answer === $correct_answer);

// Award points for every correct attempt
$score = $is_correct ? (int) $challenge['points'] : 0;

// Save the submitted answer and score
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
    $student_answer,
    $score
);



if ($insert->execute()) {

    if ($is_correct) {

        $_SESSION['challenge_message'] =
            "Correct answer! You earned " . $score . " points!";

        $_SESSION['challenge_message_type'] = "success";

        // Get the student's total points and correct attempts
        $stats = $conn->prepare(
            "SELECT
                COUNT(CASE WHEN score > 0 THEN 1 END) AS correct_attempts,
                COALESCE(SUM(score), 0) AS total_points
             FROM submissions
             WHERE user_id = ?"
        );

        $stats->bind_param("i", $user_id);
        $stats->execute();

        $student_stats = $stats->get_result()->fetch_assoc();
        $stats->close();

        $correct_attempts = (int)$student_stats['correct_attempts'];
        $total_points = (int)$student_stats['total_points'];

        // Check achievement requirements
        $achievements = [];

        if ($correct_attempts >= 1) {
            $achievements[] = 1; // First Challenge Completed
        }

        if ($total_points >= 100) {
            $achievements[] = 2; // Century Club
        }

        if ($correct_attempts >= 5) {
            $achievements[] = 3; // Challenge Master
        }

        if ($total_points >= 500) {
            $achievements[] = 4; // Challenge Champion
        }

        // Save newly unlocked achievements
        if (!empty($achievements)) {

            $unlock = $conn->prepare(
                "INSERT IGNORE INTO user_achievements
                 (user_id, achievement_id)
                 VALUES (?, ?)"
            );

            foreach ($achievements as $achievement_id) {

                $unlock->bind_param(
                    "ii",
                    $user_id,
                    $achievement_id
                );

                $unlock->execute();
            }

            $unlock->close();
        }

    } else {

        $_SESSION['challenge_message'] =
            "Incorrect answer. Please try again!";

        $_SESSION['challenge_message_type'] = "error";

    }

} else {

    $message = "Your submission could not be saved. Please try again.";
    $message_type = "error";

}



$insert->close();

// Return to the challenge page
header("Location: challenge.php?id=" . $challenge_id);
exit();
?>
