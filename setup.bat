@echo off
REM Quick setup script for Quiz System (Windows)

echo ===================================
echo Quiz System - Quick Setup Script
echo ===================================
echo.

REM Check if composer is installed
where composer >nul 2>nul
if errorlevel 1 (
    echo Composer is not installed. Please install Composer first.
    pause
    exit /b 1
)

REM Check if PHP is installed
where php >nul 2>nul
if errorlevel 1 (
    echo PHP is not installed. Please install PHP 8.0 or higher.
    pause
    exit /b 1
)

echo PHP and Composer found.
echo.

REM Install dependencies
echo Installing Composer dependencies...
call composer install

REM Create .env file if it doesn't exist
if not exist .env (
    echo Creating .env file...
    copy .env.example .env
) else (
    echo .env file already exists
)

REM Generate app key
echo Generating application key...
php artisan key:generate

REM Create SQLite database if needed
if exist database\database.sqlite (
    echo SQLite database already exists
) else (
    echo Creating SQLite database...
    type nul > database\database.sqlite
)

REM Run migrations
echo Running database migrations...
php artisan migrate

REM Create storage link
echo Creating storage link for uploads...
if not exist public\storage (
    mklink /D public\storage ..\storage\app\public
)

echo.
echo ===================================
echo Setup Complete!
echo ===================================
echo.
echo Next steps:
echo 1. Start the development server:
echo    php artisan serve
echo.
echo 2. Open your browser:
echo    http://localhost:8000
echo.
echo 3. Create your first quiz!
echo.
pause
