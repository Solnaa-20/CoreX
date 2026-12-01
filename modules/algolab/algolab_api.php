<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$dbConfigPath = __DIR__ . '/../../config/database.php';
if (file_exists($dbConfigPath)) {
    require_once $dbConfigPath;
} else {
    $host = '127.0.0.1';
    $db   = 'corex';
    $user = 'root';
    $pass = '';
    $charset = 'utf8mb4';
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database connection failed.',
            'data' => null
        ]);
        exit;
    }
}

$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
if ($userId <= 0) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized. Please log in to access AlgoLab experiments.',
        'data' => null
    ]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $_GET['action'] ?? ($input['action'] ?? '');

$allowedAlgorithms = ['bubble_sort', 'selection_sort', 'linear_search', 'binary_search'];

if ($method === 'GET' && $action === 'list') {
    $stmt = $pdo->prepare(
        "SELECT experiment_id, user_id, lab_type, title, experiment_data, created_at, updated_at
         FROM experiments
         WHERE user_id = :user_id AND lab_type = 'algorithm'
         ORDER BY updated_at DESC"
    );
    $stmt->execute([':user_id' => $userId]);
    $rows = $stmt->fetchAll();

    foreach ($rows as &$row) {
        $row['experiment_id'] = (int)$row['experiment_id'];
        $row['user_id'] = (int)$row['user_id'];
        $row['experiment_data'] = json_decode($row['experiment_data'], true);
    }

    echo json_encode([
        'success' => true,
        'message' => 'AlgoLab experiments retrieved.',
        'data' => ['experiments' => $rows]
    ]);
    exit;
}

if ($method === 'POST' && $action === 'save') {
    $title = trim((string)($input['title'] ?? ''));
    $expData = $input['experiment_data'] ?? null;

    if ($title === '' || strlen($title) > 120) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Experiment title must be between 1 and 120 characters.',
            'data' => null
        ]);
        exit;
    }

    if (!is_array($expData) || !in_array($expData['algorithm'] ?? '', $allowedAlgorithms, true)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid algorithm specified.',
            'data' => null
        ]);
        exit;
    }

    if (!isset($expData['dataset']) || !is_array($expData['dataset']) || count($expData['dataset']) === 0 || count($expData['dataset']) > 30) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Dataset must contain between 1 and 30 numeric items.',
            'data' => null
        ]);
        exit;
    }

    foreach ($expData['dataset'] as $val) {
        if (!is_int($val) && !is_float($val)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'All dataset elements must be numeric.',
                'data' => null
            ]);
            exit;
        }
    }

    $sanitizedPayload = [
        'algorithm'    => $expData['algorithm'],
        'dataset'      => array_values($expData['dataset']),
        'target_value' => isset($expData['target_value']) && is_numeric($expData['target_value']) ? (float)$expData['target_value'] : null,
        'speed_ms'     => isset($expData['speed_ms']) ? (int)$expData['speed_ms'] : 500,
        'last_metrics' => is_array($expData['last_metrics'] ?? null) ? $expData['last_metrics'] : null
    ];

    $jsonPayload = json_encode($sanitizedPayload);

    $stmt = $pdo->prepare(
        "INSERT INTO experiments (user_id, lab_type, title, experiment_data, created_at, updated_at)
         VALUES (:user_id, 'algorithm', :title, :experiment_data, NOW(), NOW())"
    );
    $stmt->execute([
        ':user_id' => $userId,
        ':title' => $title,
        ':experiment_data' => $jsonPayload
    ]);

    $newId = (int)$pdo->lastInsertId();

    echo json_encode([
        'success' => true,
        'message' => 'Experiment saved successfully.',
        'data' => ['experiment_id' => $newId]
    ]);
    exit;
}

if ($method === 'POST' && $action === 'delete') {
    $experimentId = (int)($input['experiment_id'] ?? 0);
    if ($experimentId <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid experiment ID.',
            'data' => null
        ]);
        exit;
    }

    $stmt = $pdo->prepare(
        "DELETE FROM experiments WHERE experiment_id = :experiment_id AND user_id = :user_id AND lab_type = 'algorithm'"
    );
    $stmt->execute([
        ':experiment_id' => $experimentId,
        ':user_id' => $userId
    ]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Experiment not found or access denied.',
            'data' => null
        ]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Experiment deleted successfully.',
        'data' => ['experiment_id' => $experimentId]
    ]);
    exit;
}

http_response_code(405);
echo json_encode([
    'success' => false,
    'message' => 'Unsupported request method or action.',
    'data' => null
]);