# Biblioteca

Proyecto PHP antiguo de 2022 para una biblioteca simple con SQLite y Bootstrap.

Es una base vieja que he ido mejorando solo en algunas partes con el tiempo.
Lo subo a GitHub como proyecto personal ya ordenado y documentado, no como una
aplicacion nueva desde cero.

Permite:
- añadir libros
- consultar y buscar por titulo, autor, genero o año
- editar y eliminar registros
- obtener portadas automaticamente desde Internet
- guardar portadas localmente cuando el navegador puede descargar la imagen

## Estructura

- `index.php`: redirige a la vista principal
- `browse.php`: listado, busqueda y proceso automatico de portadas
- `add.php`: alta de libros
- `save_cover.php`: guarda una portada remota en la base de datos
- `upload_cover.php`: recibe una imagen y la guarda en `data/covers/`
- `mark_cover_checked.php`: marca un libro como revisado sin portada
- `src/Database.php`: crea y migra la base SQLite
- `src/BookRepository.php`: acceso a datos
- `data/seed.sql`: datos de ejemplo
- `scripts/`: utilidades de mantenimiento
- `docs/`: documentacion complementaria

## Requisitos

- PHP 8+ con SQLite habilitado
- Navegador moderno
- Opcional: SQLite CLI si quieres importar la seed manualmente

## Inicio rapido en Windows

Usa el PHP portable incluido:

```powershell
.\start.ps1
```

Ese script solo levanta el servidor local; no descarga portadas ni toca la base.

O directamente:

```powershell
.\tools\php\php.exe -c .\tools\php\php.ini -S localhost:8000 -t .
```

Luego abre:

```text
http://localhost:8000
```

## Flujo de uso

1. Entra en `browse.php` para consultar libros.
2. Usa `add.php` para agregar nuevos libros.
3. El listado intenta obtener portadas automaticamente desde OpenLibrary y, como respaldo, Google Books.
4. Si el navegador puede descargar la imagen, se guarda localmente en `data/covers/`.
5. Si no puede guardar el archivo, se guarda la URL remota en la base de datos.
6. Los libros sin portada se marcan para que no se vuelvan a probar en cada recarga.

## Seed de ejemplo

La carga inicial está en `data/seed.sql`.

Para importarla con el PHP portable:

```powershell
.\tools\php\php.exe -c .\tools\php\php.ini -r "$db=new PDO('sqlite:'.__DIR__.'/data/database.sqlite'); $db->exec(file_get_contents('data/seed.sql')); echo 'OK';"
```

O usando el script auxiliar:

```powershell
.\tools\php\php.exe -c .\tools\php\php.ini scripts\run_seed_and_report.php
```

## Mantenimiento

- `scripts\cleanup_duplicates.php`: elimina duplicados y borra portadas locales huérfanas
- `scripts\export_books.php`: exporta libros a JSON
- `scripts\check_book.php`: inspecciona un libro por titulo
- `scripts\update_cover_path.php`: actualiza la ruta de una portada
- `scripts\run_seed_and_report.php`: importa la seed y reporta el resultado

## Portadas

La app intenta este orden:
1. OpenLibrary
2. Google Books
3. Guardado local en `data/covers/` si el navegador logra bajar la imagen
4. URL remota en la base de datos si no se puede guardar localmente

Cuando una portada ya está resuelta, el sistema la salta en siguientes recargas para evitar reintentos lentos.

Mas detalles en [docs/cover-flow.md](docs/cover-flow.md).

Indice general: [docs/README.md](docs/README.md).

## Limpieza

Los archivos generados en tiempo de ejecucion no deberian versionarse:
- `data/database.sqlite`
- `data/covers/`
- `data/upload_errors.log`

Se deja una guia breve en [docs/housekeeping.md](docs/housekeeping.md).
