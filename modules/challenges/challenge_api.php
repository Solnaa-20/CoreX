
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

// Redirect back to the challenge with a feedback message
function returnToChallenge($challenge_id, $message, $type)
{
    $_SESSION['challenge_message'] = $message;
    $_SESSION['challenge_message_type'] = $type;

    header("Location: challenge.php?id=" . (int)$challenge_id);
    exit();
}

// Make sure the student is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../core/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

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
    header("Location: challenges.php");
    exit();
}

if ($student_answer === '') {
    returnToChallenge(
        $challenge_id,
        "Please enter an answer.",
        "error"
    );
}

// Retrieve the challenge and expected answer
$stmt = $conn->prepare(
    "SELECT points, answer_data
     FROM challenges
     WHERE challenge_id = ? AND is_active = 1"
);

if (!$stmt) {
    returnToChallenge(
        $challenge_id,
        "Unable to check this challenge. Please try again.",
        "error"
    );
}

$stmt->bind_param("i", $challenge_id);
$stmt->execute();

$result = $stmt->get_result();
$challenge = $result->fetch_assoc();

$stmt->close();

if (!$challenge) {
    returnToChallenge(
        $challenge_id,
        "Challenge not found or no longer active.",
        "error"
    );
}


 // Decode the answer configuration
$answer_data = json_decode($challenge['answer_data'], true);

if (
    !is_array($answer_data) ||
    !isset($answer_data['type'], $answer_data['answer'])
) {
    returnToChallenge(
        $challenge_id,
        "This challenge is not configured correctly.",
        "error"
    );
}

$answer_type = $answer_data['type'];
$correct_answer = trim((string)$answer_data['answer']);

$correct_normalized = preg_replace('/\s+/', ' ', $correct_answer);
$submitted_normalized = preg_replace('/\s+/', ' ', $student_answer);

$is_correct = false;

// TYPE 1: Ordinary text answers
if ($answer_type === 'text') {

    // If the expected answer is binary, validate its format
    if (preg_match('/^[01]{8}(?:\s+[01]{8})*$/', $correct_answer)) {

        $binary_pattern = '/^\s*[01]{8}(?:\s+[01]{8})*\s*$/';

        if (!preg_match($binary_pattern, $student_answer)) {
            returnToChallenge(
                $challenge_id,
                "Enter binary using complete 8-bit groups separated by spaces.",
                "error"
            );
        }

        $correct_normalized = preg_replace(
            '/\s+/',
            ' ',
            trim($correct_answer)
        );

        $submitted_normalized = preg_replace(
            '/\s+/',
            ' ',
            trim($student_answer)
        );

        $is_correct = (
            $submitted_normalized === $correct_normalized
        );

    } else {

        // Normal text: ignore capitalisation and repeated spaces
        $is_correct = (
            strtolower($submitted_normalized) ===
            strtolower($correct_normalized)
        );
    }

// TYPE 2: Binary input that must decode into text
} elseif ($answer_type === 'binary_to_text') {

    $binary_pattern = '/^\s*[01]{8}(?:\s+[01]{8})*\s*$/';

    if (!preg_match($binary_pattern, $student_answer)) {
        returnToChallenge(
            $challenge_id,
            "Enter binary using complete 8-bit groups separated by spaces.",
            "error"
        );
    }

    // Convert each 8-bit binary group into an ASCII character
    $groups = preg_split('/\s+/', trim($student_answer));
    $decoded_text = '';

    foreach ($groups as $group) {
        $decoded_text .= chr(bindec($group));
    }
$decoded_normalized = preg_replace(
    '/\s+/',
    ' ',
    strtolower(trim($decoded_text))
);

$correct_text_normalized = preg_replace(
    '/\s+/',
    ' ',
    strtolower(trim($correct_answer))
);

$is_correct = (
    $decoded_normalized === $correct_text_normalized
);

} else {

    returnToChallenge(
        $challenge_id,
        "This challenge uses an unsupported answer type.",
        "error"
    );
}


$score = $is_correct ? (int)$challenge['points'] : 0;

// Save the submitted answer and score
$insert = $conn->prepare(
    "INSERT INTO submissions
     (user_id, challenge_id, result, score)
     VALUES (?, ?, ?, ?)"
);

if (!$insert) {
    returnToChallenge(
        $challenge_id,
        "Unable to save your submission. Please try again.",
        "error"
    );
}

$insert->bind_param(
    "iisi",
    $user_id,
    $challenge_id,
    $student_answer,
    $score
);

if (!$insert->execute()) {
    $insert->close();

    returnToChallenge(
        $challenge_id,
        "Your submission could not be saved. Please try again.",
        "error"
    );
}

$insert->close();

// Read optional hint and explanation from answer_data
$hint = trim((string)($answer_data['hint'] ?? ''));
$explanation = trim((string)($answer_data['explanation'] ?? ''));

if ($is_correct) {

    $message = "Correct answer! You earned " . $score . " points!";

    if ($explanation !== '') {
        $message .= " " . $explanation;
    }

    $_SESSION['challenge_message'] = $message;
    $_SESSION['challenge_message_type'] = "success";

    // Get the student's total points and correct attempts
    $stats = $conn->prepare(
        "SELECT
            COUNT(CASE WHEN score > 0 THEN 1 END) AS correct_attempts,
            COALESCE(SUM(score), 0) AS total_points
         FROM submissions
         WHERE user_id = ?"
    );

    if ($stats) {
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

            if ($unlock) {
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
        }
    }

} else {

    $message = "Incorrect answer. Please try again!";

    if ($hint !== '') {
        $message .= " Hint: " . $hint;
    }

    $_SESSION['challenge_message'] = $message;
    $_SESSION['challenge_message_type'] = "error";
}

// Return to the challenge page
header("Location: challenge.php?id=" . $challenge_id);
exit();
?>
