<?php
require __DIR__ . '/src/Database.php';
require __DIR__ . '/src/BookRepository.php';

use App\Database;
use App\BookRepository;

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || empty($data['id'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'invalid']);
    exit;
}

$id = (int) $data['id'];

$db = new Database(__DIR__ . '/data/database.sqlite');
$db->initialize();
$repo = new BookRepository($db->getConnection());
$book = $repo->find($id);
if (!$book) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'not_found']);
    exit;
}

$ok = $repo->update($id, $book['title'], $book['author'], $book['year'] ?? null, $book['genre'] ?? null, $book['cover_url'] ?? null, 1);
echo json_encode(['ok' => $ok]);