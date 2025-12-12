@echo off
echo ========================================
echo Technavi Setup Script for Windows
echo ========================================
echo.

echo Step 1: Installing Composer dependencies...
call composer install
if %errorlevel% neq 0 (
    echo ERROR: Composer install failed!
    echo Please ensure Composer is installed and try again.
    pause
    exit /b 1
)
echo ✓ Composer dependencies installed
echo.

echo Step 2: Installing NPM dependencies...
call npm install
if %errorlevel% neq 0 (
    echo ERROR: NPM install failed!
    echo Please ensure Node.js and NPM are installed and try again.
    pause
    exit /b 1
)
echo ✓ NPM dependencies installed
echo.

echo Step 3: Copying environment file...
if not exist .env (
    copy .env.example .env
    echo ✓ Environment file created
) else (
    echo ! .env file already exists, skipping...
)
echo.

echo Step 4: Generating application key...
php artisan key:generate
echo ✓ Application key generated
echo.

echo Step 5: Creating storage link...
php artisan storage:link
echo ✓ Storage link created
echo.

echo Step 6: Building assets...
call npm run build
echo ✓ Assets built successfully
echo.

echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo IMPORTANT: Database Setup Required!
echo ========================================
echo.
echo Before you can use the application, you MUST:
echo.
echo 1. CREATE THE DATABASE (CRITICAL!):
echo    Option A - MySQL Command Line:
echo       mysql -u root -p
echo       CREATE DATABASE technavi;
echo       exit;
echo.
echo    Option B - phpMyAdmin:
echo       - Open phpMyAdmin
echo       - Click "New" ^> Database name: technavi ^> Create
echo.
echo 2. EDIT .env FILE:
echo    - Open Technavi/.env in a text editor
echo    - Change DB_PASSWORD to your MySQL password
echo.
echo 3. RUN MIGRATIONS:
echo    - Run: php artisan migrate
echo.
echo 4. START SERVER:
echo    - Run: php artisan serve
echo    - Visit: http://127.0.0.1:8000
echo.
echo ========================================
echo READ: QUICK-START.md for detailed help
echo ========================================
echo.
pause