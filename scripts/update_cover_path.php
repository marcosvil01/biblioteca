<?php
if ($argc < 3) {
    fwrite(STDERR, "Usage: php update_cover_path.php <id> <cover_path>\n");
    exit(1);
}

$id = (int)$argv[1];
$coverPath = $argv[2];

$db = new PDO('sqlite:' . __DIR__ . '/../data/database.sqlite');
$stmt = $db->prepare('UPDATE books SET cover_url = ? WHERE id = ?');
$stmt->execute([$coverPath, $id]);
echo "OK\n";
