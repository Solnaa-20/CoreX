
<?php
/**
 * CoreX - CipherLab API
 *
 * Responsibilities:
 * - Save CipherLab experiments (POST)
 * - Retrieve the logged-in user's experiments (GET)
 *
 * Database table: experiments
 *
 * Shared dependencies:
 * - config/database.php
 * - config/auth.php
 *
 * Expected shared connection: $conn (MySQLi)
 * Expected authenticated session: $_SESSION['user_id']
 */

// ==========================================
// 1. START SESSION AND SET RESPONSE TYPE
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json; charset=UTF-8");

// ==========================================
// 2. LOAD SHARED COREX CONFIGURATION
// ==========================================

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/auth.php";

// ==========================================
// 3. API RESPONSE FUNCTION
// ==========================================

function sendResponse($statusCode, $success, $message, $data = null)
{
    http_response_code($statusCode);

    $response = [
        "success" => $success,
        "message" => $message
    ];

    if ($data !== null) {
        $response["data"] = $data;
    }

    echo json_encode($response);
    exit;
}

// ==========================================
// 4. CHECK DATABASE CONNECTION
// ==========================================

// The shared database.php must create
// a MySQLi connection called $conn.

if (!isset($conn) || !($conn instanceof mysqli)) {
    sendResponse(
        503,
        false,
        "CoreX database connection is not configured. Please contact the platform administrator."
    );
}

if ($conn->connect_error) {
    sendResponse(500, false, "Database connection failed.");
}

if (!$conn->set_charset("utf8mb4")) {
    sendResponse(500, false, "Could not configure database character encoding.");
}

// ==========================================
// 5. CHECK USER AUTHENTICATION
// ==========================================

// The user ID comes from the PHP session.
// Never accept a user ID directly from the browser.

if (
    !isset($_SESSION["user_id"]) ||
    !is_numeric($_SESSION["user_id"]) ||
    (int) $_SESSION["user_id"] < 1
) {
    sendResponse(
        401,
        false,
        "Please log in to access CipherLab experiments."
    );
}

$userId = (int) $_SESSION["user_id"];

// ==========================================
// 6. CHECK REQUEST METHOD
// ==========================================

$requestMethod = $_SERVER["REQUEST_METHOD"];

if (!in_array($requestMethod, ["GET", "POST"], true)) {
    header("Allow: GET, POST");

    sendResponse(
        405,
        false,
        "Method not allowed. Use GET or POST."
    );
}

// ==========================================
// 7. GET - RETRIEVE EXPERIMENTS
// ==========================================

if ($requestMethod === "GET") {

    // Optional experiment ID
    $experimentId = isset($_GET["id"])
        ? filter_var($_GET["id"], FILTER_VALIDATE_INT)
        : null;

    // Validate the supplied ID
    if (
        isset($_GET["id"]) &&
        ($experimentId === false || $experimentId < 1)
    ) {
        sendResponse(400, false, "Invalid experiment ID.");
    }

    // --------------------------------------
    // 7A. RETRIEVE ONE EXPERIMENT
    // --------------------------------------

    if ($experimentId !== null) {

        $sql = "
            SELECT
                experiment_id,
                lab_type,
                title,
                experiment_data,
                created_at,
                updated_at
            FROM experiments
            WHERE experiment_id = ?
              AND user_id = ?
              AND lab_type = 'cipherlab'
            LIMIT 1
        ";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            sendResponse(500, false, "Could not prepare database query.");
        }

        $stmt->bind_param("ii", $experimentId, $userId);

    } else {

        // --------------------------------------
        // 7B. RETRIEVE ALL USER EXPERIMENTS
        // --------------------------------------

        $sql = "
            SELECT
                experiment_id,
                lab_type,
                title,
                experiment_data,
                created_at,
                updated_at
            FROM experiments
            WHERE user_id = ?
              AND lab_type = 'cipherlab'
            ORDER BY created_at DESC
        ";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            sendResponse(500, false, "Could not prepare database query.");
        }

        $stmt->bind_param("i", $userId);
    }

    // --------------------------------------
    // 7C. EXECUTE QUERY
    // --------------------------------------

    if (!$stmt->execute()) {
        $stmt->close();

        sendResponse(500, false, "Could not retrieve experiments.");
    }

    $result = $stmt->get_result();

    if ($result === false) {
        $stmt->close();

        sendResponse(500, false, "Could not read experiment records.");
    }

    $experiments = [];

    // --------------------------------------
    // 7D. PROCESS RETRIEVED RECORDS
    // --------------------------------------

    while ($row = $result->fetch_assoc()) {

        // Convert stored JSON into a PHP array
        $decodedData = json_decode(
            $row["experiment_data"],
            true
        );

        // Check whether the stored JSON is valid
        if (json_last_error() !== JSON_ERROR_NONE) {
            $stmt->close();

            sendResponse(
                500,
                false,
                "Stored experiment data is invalid."
            );
        }

        $row["experiment_data"] = $decodedData;

        $experiments[] = $row;
    }

    $stmt->close();

    // --------------------------------------
    // 7E. CHECK IF REQUESTED EXPERIMENT EXISTS
    // --------------------------------------

    if ($experimentId !== null && count($experiments) === 0) {
        sendResponse(404, false, "Experiment not found.");
    }

    // --------------------------------------
    // 7F. RETURN EXPERIMENTS
    // --------------------------------------

    sendResponse(
        200,
        true,
        "CipherLab experiments retrieved successfully.",
        $experiments
    );
}

// ==========================================
// 8. POST - SAVE A NEW EXPERIMENT
// ==========================================

if ($requestMethod === "POST") {

    // --------------------------------------
    // 8A. READ JSON REQUEST BODY
    // --------------------------------------

    $rawInput = file_get_contents("php://input");

    $input = json_decode($rawInput, true);

    if (!is_array($input) || json_last_error() !== JSON_ERROR_NONE) {
        sendResponse(400, false, "Invalid JSON request body.");
    }

    // --------------------------------------
    // 8B. VALIDATE REQUIRED FIELDS
    // --------------------------------------

    $title = isset($input["title"]) && is_string($input["title"])
        ? trim($input["title"])
        : "";

    $experimentData = $input["experiment_data"] ?? null;

    if ($title === "") {
        sendResponse(400, false, "Experiment title is required.");
    }

    if (strlen($title) > 100) {
        sendResponse(
            400,
            false,
            "Experiment title must not exceed 100 characters."
        );
    }

    if (!is_array($experimentData) || empty($experimentData)) {
        sendResponse(400, false, "Valid experiment data is required.");
    }

    // --------------------------------------
    // 8C. VALIDATE CIPHER TYPE
    // --------------------------------------

    $allowedCiphers = [
        "caesar",
        "substitution",
        "binary"
    ];

    $cipherType = $experimentData["cipher"] ?? "";

    if (!in_array($cipherType, $allowedCiphers, true)) {
        sendResponse(
            400,
            false,
            "Invalid CipherLab experiment type."
        );
    }

    // --------------------------------------
    // 8D. CONVERT EXPERIMENT DATA TO JSON
    // --------------------------------------

    $experimentJson = json_encode(
        $experimentData,
        JSON_UNESCAPED_UNICODE
    );

    if ($experimentJson === false) {
        sendResponse(
            400,
            false,
            "Experiment data could not be encoded."
        );
    }

    // --------------------------------------
    // 8E. INSERT EXPERIMENT INTO DATABASE
    // --------------------------------------

    $labType = "cipherlab";

    $sql = "
        INSERT INTO experiments
            (user_id, lab_type, title, experiment_data)
        VALUES
            (?, ?, ?, ?)
    ";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        sendResponse(
            500,
            false,
            "Could not prepare experiment save."
        );
    }

    $stmt->bind_param(
        "isss",
        $userId,
        $labType,
        $title,
        $experimentJson
    );

    if (!$stmt->execute()) {
        $stmt->close();

        sendResponse(
            500,
            false,
            "Experiment could not be saved."
        );
    }

    $newExperimentId = $stmt->insert_id;

    $stmt->close();

    // --------------------------------------
    // 8F. RETURN SUCCESS RESPONSE
    // --------------------------------------

    sendResponse(
        201,
        true,
        "CipherLab experiment saved successfully.",
        [
            "experiment_id" => $newExperimentId,
            "user_id" => $userId,
            "lab_type" => $labType,
            "title" => $title,
            "experiment_data" => $experimentData
        ]
    );
}

?>
