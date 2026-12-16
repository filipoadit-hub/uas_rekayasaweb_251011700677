<?php

use App\Http\Controllers\AuthController;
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

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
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

Route::middleware(['auth', 'role:peminjam'])->prefix('peminjam')->name('peminjam.')->group(function () {
    Route::get('/dashboard', function () {
        $stats = [
            'aset_tersedia' => Aset::where('status', 'tersedia')->count(),
            'pinjaman_saya' => Peminjaman::where('user_id', Auth::id())->count(),
            'menunggu_persetujuan' => Peminjaman::where('user_id', Auth::id())->where('status', 'menunggu')->count(),
        ];
        return view('peminjam.dashboard', compact('stats'));
    })->name('dashboard');
});