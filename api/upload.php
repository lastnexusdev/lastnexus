<?php
/**
 * Image upload API (admin only)
 * POST multipart/form-data with field "image"
 * Returns { success: true, path: "/uploads/news/FILENAME.ext" }
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../admin/auth.php';
requireAdminApi();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if (empty($_FILES['image'])) {
    http_response_code(400);
    echo json_encode(['error' => 'No file uploaded']);
    exit;
}

$file = $_FILES['image'];

// Error check
if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'Upload error: ' . $file['error']]);
    exit;
}

// Size limit: 5MB
if ($file['size'] > 5 * 1024 * 1024) {
    http_response_code(413);
    echo json_encode(['error' => 'File too large (max 5MB)']);
    exit;
}

// MIME validation via finfo
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime  = $finfo->file($file['tmp_name']);
$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
if (!isset($allowed[$mime])) {
    http_response_code(415);
    echo json_encode(['error' => 'Only JPEG, PNG, WebP, and GIF images are allowed']);
    exit;
}

$ext      = $allowed[$mime];
$filename = uniqid('news_', true) . '.' . $ext;
$destDir  = __DIR__ . '/../uploads/news/';
$destPath = $destDir . $filename;

if (!is_dir($destDir)) {
    mkdir($destDir, 0755, true);
}

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save file']);
    exit;
}

echo json_encode(['success' => true, 'path' => '/uploads/news/' . $filename]);
