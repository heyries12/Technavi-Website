<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LibraryPartsController;
use App\Http\Controllers\CoreComponentsController;
use App\Http\Controllers\PeripheralController;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TutorialController as AdminTutorialController;
use App\Http\Controllers\Admin\LibraryPartController;

// Public landing page. Registration remains available at /signup.
Route::get('/', [HomeController::class, 'index'])->name('home');

// Home page route
Route::get('/home', [HomeController::class, 'index'])->name('home.page');

// Search route
Route::get('/search', [SearchController::class, 'search'])->name('search');

// === NEW: About Us route ===
Route::get('/about', function () {
    return view('aboutpage.about');
})->name('about');

// === NEW: Profile routes ===
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return view('profile.view');
    })->name('profile');
    
    Route::get('/profile/edit', function () {
        return view('profile.profile');
    })->name('profile.edit');
    
    Route::post('/profile/update', [App\Http\Controllers\SettingsController::class, 'updateProfile'])->name('profile.update');
});

// === Settings routes ===
Route::middleware('auth')->group(function () {
    Route::get('/settings', [App\Http\Controllers\SettingsController::class, 'index'])->name('settings');
    Route::post('/settings/update', [App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');
});

// === Tutorial routes ===
Route::get('/tutorial', [TutorialController::class, 'index'])->name('tutorial');
Route::get('/tutorial/{slug}', [TutorialController::class, 'show'])->name('tutorial.show');

// === Library Parts routes ===
Route::get('/library/core-components', [CoreComponentsController::class, 'index'])->name('library.core');
Route::get('/library/peripheral', [PeripheralController::class, 'index'])->name('library.peripheral');

Route::prefix('parts')->name('parts.')->group(function () {
    Route::get('/core', [LibraryPartsController::class, 'coreComponents'])->name('parts.core');
    Route::get('/graphics', [LibraryPartsController::class, 'graphics'])->name('graphics');
    Route::get('/peripheral', [PeripheralController::class, 'index'])->name('peripheral');
    Route::get('/network', [LibraryPartsController::class, 'network'])->name('network');
    Route::get('/external', [LibraryPartsController::class, 'external'])->name('external');
    Route::get('/{slug}', [LibraryPartsController::class, 'show'])->name('show');
});

// Login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Password recovery
Route::get('/forgot-password', [PasswordController::class, 'request'])->name('password.request');
Route::post('/forgot-password', [PasswordController::class, 'email'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordController::class, 'reset'])->name('password.reset');
Route::post('/reset-password', [PasswordController::class, 'update'])->name('password.update');

// Google authentication
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

// Signup wizard routes
Route::prefix('signup')->group(function () {
    // Step 1: Name entry
    Route::get('/', [SignupController::class, 'showStep1'])->name('signup.step1');
    Route::post('/', [SignupController::class, 'processStep1'])->name('signup.process1');

    // Step 2: Role selection
    Route::get('/role', [SignupController::class, 'showStep2'])->name('signup.step2');
    Route::post('/role', [SignupController::class, 'processStep2'])->name('signup.process2');

    // Step 3: Student path (conditional)
    Route::get('/student', [SignupController::class, 'showStep3'])->name('signup.step3');
    Route::post('/student', [SignupController::class, 'processStep3'])->name('signup.process3');

    // New Student Registration Form
    Route::get('/student/form', [SignupController::class, 'showStudentForm'])->name('signup.student.form');
    Route::post('/student/register', [SignupController::class, 'processStudentForm'])->name('signup.student.submit');

    // Step 4: IT Professional path (conditional)
    Route::get('/professional', [SignupController::class, 'showStep4'])->name('signup.step4');
    Route::post('/professional', [SignupController::class, 'processStep4'])->name('signup.process4');

    // Step 5: Additional info
    Route::get('/additional', [SignupController::class, 'showStep5'])->name('signup.step5');
    Route::post('/additional', [SignupController::class, 'processStep5'])->name('signup.process5');

    // Step 6: Success page
    Route::get('/success', [SignupController::class, 'showSuccess'])->name('signup.success');

    // Clear session
    Route::post('/clear', [SignupController::class, 'clearSession'])->name('signup.clear');
});

// ============================
// Admin Routes
// ============================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    
    // Users Management
    Route::resource('users', UserController::class);
    Route::post('users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    
    // Tutorials Management
    Route::resource('tutorials', AdminTutorialController::class);
    Route::post('tutorials/{id}/toggle-publish', [AdminTutorialController::class, 'togglePublish'])->name('tutorials.toggle-publish');
    
    // Library Parts Management
    Route::resource('library-parts', LibraryPartController::class);
    Route::post('library-parts/{id}/toggle-featured', [LibraryPartController::class, 'toggleFeatured'])->name('library-parts.toggle-featured');
    Route::post('library-parts/{id}/toggle-availability', [LibraryPartController::class, 'toggleAvailability'])->name('library-parts.toggle-availability');
});
