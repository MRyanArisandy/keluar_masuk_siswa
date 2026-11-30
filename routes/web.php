<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerizinanController;
use Illuminate\Support\Facades\Route;

// Single Login / Session Endpoints (NISN/NIP based)
Route::post('/api/login', [AuthController::class, 'login']);
Route::post('/api/logout', [AuthController::class, 'logout']);
Route::get('/api/me', [AuthController::class, 'me']);

// Protected Admin & Perizinan API Endpoints
Route::middleware('auth')->group(function () {
    Route::get('/api/users', [AuthController::class, 'users']);

    Route::prefix('api/perizinan')->group(function () {
        Route::get('/', [PerizinanController::class, 'index']);
        Route::post('/', [PerizinanController::class, 'store']);
        Route::get('/stats', [PerizinanController::class, 'stats']);
        Route::patch('/{id}/status', [PerizinanController::class, 'updateStatus']);
        Route::patch('/{id}/konfirmasi', [PerizinanController::class, 'konfirmasiKembali']);
        Route::patch('/{id}/batal', [PerizinanController::class, 'batalkan']);
    });
});

// Main landing page / single login & SPA dashboard view
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('welcome');
})->name('login');

Route::get('/Login', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('welcome');
});

Route::get('/Dashboard', function () {
    return view('welcome');
});

Route::fallback(function () {
    return view('welcome');
});
