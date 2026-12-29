
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\AnggotaPortalController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard berdasarkan role
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'pengelola') {
        return redirect()->route('pengelola.dashboard');
    }

    return redirect()->route('anggota.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Dashboard Admin
Route::get('/admin/dashboard', function () {
    return view('dashboard', [
        'totalBuku' => DB::table('bukus')->count(),
        'totalAnggota' => DB::table('anggotas')->count(),
        'peminjamanAktif' => DB::table('peminjamen')->where('status', 'dipinjam')->count(),
        'totalPengembalian' => DB::table('pengembalians')->count(),
    ]);
})->middleware(['auth', 'verified', 'role:admin'])->name('admin.dashboard');

// Dashboard Pengelola
Route::get('/pengelola/dashboard', function () {
    return view('dashboard', [
        'totalBuku' => DB::table('bukus')->count(),
        'totalAnggota' => DB::table('anggotas')->count(),
        'peminjamanAktif' => DB::table('peminjamen')->where('status', 'dipinjam')->count(),
        'totalPengembalian' => DB::table('pengembalians')->count(),
    ]);
})->middleware(['auth', 'verified', 'role:pengelola'])->name('pengelola.dashboard');

// Dashboard Anggota
Route::get('/anggota/dashboard', function () {
    return view('dashboard', [
        'totalBuku' => DB::table('bukus')->count(),
        'totalAnggota' => DB::table('anggotas')->count(),
        'peminjamanAktif' => DB::table('peminjamen')->where('status', 'dipinjam')->count(),
        'totalPengembalian' => DB::table('pengembalians')->count(),
    ]);
})->middleware(['auth', 'verified', 'role:anggota'])->name('anggota.dashboard');

// Profil semua pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Manajemen Pengguna - KHUSUS ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/users')
    ->name('admin.users.')
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\UserManagementController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\UserManagementController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\UserManagementController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [\App\Http\Controllers\UserManagementController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\UserManagementController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\UserManagementController::class, 'destroy'])->name('destroy');
    });

// Fitur Admin dan Pengelola
Route::middleware(['auth', 'role:admin,pengelola'])->group(function () {
    Route::resource('buku', BukuController::class)->except(['show']);
    Route::resource('anggota', AnggotaController::class)->except(['show']);
    Route::resource('peminjaman', PeminjamanController::class)->except(['show']);

    Route::get('/pengembalian', [PengembalianController::class, 'index'])
        ->name('pengembalian.index');

    Route::post('/pengembalian/{peminjaman}', [PengembalianController::class, 'store'])
        ->name('pengembalian.store');

    Route::get('/laporan', [\App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/pdf', [\App\Http\Controllers\LaporanController::class, 'pdf'])->name('laporan.pdf');
});

// Fitur khusus Anggota
Route::middleware(['auth', 'role:anggota'])->prefix('anggota')->name('anggota.portal.')->group(function () {
    Route::get('/katalog', [AnggotaPortalController::class, 'katalog'])
        ->name('katalog');

    Route::get('/peminjaman/ajukan/{id}', [AnggotaPortalController::class, 'formAjukan'])
        ->name('ajukan.form');

    Route::post('/peminjaman/ajukan/{id}', [AnggotaPortalController::class, 'ajukan'])
        ->name('ajukan');

    Route::get('/riwayat', [AnggotaPortalController::class, 'riwayat'])
        ->name('riwayat');
});

require __DIR__.'/auth.php';

