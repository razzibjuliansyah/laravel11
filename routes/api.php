<?php

use App\Http\Controllers\AdminAuthController;
use Illuminate\Support\Facades\Route;

// Publik (tanpa token)
Route::post('/register', [AdminAuthController::class, 'register']);
Route::post('/login', [AdminAuthController::class, 'login']);

// Wajib Bearer Token
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/users', [AdminAuthController::class, 'index']);
    Route::post('/users', [AdminAuthController::class, 'store']);
    Route::put('/users/{id}', [AdminAuthController::class, 'update']);
    Route::delete('/users/{id}', [AdminAuthController::class, 'destroy']);
});