@echo off
setlocal
cd /d %~dp0
echo Installing Laravel dependencies...
composer install
if errorlevel 1 goto fail
if not exist .env copy .env.example .env
C:\xampp\php\php.exe artisan key:generate
C:\xampp\php\php.exe artisan migrate --seed
echo.
echo Done. Open http://localhost/stationary-hub-bd/public
pause
exit /b 0
:fail
echo Setup failed. Check Composer and PHP versions.
pause
exit /b 1
