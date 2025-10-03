<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\SupirController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\PeminjamanController;
use App\Http\Controllers\Admin\PersetujuanController; // Tambahkan ini di atas


Route::get('/', function () {
    return view('welcome');
});

// routes/web.php
Route::get('/tentang-kami', function () {
    return view('pages.tentang');
})->name('tentang');

// routes/web.php

// ... (rute / dan /tentang-kami yang sudah ada)

// TAMBAHKAN DUA RUTE INI
Route::get('/layanan', function () {
    return view('pages.layanan');
})->name('layanan');

Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');

// Redirect setelah login berdasarkan role
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute umum yang butuh login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Grup Rute untuk Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('mobil', MobilController::class);
    Route::resource('supir', SupirController::class);
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    // Rute untuk registrasi user oleh admin
    // Anda bisa membuat UserController sendiri untuk ini

    // Rute untuk Approval
    Route::get('/persetujuan', [PersetujuanController::class, 'index'])->name('persetujuan.index');
    Route::patch('/persetujuan/{peminjaman}/approve', [PersetujuanController::class, 'approve'])->name('persetujuan.approve');
    Route::patch('/persetujuan/{peminjaman}/reject', [PersetujuanController::class, 'reject'])->name('persetujuan.reject');
});

// Grup Rute untuk User
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pinjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{peminjaman}/return', [PeminjamanController::class, 'returnForm'])->name('peminjaman.returnForm');
    Route::patch('/peminjaman/{peminjaman}/return', [PeminjamanController::class, 'returnSubmit'])->name('peminjaman.returnSubmit');
});


require __DIR__.'/auth.php';