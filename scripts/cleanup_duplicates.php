<?php
$db = new PDO('sqlite:' . __DIR__ . '/../data/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$rows = $db->query('SELECT id, title, author, year, cover_url FROM books ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);

$seen = [];
$toDelete = [];

foreach ($rows as $row) {
    $key = strtolower(trim((string)$row['title'])) . '|' . strtolower(trim((string)$row['author'])) . '|' . (string)$row['year'];
    if (isset($seen[$key])) {
        $toDelete[] = $row;
    } else {
        $seen[$key] = $row['id'];
    }
}

$stmt = $db->prepare('DELETE FROM books WHERE id = ?');
$deleted = 0;
foreach ($toDelete as $row) {
    $stmt->execute([(int)$row['id']]);
    $cover = $row['cover_url'] ?? '';
    if (is_string($cover) && str_starts_with($cover, 'data/covers/')) {
        $path = __DIR__ . '/../' . $cover;
        if (is_file($path)) {
            @unlink($path);
        }
    }
    $deleted++;
}

echo json_encode(['deleted' => $deleted, 'remaining' => (int)$db->query('SELECT COUNT(*) FROM books')->fetchColumn()], JSON_PRETTY_PRINT);
