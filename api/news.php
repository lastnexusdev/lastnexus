<?php
/**
 * News API
 *
 * GET  ?limit=N          — list published articles (public)
 * GET  ?id=X             — single published article (public)
 * GET  ?admin=1          — list all articles including drafts (admin)
 * POST                   — create article (admin, JSON body)
 * PUT  ?id=X             — update article (admin, JSON body)
 * DELETE ?id=X           — delete article (admin)
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../db/database.php';
require_once __DIR__ . '/../admin/api_auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

// ── GET ──────────────────────────────────────────────────────────────────────
if ($method === 'GET') {
    $isAdmin = !empty($_GET['admin']) && !empty($_SESSION['admin_id']);

    // Single article
    if (!empty($_GET['id'])) {
        $id = (int)$_GET['id'];
        $where = $isAdmin ? '' : "AND status = 'published'";
        $stmt = $db->prepare("SELECT * FROM news WHERE id = ? $where");
        $stmt->execute([$id]);
        $article = $stmt->fetch();
        if ($article) {
            echo json_encode(['success' => true, 'article' => $article]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Article not found']);
        }
        exit;
    }

    // List
    $limit = min((int)($_GET['limit'] ?? 20), 100);
    if ($isAdmin) {
        $stmt = $db->prepare("SELECT * FROM news ORDER BY created_at DESC LIMIT ?");
    } else {
        $stmt = $db->prepare("SELECT * FROM news WHERE status = 'published' ORDER BY published_at DESC LIMIT ?");
    }
    $stmt->execute([$limit]);
    $articles = $stmt->fetchAll();
    echo json_encode(['success' => true, 'articles' => $articles]);
    exit;
}

// All mutation endpoints require admin session
requireAdminApi();
verifyCsrf();

// ── POST (create) ─────────────────────────────────────────────────────────────
if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true) ?? [];
    $title   = trim($data['title'] ?? '');
    $content = trim($data['content'] ?? '');
    $excerpt = trim($data['excerpt'] ?? '');
    $image   = trim($data['featured_image'] ?? '');
    $status  = in_array($data['status'] ?? '', ['draft', 'published']) ? $data['status'] : 'draft';
    $pubAt   = $status === 'published' ? ($data['published_at'] ?? date('Y-m-d H:i:s')) : null;

    if ($title === '' || $content === '') {
        http_response_code(422);
        echo json_encode(['error' => 'Title and content are required']);
        exit;
    }

    if ($excerpt === '') {
        $excerpt = mb_substr(strip_tags($content), 0, 200);
        if (mb_strlen(strip_tags($content)) > 200) $excerpt .= '…';
    }

    $stmt = $db->prepare("
        INSERT INTO news (title, content, excerpt, featured_image, status, published_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)
    ");
    $stmt->execute([$title, $content, $excerpt, $image ?: null, $status, $pubAt]);
    $id = $db->lastInsertId();

    $article = $db->prepare("SELECT * FROM news WHERE id = ?");
    $article->execute([$id]);
    echo json_encode(['success' => true, 'article' => $article->fetch()]);
    exit;
}

// ── PUT (update) ──────────────────────────────────────────────────────────────
if ($method === 'PUT') {
    $id   = (int)($_GET['id'] ?? 0);
    $data = json_decode(file_get_contents('php://input'), true) ?? [];

    if (!$id) { http_response_code(400); echo json_encode(['error' => 'Missing id']); exit; }

    $existing = $db->prepare("SELECT id FROM news WHERE id = ?");
    $existing->execute([$id]);
    if (!$existing->fetch()) { http_response_code(404); echo json_encode(['error' => 'Not found']); exit; }

    $title   = trim($data['title'] ?? '');
    $content = trim($data['content'] ?? '');
    $excerpt = trim($data['excerpt'] ?? '');
    $image   = isset($data['featured_image']) ? trim($data['featured_image']) : null;
    $status  = in_array($data['status'] ?? '', ['draft', 'published']) ? $data['status'] : 'draft';
    $pubAt   = $data['published_at'] ?? ($status === 'published' ? date('Y-m-d H:i:s') : null);

    if ($title === '' || $content === '') {
        http_response_code(422);
        echo json_encode(['error' => 'Title and content are required']);
        exit;
    }
    if ($excerpt === '') {
        $excerpt = mb_substr(strip_tags($content), 0, 200);
        if (mb_strlen(strip_tags($content)) > 200) $excerpt .= '…';
    }

    $stmt = $db->prepare("
        UPDATE news
        SET title=?, content=?, excerpt=?, featured_image=?, status=?, published_at=?, updated_at=CURRENT_TIMESTAMP
        WHERE id=?
    ");
    $stmt->execute([$title, $content, $excerpt, $image ?: null, $status, $pubAt, $id]);

    $article = $db->prepare("SELECT * FROM news WHERE id = ?");
    $article->execute([$id]);
    echo json_encode(['success' => true, 'article' => $article->fetch()]);
    exit;
}

// ── DELETE ────────────────────────────────────────────────────────────────────
if ($method === 'DELETE') {
    $id = (int)($_GET['id'] ?? 0);
    if (!$id) { http_response_code(400); echo json_encode(['error' => 'Missing id']); exit; }
    $stmt = $db->prepare("DELETE FROM news WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
