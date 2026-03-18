# Housekeeping

## Archivos generados

Estos archivos y carpetas se crean en tiempo de ejecucion:

- `data/database.sqlite`
- `data/covers/`
- `data/upload_errors.log`

No hace falta versionarlos. Si borras `data/database.sqlite`, la aplicacion vuelve a crear la base al arrancar.

## Limpieza de duplicados

Si vuelves a cargar la seed varias veces, puedes usar:

```powershell
.\tools\php\php.exe -c .\tools\php\php.ini scripts\cleanup_duplicates.php
```

Ese script elimina filas duplicadas y borra portadas locales huérfanas.

## Seed

Para reinicializar los datos de ejemplo:

```powershell
.\tools\php\php.exe -c .\tools\php\php.ini scripts\run_seed_and_report.php
```

## Portadas

El flujo normal ya no depende de PowerShell. La descarga se hace desde el navegador y se guarda en el servidor cuando es posible.
