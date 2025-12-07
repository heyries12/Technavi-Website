# Technavi Admin Panel Architecture Specification

## Table of Contents
1. [Executive Summary](#executive-summary)
2. [Database Schema Design](#database-schema-design)
3. [Authentication & Authorization](#authentication--authorization)
4. [Folder & File Structure](#folder--file-structure)
5. [Route Organization](#route-organization)
6. [Controller Architecture](#controller-architecture)
7. [View Structure](#view-structure)
8. [Security Considerations](#security-considerations)
9. [Implementation Best Practices](#implementation-best-practices)
10. [Implementation Roadmap](#implementation-roadmap)

---

## Executive Summary

This document outlines the comprehensive architecture for the Technavi Admin Panel system, designed to manage users, tutorials, and library parts within a Laravel 11 application using Blade templates and Tailwind CSS.

### Key Features
- **User Management**: CRUD operations for user accounts with role-based access
- **Tutorial Management**: Full CRUD for educational video content
- **Library Parts Management**: Complete management system for computer parts catalog
- **Role-Based Access Control**: Admin vs regular user distinction
- **Secure Authentication**: Protected admin routes with middleware

---

## Database Schema Design

### 1. Users Table (Modifications)

**Migration File**: `database/migrations/YYYY_MM_DD_HHMMSS_add_admin_fields_to_users_table.php`

```php
// Existing fields from current migration:
// - id (bigint, primary key)
// - name (string)
// - email (string, unique)
// - email_verified_at (timestamp, nullable)
// - password (string)
// - remember_token (string, nullable)
// - created_at (timestamp)
// - updated_at (timestamp)

// NEW FIELDS TO ADD:
Schema::table('users', function (Blueprint $table) {
    $table->enum('role', ['user', 'admin'])->default('user')->after('email');
    $table->string('phone')->nullable()->after('email');
    $table->text('bio')->nullable()->after('phone');
    $table->string('avatar_path')->nullable()->after('bio');
    $table->boolean('is_active')->default(true)->after('avatar_path');
    $table->timestamp('last_login_at')->nullable()->after('is_active');
});
```

**Field Descriptions**:
- `role`: Distinguishes admin from regular users (enum: 'user', 'admin')
- `phone`: Optional contact number
- `bio`: User biography/description
- `avatar_path`: Path to user profile image
- `is_active`: Account activation status (for soft suspension)
- `last_login_at`: Track last login timestamp

### 2. Tutorials Table (New)

**Migration File**: `database/migrations/YYYY_MM_DD_HHMMSS_create_tutorials_table.php`

```php
Schema::create('tutorials', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('content'); // Can store video ID, embed code, or description
    $table->string('category'); // e.g., 'hardware', 'software', 'networking'
    $table->enum('difficulty_level', ['beginner', 'intermediate', 'advanced']);
    $table->string('image_path')->nullable(); // Thumbnail or custom image
    $table->string('video_id')->nullable(); // YouTube video ID
    $table->text('description')->nullable(); // Detailed description
    $table->integer('duration_minutes')->nullable(); // Tutorial length
    $table->integer('view_count')->default(0); // Track popularity
    $table->boolean('is_published')->default(false); // Draft vs published
    $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
    $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
    $table->timestamps();
    $table->softDeletes(); // For safe deletion
    
    // Indexes for performance
    $table->index('category');
    $table->index('difficulty_level');
    $table->index('is_published');
});
```

**Field Descriptions**:
- `title`: Tutorial title/name
- `content`: Main content (flexible for various tutorial types)
- `category`: Categorization for filtering
- `difficulty_level`: Beginner, intermediate, or advanced
- `image_path`: Custom thumbnail path
- `video_id`: YouTube video identifier
- `description`: Full tutorial description
- `duration_minutes`: Estimated completion time
- `view_count`: Popularity metric
- `is_published`: Control visibility (draft mode)
- `created_by`/`updated_by`: Track who manages content
- `deleted_at`: Soft delete timestamp

### 3. Library Parts Table (New)

**Migration File**: `database/migrations/YYYY_MM_DD_HHMMSS_create_library_parts_table.php`

```php
Schema::create('library_parts', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('category'); // e.g., 'cpu', 'gpu', 'motherboard', 'storage'
    $table->text('description');
    $table->string('image_path')->nullable();
    $table->json('specifications')->nullable(); // Flexible specs storage
    $table->decimal('price', 10, 2)->nullable(); // Product price
    $table->string('manufacturer')->nullable(); // Brand name
    $table->string('model_number')->nullable(); // SKU/Model
    $table->string('url')->nullable(); // External product link
    $table->integer('popularity')->default(0); // For sorting
    $table->integer('search_count')->default(0); // Track searches
    $table->boolean('is_featured')->default(false); // Highlight items
    $table->boolean('is_available')->default(true); // Stock status
    $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
    $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
    $table->timestamps();
    $table->softDeletes();
    
    // Indexes
    $table->index('category');
    $table->index('manufacturer');
    $table->index('is_featured');
    $table->index('is_available');
});
```

**Field Descriptions**:
- `name`: Part name/title
- `category`: Component category
- `description`: Detailed description
- `image_path`: Product image path
- `specifications`: JSON field for flexible specs (cores, speed, size, etc.)
- `price`: Product price (optional for reference)
- `manufacturer`: Brand (Intel, AMD, NVIDIA, etc.)
- `model_number`: Specific model identifier
- `url`: Link to manufacturer/retailer page
- `popularity`: Ranking metric
- `search_count`: Track user interest
- `is_featured`: Highlight on homepage/listings
- `is_available`: Availability flag
- `created_by`/`updated_by`: Admin tracking
- `deleted_at`: Soft delete

### 4. Additional Support Tables

#### Activity Log (Optional but Recommended)

**Migration File**: `database/migrations/YYYY_MM_DD_HHMMSS_create_activity_logs_table.php`

```php
Schema::create('activity_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
    $table->string('action'); // 'created', 'updated', 'deleted', 'viewed'
    $table->string('model_type'); // 'Tutorial', 'LibraryPart', 'User'
    $table->unsignedBigInteger('model_id');
    $table->json('properties')->nullable(); // Store changed data
    $table->string('ip_address')->nullable();
    $table->text('user_agent')->nullable();
    $table->timestamps();
    
    $table->index(['model_type', 'model_id']);
});
```

### Database Relationships

```
Users (1) ──< (many) Tutorials [created_by]
Users (1) ──< (many) LibraryParts [created_by]
Users (1) ──< (many) ActivityLogs [user_id]
```

---

## Authentication & Authorization

### Strategy: Role-Based Access Control (RBAC)

#### 1. User Roles

**Role Definitions**:
- **user**: Regular application users (students, IT professionals)
- **admin**: Administrative users with full CRUD access

#### 2. Implementation Approach

**Option A: Enum Field (Recommended for simplicity)**
- Add `role` column to users table as ENUM type
- Simple and efficient for two-role system
- Easy to query and validate

**Option B: Separate Roles Table (For future scalability)**
- Create separate roles/permissions tables
- Use packages like Spatie Laravel-Permission
- Better for complex permission requirements

**Recommended**: Option A (enum) for current requirements

#### 3. Middleware Structure

**Create Admin Middleware**:

File: `app/Http/Middleware/IsAdmin.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to access this area.');
        }

        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action. Admin access required.');
        }

        return $next($request);
    }
}
```

**Register Middleware**:

File: `bootstrap/app.php`

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\IsAdmin::class,
    ]);
})
```

#### 4. User Model Updates

File: `app/Models/User.php`

```php
protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'phone',
    'bio',
    'avatar_path',
    'is_active',
];

protected $casts = [
    'email_verified_at' => 'datetime',
    'password' => 'hashed',
    'is_active' => 'boolean',
    'last_login_at' => 'datetime',
];

// Helper methods
public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function isActive(): bool
{
    return $this->is_active === true;
}

// Relationships
public function createdTutorials()
{
    return $this->hasMany(Tutorial::class, 'created_by');
}

public function createdLibraryParts()
{
    return $this->hasMany(LibraryPart::class, 'created_by');
}

public function activityLogs()
{
    return $this->hasMany(ActivityLog::class);
}
```

#### 5. Authentication Gates & Policies

File: `app/Providers/AuthServiceProvider.php` or `app/Providers/AppServiceProvider.php`

```php
use Illuminate\Support\Facades\Gate;

// In boot() method
Gate::define('access-admin', function ($user) {
    return $user->role === 'admin' && $user->is_active;
});

Gate::define('manage-users', function ($user) {
    return $user->role === 'admin';
});

Gate::define('manage-tutorials', function ($user) {
    return $user->role === 'admin';
});

Gate::define('manage-library-parts', function ($user) {
    return $user->role === 'admin';
});
```

---

## Folder & File Structure

### Complete Directory Layout

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/                          # NEW: Admin controllers namespace
│   │   │   ├── AdminController.php         # Dashboard & stats
│   │   │   ├── UserController.php          # User management
│   │   │   ├── TutorialController.php      # Tutorial CRUD
│   │   │   └── LibraryPartController.php   # Library parts CRUD
│   │   ├── Controller.php                  # Existing base
│   │   ├── HomeController.php              # Existing
│   │   ├── LoginController.php             # Update for admin check
│   │   └── ...                             # Other existing controllers
│   │
│   ├── Middleware/
│   │   └── IsAdmin.php                     # NEW: Admin authentication
│   │
│   └── Requests/                           # NEW: Form request validation
│       └── Admin/
│           ├── StoreTutorialRequest.php
│           ├── UpdateTutorialRequest.php
│           ├── StoreLibraryPartRequest.php
│           ├── UpdateLibraryPartRequest.php
│           ├── StoreUserRequest.php
│           └── UpdateUserRequest.php
│
├── Models/
│   ├── User.php                            # Update with admin methods
│   ├── Tutorial.php                        # NEW
│   ├── LibraryPart.php                     # NEW
│   └── ActivityLog.php                     # NEW (optional)
│
└── Providers/
    └── AuthServiceProvider.php             # Update with gates

database/
├── migrations/
│   ├── YYYY_MM_DD_add_admin_fields_to_users_table.php       # NEW
│   ├── YYYY_MM_DD_create_tutorials_table.php                # NEW
│   ├── YYYY_MM_DD_create_library_parts_table.php            # NEW
│   └── YYYY_MM_DD_create_activity_logs_table.php            # NEW (optional)
│
├── seeders/
│   ├── AdminUserSeeder.php                 # NEW: Create default admin
│   ├── TutorialSeeder.php                  # NEW: Seed with existing data
│   └── LibraryPartSeeder.php               # NEW: Seed with existing data
│
└── factories/
    ├── TutorialFactory.php                 # NEW: For testing
    └── LibraryPartFactory.php              # NEW: For testing

resources/
├── views/
│   ├── admin/                              # NEW: Admin panel views
│   │   ├── layouts/
│   │   │   ├── app.blade.php               # Admin layout with sidebar
│   │   │   └── partials/
│   │   │       ├── sidebar.blade.php       # Navigation sidebar
│   │   │       ├── header.blade.php        # Top header/navbar
│   │   │       └── footer.blade.php        # Footer
│   │   │
│   │   ├── dashboard.blade.php             # Main admin dashboard
│   │   │
│   │   ├── users/
│   │   │   ├── index.blade.php             # List all users
│   │   │   ├── create.blade.php            # Create user form
│   │   │   ├── edit.blade.php              # Edit user form
│   │   │   └── show.blade.php              # View user details
│   │   │
│   │   ├── tutorials/
│   │   │   ├── index.blade.php             # List tutorials
│   │   │   ├── create.blade.php            # Create tutorial
│   │   │   ├── edit.blade.php              # Edit tutorial
│   │   │   └── show.blade.php              # View tutorial
│   │   │
│   │   └── library-parts/
│   │       ├── index.blade.php             # List parts
│   │       ├── create.blade.php            # Create part
│   │       ├── edit.blade.php              # Edit part
│   │       └── show.blade.php              # View part details
│   │
│   ├── components/                         # Existing + new admin components
│   │   ├── admin/                          # NEW: Admin-specific components
│   │   │   ├── stat-card.blade.php         # Dashboard statistics card
│   │   │   ├── data-table.blade.php        # Reusable data table
│   │   │   ├── alert.blade.php             # Alert messages
│   │   │   └── confirm-modal.blade.php     # Delete confirmation modal
│   │   └── ...                             # Existing components
│   │
│   └── ...                                 # Existing views

routes/
└── web.php                                 # Update with admin routes

public/
├── images/
│   ├── tutorials/                          # NEW: Tutorial images
│   └── parts/                              # NEW: Library part images
│
└── ...                                     # Existing public assets
```

---

## Route Organization

### Route Structure & Naming Conventions

File: `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\TutorialController as AdminTutorialController;
use App\Http\Controllers\Admin\LibraryPartController as AdminLibraryPartController;

// Existing public routes
// ... keep all existing routes ...

// ============================================
// ADMIN PANEL ROUTES
// ============================================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        
        // Dashboard
        Route::get('/', [AdminController::class, 'dashboard'])
            ->name('dashboard');
        
        // User Management
        Route::resource('users', AdminUserController::class);
        Route::patch('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
        Route::patch('users/{user}/toggle-admin', [AdminUserController::class, 'toggleAdmin'])
            ->name('users.toggle-admin');
        
        // Tutorial Management
        Route::resource('tutorials', AdminTutorialController::class);
        Route::patch('tutorials/{tutorial}/toggle-publish', [AdminTutorialController::class, 'togglePublish'])
            ->name('tutorials.toggle-publish');
        Route::post('tutorials/{tutorial}/duplicate', [AdminTutorialController::class, 'duplicate'])
            ->name('tutorials.duplicate');
        
        // Library Parts Management
        Route::resource('library-parts', AdminLibraryPartController::class);
        Route::patch('library-parts/{library_part}/toggle-featured', [AdminLibraryPartController::class, 'toggleFeatured'])
            ->name('library-parts.toggle-featured');
        Route::patch('library-parts/{library_part}/toggle-availability', [AdminLibraryPartController::class, 'toggleAvailability'])
            ->name('library-parts.toggle-availability');
        
        // Bulk Actions (Optional but useful)
        Route::post('users/bulk-delete', [AdminUserController::class, 'bulkDelete'])
            ->name('users.bulk-delete');
        Route::post('tutorials/bulk-delete', [AdminTutorialController::class, 'bulkDelete'])
            ->name('tutorials.bulk-delete');
        Route::post('library-parts/bulk-delete', [AdminLibraryPartController::class, 'bulkDelete'])
            ->name('library-parts.bulk-delete');
    });

// Admin login (if separate from regular login)
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])
    ->name('admin.login')
    ->middleware('guest');
```

### Route Naming Convention Pattern

**Pattern**: `admin.{resource}.{action}`

**Examples**:
- `admin.dashboard` → Admin dashboard home
- `admin.users.index` → List all users
- `admin.users.create` → Show create user form
- `admin.users.store` → Store new user
- `admin.users.show` → View user details
- `admin.users.edit` → Show edit user form
- `admin.users.update` → Update user
- `admin.users.destroy` → Delete user
- `admin.users.toggle-status` → Toggle user active status
- `admin.tutorials.index` → List all tutorials
- `admin.library-parts.index` → List all library parts

### Route Grouping Strategy

**Benefits of Grouping**:
1. **Prefix**: All admin routes start with `/admin`
2. **Name**: All route names start with `admin.`
3. **Middleware**: Apply `auth` and `admin` middleware to all routes
4. **Organization**: Clear separation from public routes
5. **Maintenance**: Easy to manage and update

---

## Controller Architecture

### 1. Base Admin Controller

File: `app/Http/Controllers/Admin/AdminController.php`

**Purpose**: Dashboard, statistics, and common admin functions

**Methods**:
- `dashboard()`: Display admin dashboard with statistics
- `showLoginForm()`: Show admin login (if separate)
- `logout()`: Admin logout

**Responsibilities**:
- Aggregate statistics (user count, tutorial count, parts count)
- Recent activity display
- System health checks
- Quick actions dashboard

### 2. User Management Controller

File: `app/Http/Controllers/Admin/UserController.php`

**Purpose**: Complete CRUD for user management

**Methods**:
- `index()`: List all users with pagination, search, filter
- `create()`: Show create user form
- `store(StoreUserRequest $request)`: Create new user
- `show(User $user)`: Display user details
- `edit(User $user)`: Show edit form
- `update(UpdateUserRequest $request, User $user)`: Update user
- `destroy(User $user)`: Delete user (soft delete)
- `toggleStatus(User $user)`: Activate/deactivate user
- `toggleAdmin(User $user)`: Promote/demote admin role
- `bulkDelete(Request $request)`: Delete multiple users

**Key Features**:
- Search by name, email
- Filter by role, status
- Sort by various fields
- Pagination (20-50 per page)
- Export user data (CSV/Excel)

### 3. Tutorial Management Controller

File: `app/Http/Controllers/Admin/TutorialController.php`

**Purpose**: Full CRUD for tutorial content

**Methods**:
- `index()`: List tutorials with filters
- `create()`: Show tutorial creation form
- `store(StoreTutorialRequest $request)`: Create tutorial
- `show(Tutorial $tutorial)`: View tutorial details
- `edit(Tutorial $tutorial)`: Show edit form
- `update(UpdateTutorialRequest $request, Tutorial $tutorial)`: Update tutorial
- `destroy(Tutorial $tutorial)`: Delete tutorial
- `togglePublish(Tutorial $tutorial)`: Toggle draft/published
- `duplicate(Tutorial $tutorial)`: Clone existing tutorial
- `bulkDelete(Request $request)`: Delete multiple tutorials

**Key Features**:
- Category filtering
- Difficulty level filtering
- Draft/published status toggle
- Image upload handling
- Video ID validation
- Search by title, description
- Batch operations

### 4. Library Parts Management Controller

File: `app/Http/Controllers/Admin/LibraryPartController.php`

**Purpose**: Complete CRUD for computer parts catalog

**Methods**:
- `index()`: List library parts with filters
- `create()`: Show part creation form
- `store(StoreLibraryPartRequest $request)`: Create part
- `show(LibraryPart $part)`: View part details
- `edit(LibraryPart $part)`: Show edit form
- `update(UpdateLibraryPartRequest $request, LibraryPart $part)`: Update part
- `destroy(LibraryPart $part)`: Delete part
- `toggleFeatured(LibraryPart $part)`: Toggle featured status
- `toggleAvailability(LibraryPart $part)`: Toggle availability
- `bulkDelete(Request $request)`: Delete multiple parts

**Key Features**:
- Category filtering (CPU, GPU, RAM, etc.)
- Manufacturer filtering
- Price range filtering
- Featured items management
- Specifications JSON handling
- Image upload with validation
- Import from existing hardcoded data
- Export functionality

### Controller Method Structure Pattern

```php
public function index(Request $request)
{
    // 1. Query builder with eager loading
    $query = Model::with('relationships');
    
    // 2. Apply search filters
    if ($request->has('search')) {
        $query->where('field', 'like', "%{$request->search}%");
    }
    
    // 3. Apply additional filters
    if ($request->has('filter')) {
        $query->where('filter_field', $request->filter);
    }
    
    // 4. Apply sorting
    $sortField = $request->get('sort', 'created_at');
    $sortDirection = $request->get('direction', 'desc');
    $query->orderBy($sortField, $sortDirection);
    
    // 5. Paginate results
    $items = $query->paginate(20)->withQueryString();
    
    // 6. Return view with data
    return view('admin.resource.index', compact('items'));
}
```

---

## View Structure

### 1. Admin Layout System

#### Main Layout File

File: `resources/views/admin/layouts/app.blade.php`

**Structure**:
```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Technavi</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Additional admin-specific CSS/JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    @stack('styles')
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        @include('admin.layouts.partials.sidebar')
        
        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <!-- Top Header -->
            @include('admin.layouts.partials.header')
            
            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Breadcrumbs -->
                @yield('breadcrumbs')
                
                <!-- Alert Messages -->
                @if(session('success'))
                    <x-admin.alert type="success" :message="session('success')" />
                @endif
                
                @if(session('error'))
                    <x-admin.alert type="error" :message="session('error')" />
                @endif
                
                <!-- Main Content -->
                @yield('content')
            </main>
            
            <!-- Footer -->
            @include('admin.layouts.partials.footer')
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>
```

#### Sidebar Component

File: `resources/views/admin/layouts/partials/sidebar.blade.php`

**Features**:
- Logo/branding
- Navigation menu
- Active state indication
- User profile section
- Collapsible on mobile

**Menu Items**:
1. Dashboard (icon: chart-line)
2. Users (icon: users)
3. Tutorials (icon: video)
4. Library Parts (icon: microchip)
5. Settings (icon: cog)
6. Logout (icon: sign-out)

#### Header Component

File: `resources/views/admin/layouts/partials/header.blade.php`

**Features**:
- Mobile menu toggle
- Search bar (global search)
- Notifications dropdown
- User profile dropdown
- Quick actions menu

### 2. Dashboard View

File: `resources/views/admin/dashboard.blade.php`

**Sections**:
1. **Statistics Cards Row**:
   - Total Users
   - Total Tutorials
   - Total Library Parts
   - Active Sessions

2. **Quick Actions**:
   - Add New User
   - Create Tutorial
   - Add Library Part
   - View Reports

3. **Recent Activity Table**:
   - Latest user registrations
   - Recent tutorial updates
   - New library parts added

4. **Charts/Graphs**:
   - User growth over time
   - Tutorial view statistics
   - Popular library parts

### 3. CRUD Views Pattern

All resource management follows this consistent pattern:

#### Index View (List)

File: `resources/views/admin/{resource}/index.blade.php`

**Components**:
- Page title and description
- Create new button
- Search and filter form
- Bulk action controls
- Data table with:
  - Sortable columns
  - Action buttons (view, edit, delete)
  - Checkbox for bulk selection
  - Status badges
- Pagination controls

#### Create/Edit Views

File: `resources/views/admin/{resource}/create.blade.php` & `edit.blade.php`

**Components**:
- Form with CSRF token
- Back button
- Input fields with validation errors
- Help text/tooltips
- Image upload preview
- Submit and cancel buttons
- Auto-save draft (optional)

#### Show View (Details)

File: `resources/views/admin/{resource}/show.blade.php`

**Components**:
- Resource details display
- Edit and delete buttons
- Related data sections
- Activity history
- Timestamps

### 4. Reusable Blade Components

#### Stat Card Component

File: `resources/views/components/admin/stat-card.blade.php`

**Usage**:
```blade
<x-admin.stat-card 
    title="Total Users" 
    value="{{ $userCount }}" 
    icon="users" 
    color="blue"
    trend="+12%"
/>
```

#### Data Table Component

File: `resources/views/components/admin/data-table.blade.php`

**Features**:
- Sortable columns
- Pagination
- Empty state
- Loading state
- Responsive design

#### Alert Component

File: `resources/views/components/admin/alert.blade.php`

**Types**: success, error, warning, info

#### Confirm Modal Component

File: `resources/views/components/admin/confirm-modal.blade.php`

**Usage**: Delete confirmations, destructive actions

### 5. Form Components

**Common Form Elements**:
- Text input with validation
- Textarea with character counter
- Select dropdown with search
- File upload with preview
- Checkbox/radio groups
- Date/time pickers
- Rich text editor (for tutorials)
- JSON editor (for specifications)

---

## Security Considerations

### 1. Authentication Security

**Requirements**:
- Secure password hashing (bcrypt/argon2)
- Session-based authentication
- Remember me functionality with secure tokens
- Password reset with email verification
- Account lockout after failed attempts
- Two-factor authentication (optional but recommended)

**Implementation**:
```php
// In LoginController or AuthController
use Illuminate\Support\Facades\RateLimiter;

protected function attemptLogin(Request $request)
{
    $key = strtolower($request->input('email')).'|'.$request->ip();
    
    if (RateLimiter::tooManyAttempts($key, 5)) {
        $seconds = RateLimiter::availableIn($key);
        return back()->withErrors([
            'email' => "Too many login attempts. Please try again in {$seconds} seconds."
        ]);
    }
    
    if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
        RateLimiter::clear($key);
        $request->session()->regenerate();
        
        // Update last login
        Auth::user()->update(['last_login_at' => now()]);
        
        return redirect()->intended('admin/dashboard');
    }
    
    RateLimiter::hit($key);
    return back()->withErrors(['email' => 'Invalid credentials']);
}
```

### 2. Authorization Security

**Middleware Stack**:
```php
// routes/web.php admin group
->middleware(['auth', 'admin', 'throttle:60,1'])
```

**Policy-Based Authorization**:
```php
// app/Policies/UserPolicy.php
public function update(User $authUser, User $targetUser)
{
    // Prevent non-admins from updating any user
    if (!$authUser->isAdmin()) {
        return false;
    }
    
    // Prevent admins from demoting themselves
    if ($authUser->id === $targetUser->id && $targetUser->role === 'admin') {
        return false;
    }
    
    return true;
}
```

### 3. Input Validation & Sanitization

**Form Request Validation**:

File: `app/Http/Requests/Admin/StoreTutorialRequest.php`

```php
public function rules(): array
{
    return [
        'title' => ['required', 'string', 'max:255'],
        'content' => ['required', 'string'],
        'category' => ['required', 'string', 'max:100'],
        'difficulty_level' => ['required', 'in:beginner,intermediate,advanced'],
        'video_id' => ['nullable', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_-]+$/'],
        'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        'description' => ['nullable', 'string', 'max:1000'],
        'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:500'],
        'is_published' => ['boolean'],
    ];
}

public function messages(): array
{
    return [
        'video_id.regex' => 'Invalid YouTube video ID format.',
        'image.max' => 'Image must not exceed 2MB.',
    ];
}
```

### 4. CSRF Protection

**Requirements**:
- All POST/PUT/PATCH/DELETE requests must include CSRF token
- Token in meta tag for AJAX requests
- Automatic token regeneration on login

**Implementation**:
```blade
<!-- In forms -->
@csrf

<!-- In AJAX (in layout head) -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
    // Setup for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>
```

### 5. File Upload Security

**Requirements**:
- Validate file types (whitelist)
- Limit file sizes
- Scan for malware (optional but recommended)
- Store outside public directory
- Generate unique filenames
- Serve via controller with authorization

**Implementation**:
```php
public function storeImage(UploadedFile $file, string $directory): string
{
    // Validate
    $file->validate([
        'mimes' => 'jpeg,png,jpg,webp',
        'max' => 2048 // 2MB
    ]);
    
    // Generate unique filename
    $filename = uniqid() . '_' . time() . '.' . $file->extension();
    
    // Store in storage/app/private
    $path = $file->storeAs("private/{$directory}", $filename);
    
    // Return path for database
    return $path;
}

// Serve file via controller
public function showImage(string $filename)
{
    // Check authorization
    if (!auth()->user()->isAdmin()) {
        abort(403);
    }
    
    $path = storage_path("app/private/tutorials/{$filename}");
    
    if (!file_exists($path)) {
        abort(404);
    }
    
    return response()->file($path);
}
```

### 6. SQL Injection Prevention

**Best Practices**:
- Always use Eloquent ORM or Query Builder
- Never use raw SQL with user input
- Use parameter binding for raw queries
- Validate and sanitize all inputs

**Safe Practices**:
```php
// GOOD: Using Eloquent
$users = User::where('email', $request->email)->first();

// GOOD: Using Query Builder with bindings
$users = DB::table('users')->where('email', '=', $request->email)->get();

// GOOD: Raw query with bindings
$users = DB::select('SELECT * FROM users WHERE email = ?', [$request->email]);

// BAD: Never do this
$users = DB::select("SELECT * FROM users WHERE email = '{$request->email}'");
```

### 7. XSS Prevention

**Blade Automatic Escaping**:
```blade
<!-- Automatic escaping (safe) -->
{{ $userInput }}

<!-- Raw output (use with caution) -->
{!! $trustedContent !!}

<!-- Escape in JavaScript -->
<script>
    const data = @json($userData);
</script>
```

### 8. Mass Assignment Protection

**Model Configuration**:
```php
// Define fillable fields
protected $fillable = ['name', 'email', 'bio'];

// Or define guarded fields
protected $guarded = ['id', 'role', 'is_admin'];

// In controller
$user->update($request->validated()); // Only validated fields
```

### 9. Rate Limiting

**Apply to Login and API Endpoints**:
```php
// In routes
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/admin/login', [AdminController::class, 'login']);
});

// In controller
RateLimiter::attempt(
    'admin-action:'.auth()->id(),
    $perMinute = 10,
    function() {
        // Perform action
    }
);
```

### 10. Activity Logging

**Track Admin Actions**:
```php
// Log all CRUD operations
ActivityLog::create([
    'user_id' => auth()->id(),
    'action' => 'updated',
    'model_type' => 'Tutorial',
    'model_id' => $tutorial->id,
    'properties' => [
        'old' => $tutorial->getOriginal(),
        'new' => $tutorial->getAttributes(),
    ],
    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
]);
```

### 11. Secure Configuration

**Environment Variables**:
- Never commit `.env` file
- Use strong APP_KEY
- Set proper file permissions (644 for files, 755 for directories)
- Disable debug mode in production
- Use HTTPS in production

---

## Implementation Best Practices

### 1. Code Organization

**Follow Laravel Standards**:
- PSR-12 coding style
- Service layer for complex business logic
- Repository pattern for data access (optional)
- Single Responsibility Principle
- DRY (Don't Repeat Yourself)

### 2. Model Best Practices

**Example Model Structure**:

File: `app/Models/Tutorial.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tutorial extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'content',
        'category',
        'difficulty_level',
        'image_path',
        'video_id',
        'description',
        'duration_minutes',
        'is_published',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'duration_minutes' => 'integer',
        'view_count' => 'integer',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByDifficulty($query, $level)
    {
        return $query->where('difficulty_level', $level);
    }

    // Accessors
    public function getThumbnailUrlAttribute()
    {
        if ($this->image_path) {
            return asset("storage/{$this->image_path}");
        }
        return $this->video_id 
            ? "https://img.youtube.com/vi/{$this->video_id}/maxresdefault.jpg"
            : asset('images/default-tutorial.png');
    }

    // Mutators
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = ucfirst($value);
    }

    // Helper Methods
    public function incrementViews()
    {
        $this->increment('view_count');
    }

    public function togglePublish()
    {
        $this->update(['is_published' => !$this->is_published]);
    }
}
```

### 3. Request Validation Pattern

**Centralized Validation**:
```php
// app/Http/Requests/Admin/StoreLibraryPartRequest.php
<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreLibraryPartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'manufacturer' => ['nullable', 'string', 'max:100'],
            'model_number' => ['nullable', 'string', 'max:100'],
            'specifications' => ['nullable', 'array'],
            'specifications.*.key' => ['required_with:specifications', 'string'],
            'specifications.*.value' => ['required_with:specifications', 'string'],
            'is_featured' => ['boolean'],
            'is_available' => ['boolean'],
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
            'is_available' => $this->boolean('is_available'),
        ]);
    }

    protected function passedValidation()
    {
        // Transform specifications array to JSON
        if ($this->has('specifications')) {
            $specs = collect($this->specifications)
                ->mapWithKeys(fn($item) => [$item['key'] => $item['value']])
                ->toArray();
            
            $this->merge(['specifications' => $specs]);
        }
    }
}
```

### 4. Service Layer Pattern

**For Complex Business Logic**:

File: `app/Services/TutorialService.php`

```php
<?php

namespace App\Services;

use App\Models\Tutorial;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class TutorialService
{
    public function createTutorial(array $data, ?UploadedFile $image = null): Tutorial
    {
        if ($image) {
            $data['image_path'] = $this->storeImage($image);
        }

        $data['created_by'] = auth()->id();
        
        return Tutorial::create($data);
    }

    public function updateTutorial(Tutorial $tutorial, array $data, ?UploadedFile $image = null): Tutorial
    {
        if ($image) {
            // Delete old image
            if ($tutorial->image_path) {
                Storage::delete($tutorial->image_path);
            }
            
            $data['image_path'] = $this->storeImage($image);
        }

        $data['updated_by'] = auth()->id();
        
        $tutorial->update($data);
        
        return $tutorial->fresh();
    }

    public function deleteTutorial(Tutorial $tutorial): bool
    {
        if ($tutorial->image_path) {
            Storage::delete($tutorial->image_path);
        }
        
        return $tutorial->delete();
    }

    protected function storeImage(UploadedFile $image): string
    {
        return $image->store('tutorials', 'public');
    }

    public function migrateHardcodedData(): void
    {
        // Migrate existing hardcoded tutorial data from TutorialController
        $hardcodedVideos = [
            // ... existing data from current TutorialController
        ];

        foreach ($hardcodedVideos as $video) {
            Tutorial::firstOrCreate(
                ['video_id' => $video['id']],
                [
                    'title' => $video['title'],
                    'description' => $video['description'],
                    'video_id' => $video['id'],
                    'category' => $this->categorizeVideo($video),
                    'difficulty_level' => 'beginner',
                    'is_published' => true,
                    'created_by' => 1, // Admin user
                ]
            );
        }
    }

    protected function categorizeVideo(array $video): string
    {
        // Logic to categorize based on title/description
        $title = strtolower($video['title']);
        
        if (str_contains($title, 'cpu') || str_contains($title, 'processor')) {
            return 'hardware';
        }
        
        if (str_contains($title, 'network') || str_contains($title, 'router')) {
            return 'networking';
        }
        
        return 'general';
    }
}
```

### 5. Testing Strategy

**Unit Tests**:
```php
// tests/Unit/Models/TutorialTest.php
public function test_tutorial_can_be_published()
{
    $tutorial = Tutorial::factory()->create(['is_published' => false]);
    
    $tutorial->togglePublish();
    
    $this->assertTrue($tutorial->is_published);
}
```

**Feature Tests**:
```php
// tests/Feature/Admin/TutorialControllerTest.php
public function test_admin_can_create_tutorial()
{
    $admin = User::factory()->admin()->create();
    
    $response = $this->actingAs($admin)
        ->post(route('admin.tutorials.store'), [
            'title' => 'Test Tutorial',
            'content' => 'Test content',
            'category' => 'hardware',
            'difficulty_level' => 'beginner',
        ]);
    
    $response->assertRedirect();
    $this->assertDatabaseHas('tutorials', ['title' => 'Test Tutorial']);
}

public function test_regular_user_cannot_access_admin_panel()
{
    $user = User::factory()->create(['role' => 'user']);
    
    $response = $this->actingAs($user)
        ->get(route('admin.dashboard'));
    
    $response->assertStatus(403);
}
```

### 6. Performance Optimization

**Eager Loading**:
```php
// Prevent N+1 queries
$tutorials = Tutorial::with(['creator', 'updater'])->paginate(20);
```

**Database Indexing**:
```php
// In migration
$table->index('category');
$table->index('difficulty_level');
$table->index(['is_published', 'created_at']);
```

**Caching**:
```php
// Cache expensive queries
$statistics = Cache::remember('admin.dashboard.stats', 300, function () {
    return [
        'users' => User::count(),
        'tutorials' => Tutorial::count(),
        'parts' => LibraryPart::count(),
    ];
});
```

### 7. Error Handling

**Graceful Error Handling**:
```php
try {
    $tutorial = $this->tutorialService->createTutorial($data, $image);
    
    return redirect()
        ->route('admin.tutorials.index')
        ->with('success', 'Tutorial created successfully!');
        
} catch (\Exception $e) {
    Log::error('Tutorial creation failed', [
        'error' => $e->getMessage(),
        'user' => auth()->id(),
        'data' => $data,
    ]);
    
    return back()
        ->withInput()
        ->with('error', 'Failed to create tutorial. Please try again.');
}
```

### 8. Soft Deletes Implementation

**Enable Recovery**:
```php
// In model
use SoftDeletes;

// In controller
public function destroy(Tutorial $tutorial)
{
    $tutorial->delete(); // Soft delete
    return redirect()->route('admin.tutorials.index')
        ->with('success', 'Tutorial deleted successfully!');
}

public function restore($id)
{
    $tutorial = Tutorial::withTrashed()->findOrFail($id);
    $tutorial->restore();
    
    return redirect()->route('admin.tutorials.index')
        ->with('success', 'Tutorial restored successfully!');
}
```

### 9. Image Optimization

**Process Uploaded Images**:
```php
use Intervention\Image\Facades\Image;

protected function storeImage(UploadedFile $file): string
{
    $filename = uniqid() . '.webp';
    $path = storage_path('app/public/tutorials/' . $filename);
    
    // Resize and optimize
    Image::make($file)
        ->resize(1200, null, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        })
        ->encode('webp', 85)
        ->save($path);
    
    return 'tutorials/' . $filename;
}
```

### 10. API Response Format (If Building API)

**Consistent Response Structure**:
```php
// app/Traits/ApiResponse.php
trait ApiResponse
{
    protected function success($data, $message = null, $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    protected function error($message, $code = 400, $errors = [])
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }
}
```

---

## Implementation Roadmap

### Phase 1: Database & Models (Week 1)

**Tasks**:
- [ ] Create migrations for users table modifications
- [ ] Create tutorials table migration
- [ ] Create library_parts table migration
- [ ] Create activity_logs table migration (optional)
- [ ] Create Tutorial model with relationships
- [ ] Create LibraryPart model with relationships
- [ ] Create model factories for testing
- [ ] Create database seeders
- [ ] Run migrations and verify

**Deliverables**:
- All database tables created
- Models with proper relationships
- Test data seeded

### Phase 2: Authentication & Authorization (Week 1-2)

**Tasks**:
- [ ] Create IsAdmin middleware
- [ ] Register middleware in bootstrap/app.php
- [ ] Add admin helper methods to User model
- [ ] Define authorization gates
- [ ] Update LoginController for admin check
- [ ] Create admin user seeder
- [ ] Test authentication flow

**Deliverables**:
- Working admin authentication
- Role-based access control
- Admin middleware protecting routes

### Phase 3: Admin Controllers (Week 2)

**Tasks**:
- [ ] Create Admin namespace directory
- [ ] Create AdminController (dashboard)
- [ ] Create UserController (CRUD)
- [ ] Create TutorialController (CRUD)
- [ ] Create LibraryPartController (CRUD)
- [ ] Create form request validation classes
- [ ] Implement service layer classes
- [ ] Add error handling

**Deliverables**:
- All admin controllers functional
- Form validation working
- Business logic separated in services

### Phase 4: Routes (Week 2)

**Tasks**:
- [ ] Define admin route group
- [ ] Add resource routes for users
- [ ] Add resource routes for tutorials
- [ ] Add resource routes for library parts
- [ ] Add custom routes (toggle actions, bulk operations)
- [ ] Test all route declarations
- [ ] Document route naming conventions

**Deliverables**:
- Complete admin routing structure
- All routes protected with middleware
- Route documentation

### Phase 5: Views & UI (Week 3-4)

**Tasks**:
- [ ] Create admin layout template
- [ ] Create sidebar component
- [ ] Create header component
- [ ] Create dashboard view
- [ ] Create user management views (index, create, edit, show)
- [ ] Create tutorial management views
- [ ] Create library parts management views
- [ ] Create reusable Blade components
- [ ] Style with Tailwind CSS
- [ ] Add JavaScript interactions

**Deliverables**:
- Complete admin UI
- Responsive design
- Consistent user experience

### Phase 6: Data Migration (Week 4)

**Tasks**:
- [ ] Create tutorial data migration script
- [ ] Migrate hardcoded tutorial data to database
- [ ] Create library parts migration script
- [ ] Migrate hardcoded parts data to database
- [ ] Update public-facing controllers to use database
- [ ] Test data integrity

**Deliverables**:
- All hardcoded data in database
- Public pages using database
- Legacy code removed

### Phase 7: Testing & Security (Week 5)

**Tasks**:
- [ ] Write unit tests for models
- [ ] Write feature tests for controllers
- [ ] Implement CSRF protection
- [ ] Add rate limiting
- [ ] Implement file upload security
- [ ] Add activity logging
- [ ] Security audit
- [ ] Performance optimization

**Deliverables**:
- Comprehensive test coverage
- Security measures implemented
- Performance benchmarks met

### Phase 8: Documentation & Deployment (Week 5-6)

**Tasks**:
- [ ] Write user documentation
- [ ] Write developer documentation
- [ ] Create deployment guide
- [ ] Set up production environment
- [ ] Configure environment variables
- [ ] Run production migrations
- [ ] Deploy admin panel
- [ ] Monitor for issues

**Deliverables**:
- Complete documentation
- Production-ready deployment
- Monitoring in place

---

## Summary

This comprehensive architecture provides a solid foundation for the Technavi Admin Panel. The design emphasizes:

1. **Security**: Multiple layers of protection (authentication, authorization, validation, CSRF, rate limiting)
2. **Scalability**: Modular design allows easy addition of new features
3. **Maintainability**: Clean code structure following Laravel best practices
4. **User Experience**: Intuitive interface with consistent design patterns
5. **Performance**: Optimized queries, caching, and efficient resource management

The implementation can be executed in phases, allowing for iterative development and testing. Each phase builds upon the previous one, ensuring a stable and functional system at every stage.

---

## Next Steps

After reviewing this architecture document:

1. **Approval**: Get stakeholder approval on the proposed architecture
2. **Refinement**: Adjust based on specific business requirements or constraints
3. **Implementation**: Begin Phase 1 with database and model creation
4. **Iteration**: Use agile methodology to develop in sprints
5. **Review**: Regular code reviews and testing throughout development

This architecture is ready for implementation by the Code mode or development team. All specifications are detailed enough to begin development immediately while maintaining flexibility for adjustments based on real-world requirements.