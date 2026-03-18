<?php
namespace App;

class Database
{
    private string $path;
    private ?\PDO $pdo = null;

    public function __construct(string $path)
    {
        $this->path = $path;
        $dir = dirname($this->path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    public function getConnection(): \PDO
    {
        if ($this->pdo !== null) {
            return $this->pdo;
        }
        $this->pdo = new \PDO('sqlite:' . $this->path);
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        return $this->pdo;
    }

    public function initialize(): void
    {
        $pdo = $this->getConnection();
        $pdo->exec("CREATE TABLE IF NOT EXISTS books (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            author TEXT,
            year INTEGER,
            genre TEXT,
            cover_url TEXT,
            cover_checked INTEGER NOT NULL DEFAULT 0
        )");

        $stmt = $pdo->query("PRAGMA table_info(books)");
        $cols = [];
        foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) as $row) {
            $cols[] = $row['name'];
        }
        if (!in_array('year', $cols, true)) {
            $pdo->exec("ALTER TABLE books ADD COLUMN year INTEGER");
        }
        if (!in_array('genre', $cols, true)) {
            $pdo->exec("ALTER TABLE books ADD COLUMN genre TEXT");
        }
        if (!in_array('cover_url', $cols, true)) {
            $pdo->exec("ALTER TABLE books ADD COLUMN cover_url TEXT");
        }
        if (!in_array('cover_checked', $cols, true)) {
            $pdo->exec("ALTER TABLE books ADD COLUMN cover_checked INTEGER NOT NULL DEFAULT 0");
        }

        try {
            $pdo->exec("CREATE UNIQUE INDEX IF NOT EXISTS idx_books_unique ON books(title, author, year)");
        } catch (\PDOException $exception) {
            // Existing duplicated rows can block index creation until cleanup runs.
        }
    }
}
