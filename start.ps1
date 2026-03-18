$php = Join-Path $PSScriptRoot 'tools\php\php.exe'
$ini = Join-Path $PSScriptRoot 'tools\php\php.ini'

& $php -c $ini -S localhost:8000 -t $PSScriptRoot