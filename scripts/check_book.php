<?php
$db = new PDO('sqlite:' . __DIR__ . '/../data/database.sqlite');
$title = $argv[1] ?? '';
if ($title === '') {
    echo "Usage: php check_book.php " . "'Title'\n";
    exit(1);
}
$stmt = $db->prepare('SELECT id,title,cover_url FROM books WHERE title = ? ORDER BY id DESC');
$stmt->execute([$title]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows, JSON_PRETTY_PRINT);
