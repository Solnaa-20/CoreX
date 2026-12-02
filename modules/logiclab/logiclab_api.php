<?php
// LogicLab API (modules/logiclab/logiclab_api.php)
//   GET  ?action=list            -> saved circuits for the logged-in user
//   GET  ?action=load&id=N       -> one circuit
//   POST {action:"save", experiment_id?, lab_type:"logic", title, experiment_data}
//   POST {action:"delete", experiment_id}
// Every response: {success, message, data}.
//
// INTEGRATION: config/database.php creates the mysqli connection $conn, and config/auth.php starts the
// session and keeps the logged-in user's id in $_SESSION['user_id']. Both are loaded below.
// DEV MODE: if config/database.php is missing, circuits are saved to logiclab_dev_store.json instead
// (this file is for local testing only and is listed in .gitignore).

session_start();
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$conn = null;
$dbFile = __DIR__ . '/../../config/database.php';
$authFile = __DIR__ . '/../../config/auth.php';
if (is_file($dbFile)) { require_once $dbFile; }
if (is_file($authFile)) { require_once $authFile; }
$devMode = !($conn instanceof mysqli);
if (!$devMode) { $conn->set_charset('utf8mb4'); }

const LAB_TYPE = 'logic';
const GATE_TYPES = ['INPUT', 'OUTPUT', 'AND', 'OR', 'NOT', 'NAND', 'NOR', 'XOR'];
const ARITY = ['INPUT' => 0, 'OUTPUT' => 1, 'NOT' => 1, 'AND' => 2, 'OR' => 2, 'NAND' => 2, 'NOR' => 2, 'XOR' => 2];

function respond(bool $ok, string $msg, $data = null, int $code = 200): void {
    http_response_code($code);
    echo json_encode(['success' => $ok, 'message' => $msg, 'data' => $data]);
    exit;
}

function current_user_id(): int {
    global $devMode;
    if (!empty($_SESSION['user_id'])) { return (int)$_SESSION['user_id']; }
    if ($devMode) { return 1; }                       // dev mode only
    respond(false, 'Please log in to continue.', null, 401);
}

/* ---------- validation of experiment_data ---------- */
function validate_logic_data($d): ?string {
    if (!is_array($d)) return 'Circuit data is missing.';
    foreach (['components', 'connections', 'input_values', 'output_values'] as $k) {
        if (!isset($d[$k]) || !is_array($d[$k])) return "Circuit data is missing '$k'.";
    }
    if (count($d['components']) > 100 || count($d['connections']) > 300) return 'Circuit is too large.';
    $types = [];
    foreach ($d['components'] as $c) {
        if (!is_array($c) || !isset($c['id'], $c['type'], $c['x'], $c['y'])) return 'A component is incomplete.';
        if (!is_string($c['id']) || !preg_match('/^[A-Za-z0-9_-]{1,32}$/', $c['id'])) return 'A component has an invalid id.';
        if (isset($types[$c['id']])) return 'Component ids must be unique.';
        if (!in_array($c['type'], GATE_TYPES, true)) return 'Unsupported component type.';
        if (!is_numeric($c['x']) || !is_numeric($c['y'])) return 'Component position must be numeric.';
        $types[$c['id']] = $c['type'];
    }
    foreach ($d['connections'] as $k) {
        if (!is_array($k) || !isset($k['from_id'], $k['to_id'], $k['to_port'])) return 'A connection is incomplete.';
        if (!isset($types[$k['from_id']], $types[$k['to_id']])) return 'A connection points to a missing component.';
        if ($types[$k['from_id']] === 'OUTPUT' || $types[$k['to_id']] === 'INPUT') return 'A connection has an invalid direction.';
        if (!is_int($k['to_port']) || $k['to_port'] < 0 || $k['to_port'] >= ARITY[$types[$k['to_id']]]) return 'A connection uses an invalid port.';
    }
    foreach (['input_values' => 'INPUT', 'output_values' => 'OUTPUT'] as $field => $need) {
        foreach ($d[$field] as $id => $v) {
            if (!isset($types[$id]) || $types[$id] !== $need) return "'$field' refers to an unknown component.";
            if ($v !== 0 && $v !== 1) return "'$field' values must be 0 or 1.";
        }
    }
    return null;
}

/* ---------- storage: MySQL (experiments table) or dev JSON file ---------- */
function dev_file(): string { return __DIR__ . '/logiclab_dev_store.json'; }
function dev_read(): array { return is_file(dev_file()) ? (json_decode(file_get_contents(dev_file()), true) ?: []) : []; }
function dev_write(array $rows): void { file_put_contents(dev_file(), json_encode(array_values($rows)), LOCK_EX); }

function store_list(int $uid): array {
    global $conn, $devMode;
    if ($devMode) {
        $rows = array_filter(dev_read(), fn($r) => $r['user_id'] === $uid);
        return array_map(fn($r) => ['experiment_id' => $r['experiment_id'], 'title' => $r['title'], 'updated_at' => $r['updated_at']], array_values($rows));
    }
    $lab = LAB_TYPE;
    $st = $conn->prepare('SELECT experiment_id, title, updated_at FROM experiments WHERE user_id = ? AND lab_type = ? ORDER BY updated_at DESC');
    $st->bind_param('is', $uid, $lab);
    $st->execute();
    $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $st->close();
    foreach ($rows as &$r) { $r['experiment_id'] = (int)$r['experiment_id']; }
    unset($r);
    return $rows;
}

function store_get(int $uid, int $id): ?array {
    global $conn, $devMode;
    if ($devMode) {
        foreach (dev_read() as $r) { if ($r['experiment_id'] === $id && $r['user_id'] === $uid) return $r; }
        return null;
    }
    $lab = LAB_TYPE;
    $st = $conn->prepare('SELECT experiment_id, title, experiment_data FROM experiments WHERE experiment_id = ? AND user_id = ? AND lab_type = ?');
    $st->bind_param('iis', $id, $uid, $lab);
    $st->execute();
    $r = $st->get_result()->fetch_assoc();
    $st->close();
    if (!$r) return null;
    $r['experiment_id'] = (int)$r['experiment_id'];
    $r['experiment_data'] = json_decode($r['experiment_data'], true);
    return $r;
}

function store_save(int $uid, ?int $id, string $title, array $data): ?int {
    global $conn, $devMode;
    $now = date('Y-m-d H:i:s');
    if ($devMode) {
        $rows = dev_read();
        if ($id !== null) {
            foreach ($rows as &$r) {
                if ($r['experiment_id'] === $id && $r['user_id'] === $uid) {
                    $r['title'] = $title; $r['experiment_data'] = $data; $r['updated_at'] = $now;
                    dev_write($rows); return $id;
                }
            }
            return null;
        }
        $newId = $rows ? max(array_column($rows, 'experiment_id')) + 1 : 1;
        $rows[] = ['experiment_id' => $newId, 'user_id' => $uid, 'title' => $title, 'experiment_data' => $data, 'updated_at' => $now];
        dev_write($rows); return $newId;
    }
    $json = json_encode($data);
    $lab = LAB_TYPE;
    if ($id !== null) {
        if (!store_get($uid, $id)) return null;       // must exist and belong to this user
        $st = $conn->prepare('UPDATE experiments SET title = ?, experiment_data = ?, updated_at = NOW() WHERE experiment_id = ? AND user_id = ? AND lab_type = ?');
        $st->bind_param('ssiis', $title, $json, $id, $uid, $lab);
        $st->execute();
        $st->close();
        return $id;
    }
    $st = $conn->prepare('INSERT INTO experiments (user_id, lab_type, title, experiment_data, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())');
    $st->bind_param('isss', $uid, $lab, $title, $json);
    $st->execute();
    $newId = (int)$conn->insert_id;
    $st->close();
    return $newId;
}

function store_delete(int $uid, int $id): bool {
    global $conn, $devMode;
    if ($devMode) {
        $rows = dev_read(); $keep = array_filter($rows, fn($r) => !($r['experiment_id'] === $id && $r['user_id'] === $uid));
        if (count($keep) === count($rows)) return false;
        dev_write($keep); return true;
    }
    $lab = LAB_TYPE;
    $st = $conn->prepare('DELETE FROM experiments WHERE experiment_id = ? AND user_id = ? AND lab_type = ?');
    $st->bind_param('iis', $id, $uid, $lab);
    $st->execute();
    $deleted = $st->affected_rows > 0;
    $st->close();
    return $deleted;
}

/* ---------- routing ---------- */
try {
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'GET') {
        $uid = current_user_id();
        $action = $_GET['action'] ?? '';
        if ($action === 'list') respond(true, 'Circuits loaded.', store_list($uid));
        if ($action === 'load') {
            $row = store_get($uid, (int)($_GET['id'] ?? 0));
            if (!$row) respond(false, 'Circuit not found.', null, 404);
            respond(true, 'Circuit loaded.', ['experiment_id' => $row['experiment_id'], 'title' => $row['title'], 'experiment_data' => $row['experiment_data']]);
        }
        respond(false, 'Unknown action.', null, 400);
    }

    if ($method !== 'POST') respond(false, 'Method not allowed.', null, 405);
    // Requiring JSON blocks plain cross-site form posts (basic CSRF protection).
    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) respond(false, 'JSON request required.', null, 415);
    $in = json_decode(file_get_contents('php://input'), true);
    if (!is_array($in)) respond(false, 'Invalid request.', null, 400);
    $uid = current_user_id();

    if (($in['action'] ?? '') === 'save') {
        if (($in['lab_type'] ?? '') !== LAB_TYPE) respond(false, "lab_type must be 'logic'.", null, 422);
        $title = trim((string)($in['title'] ?? ''));
        if ($title === '' || mb_strlen($title) > 100) respond(false, 'Title must be 1 to 100 characters.', null, 422);
        $err = validate_logic_data($in['experiment_data'] ?? null);
        if ($err) respond(false, $err, null, 422);
        $id = isset($in['experiment_id']) && $in['experiment_id'] !== null ? (int)$in['experiment_id'] : null;
        $saved = store_save($uid, $id, $title, $in['experiment_data']);
        if ($saved === null) respond(false, 'Circuit not found.', null, 404);
        respond(true, 'Circuit saved successfully.', ['experiment_id' => $saved]);
    }
    if (($in['action'] ?? '') === 'delete') {
        if (!store_delete($uid, (int)($in['experiment_id'] ?? 0))) respond(false, 'Circuit not found.', null, 404);
        respond(true, 'Circuit deleted.');
    }
    respond(false, 'Unknown action.', null, 400);
} catch (Throwable $e) {
    error_log('LogicLab API: ' . $e->getMessage());
    respond(false, 'Something went wrong on the server.', null, 500);
}
