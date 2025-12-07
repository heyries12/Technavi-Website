# Technavi

**Navigate Your PC Parts**

A comprehensive PC parts navigation and learning platform built with Laravel. Technavi helps users understand computer components through an interactive, beautifully designed interface with a guided onboarding experience.

This project was successfully migrated from .NET Blazor WebAssembly to Laravel, maintaining all functionality while leveraging Laravel's robust backend capabilities and modern frontend tools.

---

## Features

- **Interactive Home Page** - Full navigation with glassmorphism design aesthetic
- **6-Step Signup Wizard** - Role-based registration paths for Students and IT Professionals
- **Modern UI/UX** - Glassmorphism design system with smooth animations and transitions
- **Responsive Design** - Mobile-first approach that works seamlessly across all devices
- **Session-Based State Management** - Preserves user progress through the signup flow
- **Interactive Components** - Built with Alpine.js for reactive user experiences

---

## Tech Stack

- **PHP** 8.2+
- **Laravel** 12
- **Tailwind CSS** 4 - Utility-first CSS framework
- **Alpine.js** 3 - Lightweight JavaScript framework
- **SQLite** - Database engine
- **Vite** - Modern frontend build tool for asset compilation

---

## Prerequisites

Before setting up Technavi on a fresh machine, ensure you have the following installed:

- **PHP** 8.1 or higher
- **Composer** - PHP dependency manager
- **Node.js** 18 or higher
- **npm** - Node package manager (comes with Node.js)

### Installing Prerequisites

**Windows:**
- PHP: Download from [windows.php.net](https://windows.php.net/download/)
- Composer: [getcomposer.org](https://getcomposer.org/)
- Node.js: [nodejs.org](https://nodejs.org/)

**macOS:**
```bash
brew install php
brew install composer
brew install node
```

**Linux (Ubuntu/Debian):**
```bash
sudo apt update
sudo apt install php php-cli php-mbstring php-xml php-sqlite3
curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install nodejs
```

---

## Fresh Machine Setup Instructions

Follow these steps to set up Technavi on a completely fresh machine:

### 1. Clone the Repository

```bash
git clone <repository-url>
cd Technavi
```

### 2. Install PHP Dependencies

```bash
composer install
```

This will install all Laravel dependencies and packages defined in [`composer.json`](composer.json:1).

### 3. Install Node Dependencies

```bash
npm install
```

This installs Tailwind CSS, Alpine.js, Vite, and other frontend dependencies from [`package.json`](package.json:1).

### 4. Configure Environment

Copy the example environment file and configure it:

```bash
cp .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

This generates a unique application key for encryption and security.

### 6. Create SQLite Database

**On Windows (PowerShell):**
```powershell
New-Item database/database.sqlite
```

**On macOS/Linux:**
```bash
touch database/database.sqlite
```

Alternatively, manually create an empty file named `database.sqlite` in the [`database/`](database/) directory.

### 7. Run Database Migrations

```bash
php artisan migrate
```

This creates all necessary database tables defined in [`database/migrations/`](database/migrations/).

### 8. Build Frontend Assets

```bash
npm run build
```

This compiles Tailwind CSS and JavaScript assets using Vite.

---

## Development Commands

### Start Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### Watch Assets (Hot Reload)

In a separate terminal, run:

```bash
npm run dev
```

This watches for changes in CSS and JavaScript files and automatically recompiles them with hot module replacement (HMR).

### Build for Production

```bash
npm run build
```

Creates optimized, minified assets for production deployment.

### Run Tests

```bash
php artisan test
```

### Clear Application Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## Application Routes

The following routes are available in Technavi:

| Route | Purpose | Controller |
|-------|---------|-----------|
| `/` | Home page with navigation | [`HomeController`](app/Http/Controllers/HomeController.php:1) |
| `/signup` | Step 1 - Welcome & Role Selection | [`SignupController`](app/Http/Controllers/SignupController.php:1) |
| `/signup/step2` | Step 2 - Personal Information | SignupController |
| `/signup/step3` | Step 3 - Account Details | SignupController |
| `/signup/step4` | Step 4 - Preferences | SignupController |
| `/signup/step5` | Step 5 - Review & Confirm | SignupController |
| `/signup/success` | Success Page | SignupController |

All routes are defined in [`routes/web.php`](routes/web.php:1).

---

## Project Structure

```
Technavi/
├── app/
│   ├── Http/
│   │   └── Controllers/        # Application controllers
│   │       ├── HomeController.php
│   │       └── SignupController.php
│   └── Models/                 # Eloquent models
├── config/                     # Configuration files
├── database/
│   ├── migrations/             # Database migrations
│   └── database.sqlite         # SQLite database file
├── public/                     # Public assets (compiled)
├── resources/
│   ├── css/
│   │   └── app.css            # Main CSS file with glassmorphism classes
│   ├── js/
│   │   └── app.js             # JavaScript entry point
│   └── views/                 # Blade templates
│       ├── layouts/           # Layout files (app.blade.php, main.blade.php)
│       ├── components/        # Reusable components (logo, ambient-lights)
│       ├── signup/            # Signup wizard views (step1-5, success)
│       └── home.blade.php     # Home page view
├── routes/
│   └── web.php                # Web routes
├── tailwind.config.js         # Tailwind CSS configuration
├── vite.config.js             # Vite build configuration
└── composer.json              # PHP dependencies
```

### Key Files & Directories

- **[`resources/css/app.css`](resources/css/app.css:1)** - Contains custom glassmorphism classes and Tailwind configurations
- **[`resources/views/layouts/`](resources/views/layouts/)** - Blade layout templates with ambient lighting effects
- **[`resources/views/components/`](resources/views/components/)** - Reusable UI components
- **[`app/Http/Controllers/SignupController.php`](app/Http/Controllers/SignupController.php:1)** - Handles multi-step signup wizard logic with session management

---

## Glassmorphism Design System

Technavi features a custom glassmorphism design system with:

- Frosted glass effects using backdrop filters
- Gradient backgrounds with ambient lighting
- Smooth transitions and animations
- Consistent spacing and typography
- Accessible color contrast ratios

The glassmorphism styles are defined in [`resources/css/app.css`](resources/css/app.css:1) and applied through Tailwind CSS utility classes.

---

## Documentation

For more detailed information, refer to these documentation files:

- **[TESTING-CHECKLIST.md](TESTING-CHECKLIST.md:1)** - Comprehensive testing checklist for all features
- **[MIGRATION-COMPLETE.md](MIGRATION-COMPLETE.md:1)** - Details about the Blazor to Laravel migration
- **[SETUP-SUMMARY.md](SETUP-SUMMARY.md:1)** - Summary of the initial setup process
- **[ISSUES-FIXED.md](ISSUES-FIXED.md:1)** - Log of resolved issues during development

---

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

*Note: Glassmorphism effects require modern browsers with backdrop-filter support.*

---

## Contributing

Contributions are welcome! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## Credits

**Migration & Development:**
- Successfully migrated from .NET Blazor WebAssembly to Laravel
- Implemented glassmorphism design system
- Developed 6-step wizard with role-based flows
- Created session-based state management

**Built With:**
- [Laravel](https://laravel.com/) - The PHP Framework for Web Artisans
- [Tailwind CSS](https://tailwindcss.com/) - A utility-first CSS framework
- [Alpine.js](https://alpinejs.dev/) - Your new, lightweight, JavaScript framework
- [Vite](https://vitejs.dev/) - Next Generation Frontend Tooling

---

## Support

For questions or issues:
- Check existing documentation in the `docs/` directory
- Review [ISSUES-FIXED.md](ISSUES-FIXED.md:1) for common problems and solutions
- Open an issue on GitHub for new problems

---

**Technavi** - Navigate Your PC Parts with Confidence 🚀