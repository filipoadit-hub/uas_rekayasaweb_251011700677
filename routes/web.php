<?php

use App\Http\Controllers\AsetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeminjamanController;
use App\Models\Aset;
use App\Models\Peminjaman;
use App\Models\Perawatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('peminjam.dashboard');
    }
    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // Dashboard per role
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            $stats = [
                'total_aset' => Aset::count(),
                'aset_tersedia' => Aset::where('status', 'tersedia')->count(),
                'peminjaman_menunggu' => Peminjaman::where('status', 'menunggu')->count(),
                'total_perawatan' => Perawatan::count(),
            ];
            return view('admin.dashboard', compact('stats'));
        })->name('dashboard');
    });

    Route::middleware('role:peminjam')->prefix('peminjam')->name('peminjam.')->group(function () {
        Route::get('/dashboard', function () {
            $stats = [
                'aset_tersedia' => Aset::where('status', 'tersedia')->count(),
                'pinjaman_saya' => Peminjaman::where('user_id', Auth::id())->count(),
                'menunggu_persetujuan' => Peminjaman::where('user_id', Auth::id())->where('status', 'menunggu')->count(),
            ];
            return view('peminjam.dashboard', compact('stats'));
        })->name('dashboard');
    });

    // CRUD Aset (Admin: kelola penuh; Peminjam: lihat daftar & detail)
    Route::middleware('role:admin')->group(function () {
        Route::get('/aset/create', [AsetController::class, 'create'])->name('aset.create');
        Route::post('/aset', [AsetController::class, 'store'])->name('aset.store');
        Route::get('/aset/{aset}/edit', [AsetController::class, 'edit'])->name('aset.edit');
        Route::put('/aset/{aset}', [AsetController::class, 'update'])->name('aset.update');
        Route::delete('/aset/{aset}', [AsetController::class, 'destroy'])->name('aset.destroy');

        // Aksi Persetujuan & Pengembalian Peminjaman
        Route::patch('/peminjaman/{peminjaman}/setujui', [PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
        Route::patch('/peminjaman/{peminjaman}/tolak', [PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
        Route::patch('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    });

    Route::get('/aset', [AsetController::class, 'index'])->name('aset.index');
    Route::get('/aset/{aset}', [AsetController::class, 'show'])->name('aset.show');

    // CRUD Peminjaman
    Route::resource('peminjaman', PeminjamanController::class);
});