<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiodataController;

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('biodata.index');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle.login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'check.age', 'check.location', 'check.active', 'check.email', 'check.device'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Both admin and user can view index
    Route::get('biodata', [BiodataController::class, 'index'])->name('biodata.index');

    // User Activities
    Route::get('user/activities', [\App\Http\Controllers\LoginActivityController::class, 'userIndex'])->name('activities.user');

    // Biodata management (User owns their data, Admin manages all)
    Route::get('biodata/create', [BiodataController::class, 'create'])->name('biodata.create');
    Route::post('biodata', [BiodataController::class, 'store'])->name('biodata.store');
    Route::get('biodata/{biodatum}/edit', [BiodataController::class, 'edit'])->name('biodata.edit');
    Route::put('biodata/{biodatum}', [BiodataController::class, 'update'])->name('biodata.update');
    Route::delete('biodata/{biodatum}', [BiodataController::class, 'destroy'])->name('biodata.destroy');

    // Admin only routes
    Route::middleware(['role:admin'])->group(function () {
        // Admin Activities
        Route::get('admin/activities', [\App\Http\Controllers\LoginActivityController::class, 'index'])->name('activities.index');
    });

    // Both admin and user can view show
    Route::get('biodata/{biodatum}', [BiodataController::class, 'show'])->name('biodata.show');

    // Additional User Menus
    Route::get('/help', function () {
        return view('pages.help');
    })->name('help');

    Route::get('/contact', function () {
        return view('pages.contact');
    })->name('contact');

    Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

    // Admin Messages Management
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/admin/messages', [\App\Http\Controllers\ContactController::class, 'index'])->name('messages.index');
        Route::get('/admin/messages/{id}', [\App\Http\Controllers\ContactController::class, 'show'])->name('messages.show');
        Route::delete('/admin/messages/{id}', [\App\Http\Controllers\ContactController::class, 'destroy'])->name('messages.destroy');
    });

    // Profile Settings
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Export
    Route::get('/export/csv', [\App\Http\Controllers\ExportController::class, 'exportCsv'])->name('export.csv');
});
