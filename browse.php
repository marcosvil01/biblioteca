<?php
require __DIR__ . '/src/Database.php';
require __DIR__ . '/src/BookRepository.php';
use App\Database;
use App\BookRepository;

$db = new Database(__DIR__ . '/data/database.sqlite');
$db->initialize();
$pdo = $db->getConnection();
$repo = new BookRepository($pdo);

function coverPathIsAvailable(?string $coverUrl): bool
{
  if (!$coverUrl) {
    return false;
  }

  if (!str_starts_with($coverUrl, 'data/covers/')) {
    return true;
  }

  return is_file(__DIR__ . '/' . $coverUrl);
}

function coverStatus(?string $coverUrl): string
{
  if (!$coverUrl) {
    return 'missing';
  }

  if (str_starts_with($coverUrl, 'data/covers/')) {
    return is_file(__DIR__ . '/' . $coverUrl) ? 'local' : 'missing-local';
  }

  return 'remote';
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($id > 0) {
        $repo->delete($id);
    }
    header('Location: browse.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$filterGenre = trim($_GET['genre'] ?? '');
$filterYear = isset($_GET['year']) && $_GET['year'] !== '' ? (int)$_GET['year'] : null;
if ($q !== '' || $filterGenre !== '' || $filterYear !== null) {
    $books = $repo->search($q, $filterGenre, $filterYear);
} else {
    $books = $repo->all();
}

?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consultar libros</title>
    <link rel="icon" href="data:,">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <div class="container py-5">
      <div class="d-flex mb-4">
        <h1 class="me-auto">Consultar libros</h1>
        <a href="add.php" class="btn btn-primary me-2">Añadir libro</a>
        <button id="fetch-all-covers" type="button" class="btn btn-outline-success">Obtener portadas reales</button>
      </div>
      <div class="card mb-4">
        <div class="card-body">
          <form method="get" class="row g-2">
            <div class="col-md-4">
              <input name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Buscar por título o autor" class="form-control">
            </div>
            <div class="col-md-3">
              <input name="genre" value="<?= htmlspecialchars($_GET['genre'] ?? '') ?>" placeholder="Género" class="form-control">
            </div>
            <div class="col-md-2">
              <input name="year" type="number" min="0" value="<?= htmlspecialchars($_GET['year'] ?? '') ?>" class="form-control" placeholder="Año">
            </div>
            <div class="col-md-1 d-grid">
              <button class="btn btn-outline-secondary">Filtrar</button>
            </div>
            <div class="col-md-2 text-end">
              <a href="browse.php" class="btn btn-link">Limpiar</a>
            </div>
          </form>
        </div>
      </div>

      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex flex-wrap gap-3 align-items-center mb-3">
            <strong>Estado de portadas</strong>
            <span id="cover-status-badge" class="badge text-bg-secondary">En espera</span>
            <span id="cover-progress-text" class="text-muted small">Sin iniciar</span>
          </div>
          <div class="progress mb-3" role="progressbar" aria-label="Progreso de portadas" aria-valuemin="0" aria-valuemax="100">
            <div id="cover-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%">0%</div>
          </div>
          <div id="cover-log" class="border rounded p-2 bg-white small" style="max-height: 220px; overflow:auto; font-family: Consolas, monospace;">
            <div class="text-muted">Esperando inicio automatico...</div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <?php if (count($books) === 0): ?>
            <p class="text-muted">No hay libros.</p>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-sm align-middle">
                <thead>
                  <tr>
                    <th></th>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Año</th>
                    <th>Género</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($books as $b): ?>
                  <tr>
                    <?php
                      $rawCoverUrl = $b['cover_url'] ?? '';
                      $displayCoverUrl = coverPathIsAvailable($rawCoverUrl) ? $rawCoverUrl : '';
                      $coverState = coverStatus($rawCoverUrl);
                      if ($coverState === 'missing' && !empty($b['cover_checked'])) {
                        $coverState = 'checked-missing';
                      }
                    ?>
                    <td style="width:64px;" class="cover-cell" data-id="<?= (int)$b['id'] ?>" data-title="<?= htmlspecialchars($b['title'], ENT_QUOTES) ?>" data-author="<?= htmlspecialchars($b['author'] ?? '', ENT_QUOTES) ?>" data-cover="<?= htmlspecialchars($displayCoverUrl, ENT_QUOTES) ?>" data-cover-state="<?= htmlspecialchars($coverState, ENT_QUOTES) ?>">
                      <?php if ($displayCoverUrl !== ''): ?>
                        <img src="<?= htmlspecialchars($displayCoverUrl) ?>" alt="cover" style="height:64px; width:auto;">
                      <?php else: ?>
                        <div class="no-cover" style="height:64px;width:48px;background:#eee;display:flex;align-items:center;justify-content:center;color:#888;font-size:10px">No</div>
                      <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($b['id']) ?></td>
                    <td><?= htmlspecialchars($b['title']) ?></td>
                    <td><?= htmlspecialchars($b['author']) ?></td>
                    <td><?= htmlspecialchars($b['year'] ?? '') ?></td>
                    <td><?= htmlspecialchars($b['genre'] ?? '') ?></td>
                    <td class="text-end">
                      <a href="?edit=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                      <a href="?delete=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Eliminar?')">Eliminar</a>
                      <button class="btn btn-sm btn-outline-secondary force-local" data-id="<?= (int)$b['id'] ?>">Forzar guardar local</button>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
      <script>
      let googleCooldownUntil = 0;
      let coverProgress = { total: 0, processed: 0, ok: 0, fallback: 0, failed: 0 };

      function logCover(message, type = 'muted'){
        const container = document.getElementById('cover-log');
        if(!container) return;
        const row = document.createElement('div');
        const colorMap = {
          muted: 'text-muted',
          info: 'text-primary',
          success: 'text-success',
          warning: 'text-warning',
          danger: 'text-danger'
        };
        row.className = colorMap[type] || 'text-muted';
        row.textContent = `[${new Date().toLocaleTimeString()}] ${message}`;
        container.prepend(row);
        while (container.childElementCount > 60) {
          container.removeChild(container.lastChild);
        }
      }

      function updateCoverStatus(status, detail = ''){
        const badge = document.getElementById('cover-status-badge');
        const text = document.getElementById('cover-progress-text');
        const bar = document.getElementById('cover-progress-bar');
        if(!badge || !text || !bar) return;

        const percent = coverProgress.total > 0
          ? Math.round((coverProgress.processed / coverProgress.total) * 100)
          : 0;

        const badgeMap = {
          waiting: 'text-bg-secondary',
          running: 'text-bg-primary',
          done: 'text-bg-success',
          partial: 'text-bg-warning',
          error: 'text-bg-danger'
        };

        badge.className = `badge ${badgeMap[status] || 'text-bg-secondary'}`;
        badge.textContent = detail || status;
        text.textContent = `Procesadas ${coverProgress.processed}/${coverProgress.total} | locales/remotas OK ${coverProgress.ok} | fallback remota ${coverProgress.fallback} | fallos ${coverProgress.failed}`;
        bar.style.width = `${percent}%`;
        bar.textContent = `${percent}%`;
      }

      function normalizeSearchText(value){
        return (value || '')
          .normalize('NFD')
          .replace(/[\u0300-\u036f]/g, '')
          .replace(/[^\p{L}\p{N}\s]/gu, ' ')
          .replace(/\s+/g, ' ')
          .trim();
      }

      function buildOpenLibraryQueries(title, author){
        const queries = [];
        const normalizedTitle = normalizeSearchText(title);
        const normalizedAuthor = normalizeSearchText(author);

        queries.push({ title, author });
        if (normalizedTitle !== title || normalizedAuthor !== author) {
          queries.push({ title: normalizedTitle, author: normalizedAuthor });
        }
        if (title) {
          queries.push({ title, author: '' });
        }
        if (normalizedTitle && normalizedTitle !== title) {
          queries.push({ title: normalizedTitle, author: '' });
        }

        const seen = new Set();
        return queries.filter((query) => {
          const key = `${query.title}::${query.author}`;
          if (seen.has(key) || !query.title) {
            return false;
          }
          seen.add(key);
          return true;
        });
      }

      async function findCoverOpenLibrary(title, author){
        const queries = buildOpenLibraryQueries(title, author);
        for (const query of queries) {
          try{
            logCover(`Buscando en OpenLibrary: ${query.title}${query.author ? ' / ' + query.author : ''}`, 'info');
            const q = `https://openlibrary.org/search.json?title=${encodeURIComponent(query.title)}${query.author ? ('&author=' + encodeURIComponent(query.author)) : ''}&limit=5`;
            const r = await fetch(q);
            if(!r.ok) continue;
            const j = await r.json();
            if(j.docs && j.docs.length){
              for (const d of j.docs) {
                if(d.cover_i) return `https://covers.openlibrary.org/b/id/${d.cover_i}-L.jpg`;
                if(d.isbn && d.isbn[0]) return `https://covers.openlibrary.org/b/isbn/${d.isbn[0]}-L.jpg`;
              }
            }
          }catch(e){ }
          await sleep(250);
        }
        return null;
      }

      async function findCoverGoogle(title, author){
        if (Date.now() < googleCooldownUntil) {
          logCover(`Google Books en pausa por rate limit para ${title}`, 'warning');
          return null;
        }
        try{
          logCover(`Buscando en Google Books: ${title}${author ? ' / ' + author : ''}`, 'info');
          const q = `https://www.googleapis.com/books/v1/volumes?q=${encodeURIComponent(title+ (author? ' ' + author : ''))}&maxResults=1`;
          const r = await fetch(q);
          if(r.status === 429){
            googleCooldownUntil = Date.now() + (10 * 60 * 1000);
            console.warn('Google Books rate-limited. Cooling down for 10 minutes.');
            logCover(`Google Books devolvio 429. Pausa de 10 minutos.`, 'warning');
            return null;
          }
          if(!r.ok) return null;
          const j = await r.json();
          if(j.items && j.items[0] && j.items[0].volumeInfo){
            const v = j.items[0].volumeInfo;
            const links = v.imageLinks || {};
            // try multiple keys in preferred order
            const keys = ['extraLarge','large','medium','small','thumbnail','smallThumbnail'];
            for(const k of keys){
              if(links[k]) return links[k].replace(/^http:/,'https:');
            }
          }
        }catch(e){}
        return null;
      }

      async function saveCover(id, url){
        try{
          const r = await fetch('save_cover.php', {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({id: id, cover_url: url})});
          return r.ok;
        }catch(e){return false}
      }

      function needsFetch(cover){
        if(!cover) return true;
        const normalized = cover.trim().toLowerCase();
        if(normalized === '') return true;
        if(normalized.includes('placehold.co')) return true;
        return false;
      }

      async function fetchOneCell(cell, forceLocal=false){
        const id = cell.dataset.id;
        const title = cell.dataset.title;
        const author = cell.dataset.author;
        let currentCover = cell.dataset.cover || '';
        const coverState = cell.dataset.coverState || 'missing';
        logCover(`Procesando libro #${id}: ${title}`, 'info');

        if (!forceLocal && (coverState === 'remote' || coverState === 'checked-missing')) {
          logCover(`#${id} ya fue resuelto (${coverState}), se omite`, 'success');
          return false;
        }

        if(!forceLocal && currentCover && currentCover.startsWith('data/covers/')){
          // check if local file actually exists (via HTTP). If missing, force fetch.
          try{
            const res = await fetch(currentCover, {method: 'HEAD'});
            if(res.ok){
              // file exists — nothing to do
              logCover(`La portada local ya existe para #${id}`, 'success');
              return false;
            }
            // else continue to find a remote cover
            console.log('Local cover missing, will try to fetch remote for id', id, currentCover);
            logCover(`Portada local ausente para #${id}, se buscara una nueva`, 'warning');
            currentCover = '';
            cell.dataset.cover = '';
            cell.dataset.coverState = 'missing';
          }catch(e){
            console.log('Error checking local cover for id', id, e);
            logCover(`No se pudo verificar la portada local de #${id}, se reintentara`, 'warning');
            currentCover = '';
            cell.dataset.cover = '';
            cell.dataset.coverState = 'missing';
          }
        }
        if(!forceLocal && !needsFetch(currentCover)) return false;

        // Find a remote cover URL (OpenLibrary preferred, then Google Books)
        let url = await findCoverOpenLibrary(title, author);
        if(!url) url = await findCoverGoogle(title, author);
        if(!url) {
          logCover(`Sin coincidencia para #${id}: ${title}`, 'danger');
          try {
            await fetch('mark_cover_checked.php', {
              method: 'POST',
              headers: {'Content-Type': 'application/json'},
              body: JSON.stringify({id})
            });
          } catch (e) {}
          cell.dataset.coverState = 'checked-missing';
          return false;
        }

        // Try to download the image in the browser and upload it to the server.
        for(let attempt=0; attempt<3; attempt++){
          try{
            logCover(`Descargando portada para #${id}, intento ${attempt + 1}`, 'info');
            const rimg = await fetch(url, {cache: 'no-cache'});
            if(rimg.status === 429){
              logCover(`Rate limit al descargar la imagen de #${id}, esperando`, 'warning');
              await sleep(1000 * (attempt+1));
              continue;
            }
            if(!rimg.ok) break;
            const ct = (rimg.headers.get('content-type') || '').toLowerCase();
            if(!ct.startsWith('image/')) break;
            const blob = await rimg.blob();

            const fd = new FormData();
            fd.append('id', id);
            fd.append('cover', blob, `${id}.jpg`);
            logCover(`Subiendo portada local para #${id}`, 'info');
            const up = await fetch('upload_cover.php', {method:'POST', body: fd});
            if(up.ok){
              const j = await up.json();
              if(j.ok && j.path){
                cell.dataset.cover = j.path;
                cell.dataset.coverState = 'local';
                cell.innerHTML = `<img src="${j.path}?v=${Date.now()}" alt="cover" style="height:64px;width:auto;">`;
                logCover(`Portada guardada localmente para #${id} en ${j.path}`, 'success');
                return true;
              } else {
                console.error('Upload response invalid', await up.text());
                logCover(`Respuesta invalida al subir la portada de #${id}`, 'danger');
              }
            } else {
              const txt = await up.text();
              console.error('Upload failed', up.status, txt);
              logCover(`Fallo la subida local de #${id}: HTTP ${up.status}`, 'danger');
            }
            // if upload failed, break to fallback
            break;
          }catch(e){
            logCover(`Error de red al procesar #${id}, reintentando`, 'warning');
            await sleep(800 * (attempt+1));
            continue;
          }
        }

        // Fallback: save remote URL in DB and display it (some covers will still be remote)
        await saveCover(id, url);
        cell.dataset.cover = url;
        cell.dataset.coverState = 'remote';
        cell.innerHTML = `<img src="${url}" alt="cover" style="height:64px;width:auto;">`;
        logCover(`Usando portada remota para #${id}`, 'warning');
        return true;
      }

      function sleep(ms){ return new Promise(r => setTimeout(r, ms)); }

      async function fetchAllCovers(){
        const cells = Array.from(document.querySelectorAll('.cover-cell'));
        coverProgress = { total: cells.length, processed: 0, ok: 0, fallback: 0, failed: 0 };
        updateCoverStatus('running', 'Procesando');
        logCover(`Inicio del proceso automatico para ${cells.length} libros`, 'info');
        for(const cell of cells){
          try{
            const before = cell.dataset.cover || '';
            const changed = await fetchOneCell(cell);
            const after = cell.dataset.cover || '';
            if(changed && after.startsWith('data/covers/')) {
              coverProgress.ok += 1;
            } else if(changed && after) {
              coverProgress.fallback += 1;
            } else if (!changed && before && after === before) {
              coverProgress.ok += 1;
            } else {
              coverProgress.failed += 1;
            }
          }catch(e){
            coverProgress.failed += 1;
            logCover(`Error inesperado en el procesamiento: ${e.message || e}`, 'danger');
          }
          coverProgress.processed += 1;
          updateCoverStatus('running', 'Procesando');
          // small delay to reduce chance of 429s
          await sleep(1200);
        }
        if (coverProgress.failed === 0) {
          updateCoverStatus('done', 'Completado');
          logCover('Proceso completado sin errores', 'success');
        } else {
          updateCoverStatus('partial', 'Completado con incidencias');
          logCover('Proceso completado con algunas incidencias', 'warning');
        }
      }

      // Start automatically when the page loads
      document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('fetch-all-covers')?.addEventListener('click', fetchAllCovers);
        // wire per-row force buttons
        document.querySelectorAll('.force-local').forEach(btn => {
          btn.addEventListener('click', async (e) => {
            const id = btn.dataset.id;
            const cell = document.querySelector(`.cover-cell[data-id="${id}"]`);
            if(!cell) return;
            btn.disabled = true;
            btn.textContent = 'Procesando...';
            try{
              await fetchOneCell(cell, true);
              btn.textContent = 'Hecho';
            }catch(e){
              console.error(e);
              btn.textContent = 'Error';
            }
            setTimeout(()=>{ btn.disabled=false; btn.textContent='Forzar guardar local'; }, 3000);
          });
        });

        // run in background but don't block render
        setTimeout(() => fetchAllCovers(), 200);
      });
      </script>
  </body>
</html>
