<?php
namespace App;

class BookRepository
{
    private \PDO $pdo;

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM books ORDER BY id DESC');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function add(string $title, ?string $author = null, ?int $year = null, ?string $genre = null, ?string $cover = null, int $coverChecked = 0): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO books (title, author, year, genre, cover_url, cover_checked) VALUES (?, ?, ?, ?, ?, ?)');
        $ok = $stmt->execute([$title, $author, $year, $genre, $cover, $coverChecked]);
        if ($ok) {
            return (int)$this->pdo->lastInsertId();
        }
        return 0;
    }

    public function update(int $id, string $title, ?string $author = null, ?int $year = null, ?string $genre = null, ?string $cover = null, int $coverChecked = 0): bool
    {
        $stmt = $this->pdo->prepare('UPDATE books SET title = ?, author = ?, year = ?, genre = ?, cover_url = ?, cover_checked = ? WHERE id = ?');
        return $stmt->execute([$title, $author, $year, $genre, $cover, $coverChecked, $id]);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM books WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    public function search(?string $q = null, ?string $genre = null, ?int $year = null): array
    {
        $where = [];
        $params = [];
        if ($q !== null && $q !== '') {
            $where[] = '(title LIKE ? OR author LIKE ?)';
            $like = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
        }
        if ($genre !== null && $genre !== '') {
            $where[] = 'genre = ?';
            $params[] = $genre;
        }
        if ($year !== null && $year > 0) {
            $where[] = 'year = ?';
            $params[] = $year;
        }
        $sql = 'SELECT * FROM books';
        if (count($where) > 0) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM books WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
