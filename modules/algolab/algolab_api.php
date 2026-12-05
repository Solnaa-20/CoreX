<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../../config/database.php";

$authPath = __DIR__ . "/../../config/auth.php";
if (file_exists($authPath)) {
    require_once $authPath;
}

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

    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($conn) || !($conn instanceof mysqli)) {
    sendResponse(503, false, "CoreX database connection is not configured.");
}

if ($conn->connect_error) {
    sendResponse(500, false, "Database connection failed.");
}

if (!$conn->set_charset("utf8mb4")) {
    sendResponse(500, false, "Could not configure database character encoding.");
}

if (!isset($_SESSION["user_id"]) || !is_numeric($_SESSION["user_id"]) || (int)$_SESSION["user_id"] < 1) {
    sendResponse(401, false, "Please log in to access AlgoLab experiments.");
}

$userId = (int)$_SESSION["user_id"];
$method = $_SERVER["REQUEST_METHOD"];
$rawInput = file_get_contents("php://input");
$parsedInput = json_decode($rawInput ?: "", true);
$input = is_array($parsedInput) ? $parsedInput : [];
$action = $_GET["action"] ?? ($input["action"] ?? "");

$allowedAlgorithms = ["bubble_sort", "selection_sort", "linear_search", "binary_search"];

if ($method === "GET" && $action === "list") {
    $stmt = $conn->prepare(
        "SELECT experiment_id, user_id, lab_type, title, experiment_data, created_at, updated_at
         FROM experiments
         WHERE user_id = ? AND lab_type = 'algorithm'
         ORDER BY created_at DESC"
    );
    if (!$stmt) {
        sendResponse(500, false, "Could not prepare database query: " . $conn->error);
    }

    $stmt->bind_param("i", $userId);
    if (!$stmt->execute()) {
        $stmt->close();
        sendResponse(500, false, "Could not retrieve experiments.");
    }

    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $row["experiment_id"] = (int)$row["experiment_id"];
        $row["user_id"] = (int)$row["user_id"];
        $decoded = json_decode($row["experiment_data"], true);
        $row["experiment_data"] = is_array($decoded) ? $decoded : [];
        $rows[] = $row;
    }
    $stmt->close();

    sendResponse(200, true, "AlgoLab experiments retrieved successfully.", [
        "experiments" => $rows
    ]);
}

if ($method === "POST" && $action === "save") {
    $title = isset($input["title"]) && is_string($input["title"]) ? trim($input["title"]) : "";
    $expData = $input["experiment_data"] ?? null;

    if ($title === "" || strlen($title) > 100) {
        sendResponse(400, false, "Experiment title must be between 1 and 100 characters.");
    }

    if (!is_array($expData) || !in_array($expData["algorithm"] ?? "", $allowedAlgorithms, true)) {
        sendResponse(400, false, "Invalid algorithm specified.");
    }

    if (!isset($expData["dataset"]) || !is_array($expData["dataset"]) || count($expData["dataset"]) === 0 || count($expData["dataset"]) > 30) {
        sendResponse(400, false, "Dataset must contain between 1 and 30 numeric items.");
    }

    foreach ($expData["dataset"] as $val) {
        if (!is_int($val) && !is_float($val)) {
            sendResponse(400, false, "All dataset elements must be numeric.");
        }
    }

    $sanitizedPayload = [
        "algorithm"    => $expData["algorithm"],
        "dataset"      => array_values($expData["dataset"]),
        "target_value" => isset($expData["target_value"]) && is_numeric($expData["target_value"]) ? (float)$expData["target_value"] : null,
        "speed_ms"     => isset($expData["speed_ms"]) ? (int)$expData["speed_ms"] : 500,
        "last_metrics" => is_array($expData["last_metrics"] ?? null) ? $expData["last_metrics"] : null
    ];

    $jsonPayload = json_encode($sanitizedPayload, JSON_UNESCAPED_UNICODE);
    if ($jsonPayload === false) {
        sendResponse(400, false, "Experiment data could not be encoded.");
    }

    $labType = "algorithm";
    $stmt = $conn->prepare(
        "INSERT INTO experiments (user_id, lab_type, title, experiment_data) VALUES (?, ?, ?, ?)"
    );
    if (!$stmt) {
        sendResponse(500, false, "Could not prepare experiment save: " . $conn->error);
    }

    $stmt->bind_param("isss", $userId, $labType, $title, $jsonPayload);
    if (!$stmt->execute()) {
        $errMsg = $stmt->error;
        $stmt->close();
        sendResponse(500, false, "Experiment could not be saved: " . $errMsg);
    }

    $newId = (int)$stmt->insert_id;
    $stmt->close();

    sendResponse(201, true, "Experiment saved successfully.", [
        "experiment_id" => $newId,
        "user_id" => $userId,
        "lab_type" => $labType,
        "title" => $title,
        "experiment_data" => $sanitizedPayload
    ]);
}

if ($method === "POST" && $action === "delete") {
    $experimentId = isset($input["experiment_id"]) ? (int)$input["experiment_id"] : 0;
    if ($experimentId <= 0) {
        sendResponse(400, false, "Invalid experiment ID.");
    }

    $stmt = $conn->prepare(
        "DELETE FROM experiments WHERE experiment_id = ? AND user_id = ? AND lab_type = 'algorithm'"
    );
    if (!$stmt) {
        sendResponse(500, false, "Could not prepare experiment delete: " . $conn->error);
    }

    $stmt->bind_param("ii", $experimentId, $userId);
    if (!$stmt->execute()) {
        $stmt->close();
        sendResponse(500, false, "Could not delete experiment.");
    }

    $affected = $stmt->affected_rows;
    $stmt->close();

    if ($affected === 0) {
        sendResponse(404, false, "Experiment not found or access denied.");
    }

    sendResponse(200, true, "Experiment deleted successfully.", [
        "experiment_id" => $experimentId
    ]);
}

sendResponse(405, false, "Unsupported request method or action.");