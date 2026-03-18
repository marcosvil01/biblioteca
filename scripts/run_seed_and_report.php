<?php
$db = new PDO('sqlite:' . __DIR__ . '/../data/database.sqlite');
$db->exec(file_get_contents(__DIR__ . '/../data/seed.sql'));
$count = (int) $db->query('SELECT COUNT(*) FROM books')->fetchColumn();
$rows = $db->query('SELECT id,title,author,year,genre,cover_url FROM books ORDER BY id DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
echo json_encode(['count' => $count, 'sample' => $rows], JSON_PRETTY_PRINT);
