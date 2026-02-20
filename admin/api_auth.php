<?php
/**
 * Lightweight auth helper for API endpoints.
 * Starts the session without redirecting non-admin users.
 * Use auth.php (with page-redirect guard) for admin panel pages only.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireAdminApi(): void {
    if (empty($_SESSION['admin_id'])) {
        http_response_code(401);
        header('Content-Type: application/json');
        exit(json_encode(['error' => 'Unauthorized']));
    }
}

function verifyCsrf(): void {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit(json_encode(['error' => 'Invalid CSRF token']));
    }
}
