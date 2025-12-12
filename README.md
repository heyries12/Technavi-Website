# Technavi - PC Parts Educational Platform

An interactive web application for learning about computer hardware components, built with Laravel 11 and modern web technologies.

## Features

- 🔍 **Interactive Component Library** - Browse and learn about PC parts with detailed information
- 📚 **Educational Tutorials** - Step-by-step guides for understanding computer hardware
- 👤 **User Authentication** - Secure login and registration system
- 🎨 **Modern UI** - Beautiful dark theme with ambient lighting effects
- 📱 **Responsive Design** - Works seamlessly on desktop and mobile devices
- 🔐 **Admin Panel** - Manage content, users, and tutorials
- 🖼️ **Profile Management** - Users can upload profile pictures and manage their accounts

## Tech Stack

- **Backend:** Laravel 11.x
- **Frontend:** Blade Templates, Alpine.js, Tailwind CSS
- **Database:** MySQL/MariaDB
- **JavaScript:** Vite for asset bundling
- **Icons:** Font Awesome 6

## Quick Setup (New Machine)

### Option 1: Automated Setup (Recommended)

**Windows:**
1. Open Command Prompt in the Technavi folder
2. Run: `setup.bat`
3. Follow the on-screen instructions

**Mac/Linux:**
1. Open Terminal in the Technavi folder
2. Make script executable: `chmod +x setup.sh`
3. Run: `./setup.sh`
4. Follow the on-screen instructions

### Option 2: Manual Setup

1. **Install Dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configure Database:**
   - Edit `.env` file
   - Create database: `CREATE DATABASE technavi;`
   - Update database credentials in `.env`

4. **Run Migrations:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Build Assets:**
   ```bash
   npm run build
   php artisan storage:link
   ```

6. **Start Server:**
   ```bash
   php artisan serve
   ```

Visit: http://127.0.0.1:8000

## What to Copy When Transferring

### ✅ Include These Folders/Files:
- `app/` - Application logic
- `bootstrap/` - Framework bootstrap
- `config/` - Configuration files
- `database/` - Migrations and seeders
- `public/` - Public assets and images
- `resources/` - Views, CSS, and JavaScript
- `routes/` - Route definitions
- `storage/` - Storage (folders only, not cached files)
- `.env.example` - Environment template
- `composer.json` - PHP dependencies
- `package.json` - JavaScript dependencies
- `artisan` - CLI tool
- All configuration `.php` files
- `DEPLOYMENT-GUIDE.md` - This guide
- `setup.bat` / `setup.sh` - Setup scripts

### ❌ Exclude These (Will Be Regenerated):
- `vendor/` - Created by `composer install`
- `node_modules/` - Created by `npm install`
- `.env` - Must be configured manually
- `storage/framework/cache/`
- `storage/framework/sessions/`
- `storage/framework/views/`
- `storage/logs/` (except keep the folder)

## Prerequisites

Before setting up, ensure you have:

1. **PHP 8.1+** - [Download](https://www.php.net/downloads)
2. **Composer** - [Download](https://getcomposer.org/)
3. **Node.js 18+** - [Download](https://nodejs.org/)
4. **MySQL/MariaDB** - [Download MySQL](https://dev.mysql.com/downloads/) or use XAMPP
5. **Git** (optional) - [Download](https://git-scm.com/)

## Default Credentials

After running `php artisan db:seed`:

**Admin Account:**
- Email: `admin@technavi.com`
- Password: `admin123`

⚠️ **Change these credentials immediately after first login!**

## Common Commands

```bash
# Development server
php artisan serve

# Build assets for production
npm run build

# Development mode with hot-reload
npm run dev

# Clear all caches
php artisan optimize:clear

# Create new admin user
php artisan make:admin

# View all routes
php artisan route:list

# Run migrations
php artisan migrate

# Reset database (⚠️ WARNING: Deletes all data)
php artisan migrate:fresh --seed
```

## Project Structure

```
Technavi/
├── app/
│   ├── Http/Controllers/     # Application controllers
│   ├── Models/               # Database models
│   └── Console/Commands/     # Custom artisan commands
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/             # Database seeders
├── public/
│   ├── images/              # Static images
│   └── index.php            # Application entry point
├── resources/
│   ├── views/               # Blade templates
│   ├── css/                 # Stylesheets
│   └── js/                  # JavaScript files
├── routes/
│   └── web.php              # Web routes
└── storage/
    ├── app/                 # Application storage
    └── logs/                # Application logs
```

## Key Features Explained

### User Roles
- **Guest** - Can view home page only
- **User** - Access to all content (requires login/signup)
- **Admin** - Full access including admin panel

### Navigation Features
- Profile dropdown with user info
- Sign-out confirmation modal
- Login modal for restricted content
- Responsive sidebar menu

### Content Management
- Tutorial management (Admin)
- Library parts management (Admin)
- User management (Admin)

## Troubleshooting

### Common Issues

**1. "Class not found" errors:**
```bash
composer dump-autoload
php artisan clear-compiled
```

**2. Permission errors (Linux/Mac):**
```bash
chmod -R 775 storage bootstrap/cache
```

**3. Database connection failed:**
- Check MySQL service is running
- Verify `.env` database credentials
- Ensure database exists

**4. Assets not loading:**
```bash
npm run build
php artisan storage:link
```

**5. White screen/500 error:**
- Check `storage/logs/laravel.log`
- Set `APP_DEBUG=true` in `.env` temporarily
- Run `php artisan optimize:clear`

## Development Workflow

1. **Start Development:**
   ```bash
   # Terminal 1: Start server
   php artisan serve
   
   # Terminal 2: Watch assets
   npm run dev
   ```

2. **Make Changes:**
   - Edit files in `resources/views/`, `app/`, or `routes/`
   - Changes auto-reload with Vite

3. **Database Changes:**
   ```bash
   # Create migration
   php artisan make:migration create_table_name
   
   # Run migration
   php artisan migrate
   ```

## Production Deployment

For production servers:

1. Set environment variables in `.env`:
   ```
   APP_ENV=production
   APP_DEBUG=false
   ```

2. Optimize application:
   ```bash
   npm run build
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. Set proper permissions (Linux):
   ```bash
   chmod -R 755 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```

4. Use a proper web server (Apache/Nginx) instead of `php artisan serve`

## Support & Documentation

- **Full Setup Guide:** See `DEPLOYMENT-GUIDE.md`
- **Laravel Documentation:** https://laravel.com/docs
- **Tailwind CSS:** https://tailwindcss.com/docs
- **Alpine.js:** https://alpinejs.dev/

## Version Information

- **Project Version:** 1.0.0
- **Laravel:** 11.x
- **PHP Required:** 8.1+
- **Node.js Required:** 18+

## License

This project is proprietary software. All rights reserved.

---

**Created:** December 2025  
**Last Updated:** December 2025

For additional help, refer to `DEPLOYMENT-GUIDE.md` for detailed setup instructions.