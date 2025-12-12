#!/bin/bash

echo "========================================"
echo "Technavi Setup Script for Mac/Linux"
echo "========================================"
echo ""

echo "Step 1: Installing Composer dependencies..."
composer install
if [ $? -ne 0 ]; then
    echo "ERROR: Composer install failed!"
    echo "Please ensure Composer is installed and try again."
    exit 1
fi
echo "✓ Composer dependencies installed"
echo ""

echo "Step 2: Installing NPM dependencies..."
npm install
if [ $? -ne 0 ]; then
    echo "ERROR: NPM install failed!"
    echo "Please ensure Node.js and NPM are installed and try again."
    exit 1
fi
echo "✓ NPM dependencies installed"
echo ""

echo "Step 3: Copying environment file..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "✓ Environment file created"
else
    echo "! .env file already exists, skipping..."
fi
echo ""

echo "Step 4: Generating application key..."
php artisan key:generate
echo "✓ Application key generated"
echo ""

echo "Step 5: Creating storage link..."
php artisan storage:link
echo "✓ Storage link created"
echo ""

echo "Step 6: Setting permissions..."
chmod -R 775 storage bootstrap/cache
echo "✓ Permissions set"
echo ""

echo "Step 7: Building assets..."
npm run build
echo "✓ Assets built successfully"
echo ""

echo "========================================"
echo "Setup Complete!"
echo "========================================"
echo ""
echo "IMPORTANT: Database Setup Required!"
echo "========================================"
echo ""
echo "Before you can use the application, you MUST:"
echo ""
echo "1. CREATE THE DATABASE (CRITICAL!):"
echo "   mysql -u root -p"
echo "   CREATE DATABASE technavi;"
echo "   exit;"
echo ""
echo "2. EDIT .env FILE:"
echo "   - Open Technavi/.env in a text editor"
echo "   - Change DB_PASSWORD to your MySQL password"
echo ""
echo "3. RUN MIGRATIONS:"
echo "   php artisan migrate"
echo ""
echo "4. START SERVER:"
echo "   php artisan serve"
echo "   Visit: http://127.0.0.1:8000"
echo ""
echo "========================================"
echo "READ: QUICK-START.md for detailed help"
echo "========================================"
echo ""