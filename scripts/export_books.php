<?php
$db = new PDO('sqlite:' . __DIR__ . '/../data/database.sqlite');
$rows = $db->query('SELECT id, title, author, year, genre, cover_url FROM books ORDER BY id ASC')->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
