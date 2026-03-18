# Flujo de portadas

La aplicacion usa un flujo progresivo para evitar depender de un solo proveedor.

## Orden de busqueda

1. OpenLibrary
2. Google Books
3. Guardado local en `data/covers/` si el navegador puede bajar la imagen
4. URL remota guardada en la base de datos si no se puede guardar localmente

## Estados internos

- `local`: existe un archivo en `data/covers/`
- `remote`: la portada es una URL externa y ya esta resuelta
- `missing-local`: habia una ruta local, pero el archivo ya no existe
- `checked-missing`: no se encontro portada y ya se marco como revisado

## Comportamiento automatico

- Los libros `remote` o `checked-missing` se saltan en recargas posteriores.
- Los libros `missing-local` se reintentan una sola vez hasta resolverlos.
- La pantalla de consulta muestra un panel de actividad con progreso y log.

## Resolucion de problemas

- Si ves muchos `429` de Google Books, la app aplica una pausa automatica.
- Si una portada local falta, el sistema intenta conseguir otra portada antes de volver a guardar.
- Si no se puede descargar la imagen, se mantiene la URL remota como respaldo.
