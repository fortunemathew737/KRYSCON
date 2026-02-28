<?php
// Serve uploaded files via signed tokens
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';

use App\Services\SignedDownload;

$token = $_GET['t'] ?? '';
if (!$token) {
    http_response_code(400);
    echo 'Missing token';
    exit;
}
$path = SignedDownload::verifyToken($token);
if (!$path) {
    http_response_code(403);
    echo 'Invalid or expired token';
    exit;
}
// prevent directory traversal - only allow within uploads path
$cfg = require __DIR__ . '/../config/config.php';
$uploads = realpath($cfg['paths']['uploads'] ?? __DIR__ . '/../uploads');
$real = realpath($path);
if (!$real || strpos($real, $uploads) !== 0) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}
// serve file
if (!is_file($real)) {
    http_response_code(404);
    echo 'Not found';
    exit;
}
$mime = mime_content_type($real) ?: 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . basename($real) . '"');
readfile($real);
exit;
