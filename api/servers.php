<?php
/**
 * Servers API
 *
 * GET               — list enabled servers (public)
 * GET  ?admin=1     — list all servers (admin)
 * POST              — add server (admin, JSON body)
 * PUT  ?id=X        — update server (admin, JSON body)
 * DELETE ?id=X      — delete server (admin)
 * PATCH ?id=X&enabled=0|1 — toggle enabled (admin)
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../db/database.php';
require_once __DIR__ . '/../admin/api_auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

// ── GET ──────────────────────────────────────────────────────────────────────
if ($method === 'GET') {
    $isAdmin = !empty($_GET['admin']) && !empty($_SESSION['admin_id']);
    if ($isAdmin) {
        $stmt = $db->query("SELECT * FROM servers ORDER BY display_order ASC, id ASC");
    } else {
        $stmt = $db->query("SELECT * FROM servers WHERE enabled = 1 ORDER BY display_order ASC, id ASC");
    }
    echo json_encode(['success' => true, 'servers' => $stmt->fetchAll()]);
    exit;
}

// All mutation endpoints require admin
requireAdminApi();
verifyCsrf();

// ── POST (create) ─────────────────────────────────────────────────────────────
if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true) ?? [];
    $name    = trim($data['name'] ?? '');
    if ($name === '') { http_response_code(422); echo json_encode(['error' => 'Name is required']); exit; }

    $stmt = $db->prepare("
        INSERT INTO servers (name, game_type, icon, ip, description, max_players, enabled, display_order, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)
    ");
    $stmt->execute([
        $name,
        trim($data['game_type'] ?? ''),
        trim($data['icon'] ?? '🖥️'),
        trim($data['ip'] ?? '') ?: null,
        trim($data['description'] ?? ''),
        (int)($data['max_players'] ?? 0),
        isset($data['enabled']) ? (int)(bool)$data['enabled'] : 1,
        (int)($data['display_order'] ?? 0),
    ]);
    $id = $db->lastInsertId();
    $server = $db->prepare("SELECT * FROM servers WHERE id = ?");
    $server->execute([$id]);
    echo json_encode(['success' => true, 'server' => $server->fetch()]);
    exit;
}

// ── PATCH (toggle enabled) ─────────────────────────────────────────────────
if ($method === 'PATCH') {
    $id      = (int)($_GET['id'] ?? 0);
    $enabled = isset($_GET['enabled']) ? (int)(bool)$_GET['enabled'] : null;
    if (!$id || $enabled === null) { http_response_code(400); echo json_encode(['error' => 'Missing id or enabled']); exit; }
    $stmt = $db->prepare("UPDATE servers SET enabled=?, updated_at=CURRENT_TIMESTAMP WHERE id=?");
    $stmt->execute([$enabled, $id]);
    echo json_encode(['success' => true]);
    exit;
}

// ── PUT (update) ──────────────────────────────────────────────────────────────
if ($method === 'PUT') {
    $id   = (int)($_GET['id'] ?? 0);
    $data = json_decode(file_get_contents('php://input'), true) ?? [];
    if (!$id) { http_response_code(400); echo json_encode(['error' => 'Missing id']); exit; }

    $existing = $db->prepare("SELECT id FROM servers WHERE id = ?");
    $existing->execute([$id]);
    if (!$existing->fetch()) { http_response_code(404); echo json_encode(['error' => 'Not found']); exit; }

    $name = trim($data['name'] ?? '');
    if ($name === '') { http_response_code(422); echo json_encode(['error' => 'Name is required']); exit; }

    $stmt = $db->prepare("
        UPDATE servers
        SET name=?, game_type=?, icon=?, ip=?, description=?, max_players=?, enabled=?, display_order=?, updated_at=CURRENT_TIMESTAMP
        WHERE id=?
    ");
    $stmt->execute([
        $name,
        trim($data['game_type'] ?? ''),
        trim($data['icon'] ?? '🖥️'),
        trim($data['ip'] ?? '') ?: null,
        trim($data['description'] ?? ''),
        (int)($data['max_players'] ?? 0),
        isset($data['enabled']) ? (int)(bool)$data['enabled'] : 1,
        (int)($data['display_order'] ?? 0),
        $id,
    ]);
    $server = $db->prepare("SELECT * FROM servers WHERE id = ?");
    $server->execute([$id]);
    echo json_encode(['success' => true, 'server' => $server->fetch()]);
    exit;
}

// ── DELETE ────────────────────────────────────────────────────────────────────
if ($method === 'DELETE') {
    $id = (int)($_GET['id'] ?? 0);
    if (!$id) { http_response_code(400); echo json_encode(['error' => 'Missing id']); exit; }
    $stmt = $db->prepare("DELETE FROM servers WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
