<?php
require __DIR__ . '/src/Database.php';
require __DIR__ . '/src/BookRepository.php';

use App\Database;
use App\BookRepository;

header('Content-Type: application/json');

// Ensure log file exists and is writable for debugging
@file_put_contents(__DIR__ . '/data/upload_errors.log', "----\n", FILE_APPEND);
@file_put_contents(__DIR__ . '/data/upload_errors.log', date('c') . " - incoming upload\n", FILE_APPEND);
@file_put_contents(__DIR__ . '/data/upload_errors.log', "POST: " . print_r($_POST, true) . "\n", FILE_APPEND);
@file_put_contents(__DIR__ . '/data/upload_errors.log', "FILES: " . print_r($_FILES, true) . "\n", FILE_APPEND);

if (empty($_POST['id']) || empty($_FILES['cover'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'missing']);
    exit;
}

$id = (int)$_POST['id'];
$file = $_FILES['cover'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    @file_put_contents(__DIR__ . '/data/upload_errors.log', date('c') . " - upload error code: " . $file['error'] . "\n", FILE_APPEND);
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'upload_error', 'code' => $file['error']]);
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

switch ($mime) {
    case 'image/jpeg': $ext = 'jpg'; break;
    case 'image/png': $ext = 'png'; break;
    case 'image/gif': $ext = 'gif'; break;
    default:
        $ext = 'jpg';
}

$destDir = __DIR__ . '/data/covers';
if (!is_dir($destDir)) mkdir($destDir, 0755, true);
$dest = $destDir . DIRECTORY_SEPARATOR . $id . '.' . $ext;
if (!move_uploaded_file($file['tmp_name'], $dest)) {
    // Log failure for debugging with context
    $log = sprintf("%s - upload failed move_uploaded_file for id=%d tmp=%s dest=%s\n", date('c'), $id, $file['tmp_name'], $dest);
    @file_put_contents(__DIR__ . '/data/upload_errors.log', $log, FILE_APPEND);
    @file_put_contents(__DIR__ . '/data/upload_errors.log', "permissions dest exists: " . (file_exists(dirname($dest))? 'yes':'no') . "\n", FILE_APPEND);
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'save_failed']);
    exit;
}

// Update DB with relative path
$projectRoot = realpath(__DIR__ . '/');
$rel = 'data/covers/' . basename($dest);

$db = new Database(__DIR__ . '/data/database.sqlite');
$db->initialize();
$pdo = $db->getConnection();
$repo = new BookRepository($pdo);
$book = $repo->find($id);
if ($book) {
    $repo->update($id, $book['title'], $book['author'], $book['year'] ?? null, $book['genre'] ?? null, $rel, 1);
}
echo json_encode(['ok' => true, 'path' => $rel]);
// Log successful upload for audit
@file_put_contents(__DIR__ . '/data/upload_errors.log', sprintf("%s - uploaded id=%d path=%s\n", date('c'), $id, $rel), FILE_APPEND);
