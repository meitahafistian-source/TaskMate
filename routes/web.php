<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\RiwayatPengerjaanController;
use App\Http\Controllers\ProfileController;

// HALAMAN UTAMA (LANDING PAGE)
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('home');

// LOGIN, REGISTER, DAN LUPA PASSWORD
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'storeRegister'])
        ->name('register.store');

    // LUPA PASSWORD: step 1 verifikasi email + PIN, step 2 set password baru
    Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password/verify', [AuthController::class, 'verifyRecoveryPin'])
        ->name('password.verify');

    Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])
        ->name('password.reset.form');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});

// HALAMAN YANG HARUS LOGIN
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // PENGATURAN PIN PEMULIHAN
    Route::get('/pengaturan-pin', [AuthController::class, 'recoveryPin'])
        ->name('recovery.pin');

    Route::post('/pengaturan-pin', [AuthController::class, 'saveRecoveryPin'])
        ->name('recovery.pin.save');

    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('mahasiswa.index');

    Route::get('/riwayat', [RiwayatPengerjaanController::class, 'index'])
        ->name('riwayat.index');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // TUGAS
    Route::get('/tugas', [TugasController::class, 'index'])
        ->name('tugas.index');

    Route::post('/tugas', [TugasController::class, 'store'])
        ->name('tugas.store');

    Route::patch('/tugas/{id}/status', [TugasController::class, 'updateStatus'])
        ->name('tugas.updateStatus');

    Route::delete('/tugas/{id}', [TugasController::class, 'destroy'])
        ->name('tugas.destroy');

    Route::delete('/revisi/{id}', [TugasController::class, 'destroyRevisi'])
        ->name('revisi.destroy');

    // UPDATE PROGRESS TUGAS
    Route::patch('/tugas/{id}/progress', [TugasController::class, 'updateProgress'])
        ->name('tugas.updateProgress');

    // TAMBAH REVISI TUGAS
    Route::post('/tugas/{id}/revisi', [TugasController::class, 'storeRevisi'])
        ->name('tugas.storeRevisi');

    // UPDATE STATUS REVISI
    Route::patch('/revisi/{id}/status', [TugasController::class, 'updateRevisi'])
        ->name('revisi.updateStatus');

    // MATA KULIAH
    Route::get('/mata-kuliah', [MataKuliahController::class, 'index'])
        ->name('mata_kuliah.index');

    Route::post('/mata-kuliah', [MataKuliahController::class, 'store'])
        ->name('mata_kuliah.store');

    Route::put('/mata-kuliah/{id}', [MataKuliahController::class, 'update'])
        ->name('mata_kuliah.update');

    Route::delete('/mata-kuliah/{id}', [MataKuliahController::class, 'destroy'])
        ->name('mata_kuliah.destroy');

    // PROFIL
        Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');
    
        Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');    
});

// TEMPORARY MIGRATE ROUTE — HAPUS SETELAH MIGRASI BERHASIL
Route::get('/run-migrate-taskmate2026', function () {
    try {
        // Clear config cache dulu
        \Illuminate\Support\Facades\Artisan::call('config:clear');

        // Debug: tampilkan nilai env yang terbaca server
        $debug = [
            'DB_HOST' => env('DB_HOST'),
            'DB_PORT' => env('DB_PORT'),
            'DB_DATABASE' => env('DB_DATABASE'),
            'DB_USERNAME' => env('DB_USERNAME'),
            'DB_SSL_CA' => env('DB_SSL_CA') ? '(ada, panjang: ' . strlen(env('DB_SSL_CA')) . ')' : '(kosong)',
            'MYSQL_ATTR_SSL_CA' => env('MYSQL_ATTR_SSL_CA') ?: '(kosong)',
        ];

        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $out = \Illuminate\Support\Facades\Artisan::output();
        return '<pre>ENV: ' . json_encode($debug, JSON_PRETTY_PRINT) . "\n\nOK: " . $out . '</pre>';
    } catch (\Throwable $e) {
        return '<pre>ERROR: ' . $e->getMessage() . "\n\nENV: " . json_encode($debug ?? [], JSON_PRETTY_PRINT) . '</pre>';
    }
});
