<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\LokasiBarangController;
use App\Http\Controllers\PerolehanBarangController;

/*
|--------------------------------------------------------------------------
| 🌐 PUBLIK
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('pagehome.index'))->name('home');

Route::get('/ruangan-publik', [LokasiBarangController::class, 'publicIndex'])
    ->name('ruangan.public');

Route::get('/ruangan/{id}/barang', [LokasiBarangController::class, 'showBarang'])
    ->name('barang.per.ruangan');

/*
|--------------------------------------------------------------------------
| 🔐 AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| 🔁 DASHBOARD REDIRECT (SETELAH LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'staf') {
        return redirect()->route('staf.dashboard');
    }

    abort(403, 'Role tidak dikenali');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| 👤 PROFIL (ADMIN & STAF)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| 🛠️ ADMIN AREA
|--------------------------------------------------------------------------
| role = admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', fn () => view('admin.dashboard'))
        ->name('admin.dashboard');

    Route::resource('lokasi', LokasiBarangController::class);
    Route::resource('perolehan', PerolehanBarangController::class);
});

/*
|--------------------------------------------------------------------------
| 👷 STAF DASHBOARD
|--------------------------------------------------------------------------
| role = staf
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:staf'])->group(function () {

    Route::get('/staf/dashboard', fn () => view('staf.dashboard'))
        ->name('staf.dashboard');
});

/*
|--------------------------------------------------------------------------
| 📦 BARANG (ADMIN & STAF)
|--------------------------------------------------------------------------
| - Admin : semua barang
| - Staf  : otomatis dibatasi di controller (ruangan sendiri)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::resource('barang', BarangController::class);
});
