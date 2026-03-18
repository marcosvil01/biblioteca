<?php
require __DIR__ . '/src/Database.php';
require __DIR__ . '/src/BookRepository.php';

use App\Database;
use App\BookRepository;

$db = new Database(__DIR__ . '/data/database.sqlite');
$db->initialize();
$pdo = $db->getConnection();
$repo = new BookRepository($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $yearRaw = trim($_POST['year'] ?? '');
    $year = ($yearRaw === '') ? null : (int)$yearRaw;
    $genre = trim($_POST['genre'] ?? '');
    $genre = $genre === '' ? null : $genre;

    if ($title !== '') {
      $repo->add($title, $author, $year, $genre, null);
    }
    header('Location: browse.php');
    exit;
}
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Añadir libro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <div class="container py-5">
      <h1 class="mb-4">Añadir libro</h1>
      <div class="card mb-4">
        <div class="card-body">
          <form method="post" class="row g-2 align-items-end">
            <div class="col-md-6">
              <label class="form-label">Título</label>
              <input name="title" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Autor</label>
              <input name="author" class="form-control">
            </div>
            <div class="col-md-2">
              <label class="form-label">Año</label>
              <input name="year" type="number" min="0" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label">Género</label>
              <input name="genre" class="form-control">
            </div>
            <div class="col-md-2 d-grid">
              <button class="btn btn-primary">Añadir</button>
            </div>
            <div class="col-md-2 d-grid">
              <a href="browse.php" class="btn btn-outline-secondary">Volver</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </body>
</html>
