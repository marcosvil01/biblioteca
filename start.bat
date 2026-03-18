@echo off
set PHP_EXE=%~dp0tools\php\php.exe
set PHP_INI=%~dp0tools\php\php.ini

"%PHP_EXE%" -c "%PHP_INI%" -S localhost:8000 -t "%~dp0"