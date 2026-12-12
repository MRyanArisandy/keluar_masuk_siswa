<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PerizinanController;
use Illuminate\Support\Facades\Route;

// Single Login / Session Endpoints (NISN/NIP based)
Route::post('/api/login', [AuthController::class, 'login']);
Route::post('/api/logout', [AuthController::class, 'logout']);
Route::get('/api/me', [AuthController::class, 'me']);

// Protected API Endpoints
Route::middleware('auth')->group(function () {
    Route::get('/api/users', [AuthController::class, 'users']);
    Route::post('/api/users', [AuthController::class, 'storeUser']);

    Route::get('/api/kelas', [KelasController::class, 'index']);
    Route::post('/api/kelas', [KelasController::class, 'store']);

    Route::prefix('api/perizinan')->group(function () {
        Route::get('/', [PerizinanController::class, 'index']);
        Route::post('/', [PerizinanController::class, 'store']);
        Route::get('/stats', [PerizinanController::class, 'stats']);
        Route::patch('/{id}/status', [PerizinanController::class, 'updateStatus']);
        Route::patch('/{id}/konfirmasi', [PerizinanController::class, 'konfirmasiKembali']);
        Route::patch('/{id}/batal', [PerizinanController::class, 'batalkan']);
        Route::patch('/{id}/lapor-gerbang', [PerizinanController::class, 'laporDiGerbang']);
    });
});

// Landing Page & Auth Routes
Route::get('/', function () {
    return view('welcome', ['initialRoute' => 'landing']);
})->name('landing');

Route::get('/login', function () {
    return view('welcome', ['initialRoute' => 'login']);
})->name('login');

Route::get('/dashboard', function () {
    return view('welcome', ['initialRoute' => 'dashboard']);
})->name('dashboard');

// Dedicated Per-Page URL Routes (tanpa fallback agar URL tidak valid menghasilkan 404)
$pageRoutes = [
    '/siswa/dashboard' => 'siswa-dashboard',
    '/siswa/ajukan' => 'siswa-ajukan',
    '/siswa/riwayat' => 'siswa-riwayat',
    '/siswa/profil' => 'siswa-profil',
    '/guru/dashboard' => 'guru-dashboard',
    '/guru/aktif' => 'guru-aktif',
    '/guru/riwayat' => 'guru-riwayat',
    '/guru/laporan' => 'guru-laporan',
    '/satpam/aktif' => 'satpam-aktif',
    '/satpam/riwayat' => 'satpam-riwayat',
    '/admin/dashboard' => 'admin-dashboard',
    '/admin/siswa' => 'admin-siswa',
    '/admin/guru' => 'admin-guru',
    '/admin/kelas' => 'admin-kelas',
    '/admin/laporan' => 'admin-laporan',
    '/admin/pengaturan' => 'admin-pengaturan',
];

foreach ($pageRoutes as $uri => $routeKey) {
    Route::get($uri, fn () => view('welcome', ['initialRoute' => $routeKey]))->name("page.{$routeKey}");
}
