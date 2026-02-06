<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DownloadFileController;
use App\Http\Controllers\Admin\LicenseController;
use Illuminate\Support\Facades\Route;

// 1. Landing Page (Public)
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// 1. Dashboard (Main Entry)
Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified', 'admin'])->name('dashboard'); // Added 'admin' here

// 2. Admin Group (Protected by Auth & Admin Role)
Route::middleware(['auth', 'admin' , 'verified'])->prefix('admin')->group(function () {

    // Manage Sections
    Route::get('/content', [ContentController::class, 'index'])->name('admin.contents.index');
    Route::get('/contents/{content}/edit', [ContentController::class, 'edit'])->name('admin.contents.edit');
    Route::put('/contents/{content}', [ContentController::class, 'update'])->name('admin.contents.update');
    
    // Site Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings/update', [SettingController::class, 'update'])->name('admin.settings.update');

    
    // Download Files Routes
    Route::get('/download-files', [DownloadFileController::class, 'index'])->name('admin.download-files.index');
    Route::get('/download-files/create', [DownloadFileController::class, 'create'])->name('admin.download-files.create');
    Route::post('/download-files', [DownloadFileController::class, 'store'])->name('admin.download-files.store');
    Route::get('/download-files/{id}/edit', [DownloadFileController::class, 'edit'])->name('admin.download-files.edit');
    Route::put('/download-files/{id}', [DownloadFileController::class, 'update'])->name('admin.download-files.update');
    Route::delete('/download-files/{id}', [DownloadFileController::class, 'destroy'])->name('admin.download-files.destroy');

    // License Management
    Route::get('/licenses', [LicenseController::class, 'index'])->name('admin.licenses.index');
    Route::post('/licenses/{user}/extend', [LicenseController::class, 'extend'])->name('admin.licenses.extend');
    Route::post('/licenses/{user}/reject', [LicenseController::class, 'reject'])->name('admin.licenses.reject');
    Route::post('/licenses/{user}/toggle', [LicenseController::class, 'toggleStatus'])->name('admin.licenses.toggle');
    Route::delete('/licenses/{user}', [LicenseController::class, 'destroy'])->name('admin.licenses.destroy');

    // Secure Download Function
    // Route::get('/download-files/download/{id}', [DownloadFileController::class, 'download'])
    //      ->name('admin.download-files.download');    
});

    
    // --- Public Routes for all Logged-in Users (Admin & Regular Users) ---
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/download/verify/{id}', [DownloadFileController::class, 'showVerification'])->name('download.verify');
    
    Route::post('/download/process-verify/{id}', [DownloadFileController::class, 'processVerification'])->name('download.process');
    
     Route::get('/download-files/download/{id}', [DownloadFileController::class, 'download'])
         ->name('admin.download-files.download');
         
    // This allows ANY logged-in user to edit their profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';


