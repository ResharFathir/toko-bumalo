@echo off
setlocal
cd /d "%~dp0"
set "DB_CONNECTION=sqlite"
set "DB_URL=(null)"
set "APP_DEBUG=false"
set "DB_DATABASE=%CD%\database\bumalo-demo.sqlite"
set "SESSION_COOKIE=bumalo_demo"
set "APP_URL=http://127.0.0.1:8765"
set "PHP_ARGS=-d variables_order=EGPCS"
php -m | findstr /i pdo_sqlite >nul || set "PHP_ARGS=%PHP_ARGS% -d extension=pdo_sqlite"
if not exist vendor\autoload.php goto failed
if exist bootstrap\cache\config.php (
 echo Jalankan php artisan config:clear terlebih dahulu.
 goto failed
)
if not exist .env (
 copy .env.example .env
 php %PHP_ARGS% artisan key:generate || goto failed
)
if not exist public\storage php %PHP_ARGS% artisan storage:link
if not exist "%DB_DATABASE%" (
 type nul > "%DB_DATABASE%"
 php %PHP_ARGS% artisan migrate --seed --no-interaction || goto failed
) else (
 php %PHP_ARGS% artisan migrate --no-interaction || goto failed
)
echo Buka http://127.0.0.1:8765 di browser. Tekan Ctrl+C untuk berhenti.
cd public
php %PHP_ARGS% -S 127.0.0.1:8765 ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
exit /b
:failed
echo Periksa PHP, Composer dan konfigurasi database.
pause
exit /b 1
