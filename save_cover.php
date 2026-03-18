<?php
require __DIR__ . '/src/Database.php';
require __DIR__ . '/src/BookRepository.php';

use App\Database;
use App\BookRepository;

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || empty($data['id']) || empty($data['cover_url'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'invalid']);
    exit;
}

$db = new Database(__DIR__ . '/data/database.sqlite');
$db->initialize();
$pdo = $db->getConnection();
$repo = new BookRepository($pdo);

$id = (int)$data['id'];
$cover = $data['cover_url'];
$book = $repo->find($id);
if (!$book) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'not_found']);
    exit;
}

$ok = $repo->update($id, $book['title'], $book['author'], $book['year'] ?? null, $book['genre'] ?? null, $cover, 1);
if ($ok) {
    echo json_encode(['ok' => true]);
} else {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'update_failed']);
}
