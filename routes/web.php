<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;

// ==========================================
// RUTE PUBLIK (Akses Umum)
// ==========================================
Route::get('/', function () {
    return view('page.home');
})->name('home');

Route::get('/profile', function () {
    return view('page.profile');
})->name('profile.index');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/about', function () {
    return view('page.about');
})->name('about');

Route::get('/contact', function () {
    return view('page.contact');
})->name('contact');

// ==========================================
// RUTE AUTHENTICATION (Login & Logout)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// RUTE ADMIN (Dilindungi Middleware Auth & Prefiks /admin)
// ==========================================
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Dashboard Admin (Menjadi halaman pertama yang diakses setelah login)
    Route::get('/', [AuthController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/dashboard', [AuthController::class, 'dashboard']);

    // Halaman Profil (Mengarah ke view page.profile milik mahasiswa)
    Route::get('/profile', [AuthController::class, 'profile'])->name('admin.profile');

    // Halaman Data Users (tampilan AJAX yang memanggil API /api/users)
    Route::get('/users', [AdminAuthController::class, 'halamanUsers'])->name('admin.users.index');

    // CRUD Projects Admin & Cetak PDF
    Route::get('/projects', [ProjectController::class, 'adminIndex'])->name('admin.projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('admin.projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('admin.projects.store');
    
    // Rute Cetak PDF (Diletakkan sebelum parameter {id} agar tidak bentrok)
    Route::get('/projects/pdf', [ProjectController::class, 'exportPdf'])->name('admin.projects.pdf');

    Route::get('/projects/{id}/edit', [ProjectController::class, 'edit'])->name('admin.projects.edit');
    Route::put('/projects/{id}', [ProjectController::class, 'update'])->name('admin.projects.update');
    Route::delete('/projects/{id}', [ProjectController::class, 'destroy'])->name('admin.projects.destroy');
});