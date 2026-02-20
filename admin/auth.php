<?php
/**
 * Admin session guard — include at the top of every admin page.
 * Redirects to login if not authenticated.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin_id'])) {
    header('Location: /admin/login.php');
    exit;
}

// Regenerate session ID periodically to prevent fixation
if (empty($_SESSION['last_regen']) || (time() - $_SESSION['last_regen']) > 300) {
    session_regenerate_id(true);
    $_SESSION['last_regen'] = time();
}

// CSRF token helper
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit(json_encode(['error' => 'Invalid CSRF token']));
    }
}

// Helper: require admin session for API calls (returns JSON error if missing)
function requireAdminApi(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['admin_id'])) {
        http_response_code(401);
        header('Content-Type: application/json');
        exit(json_encode(['error' => 'Unauthorized']));
    }
}
