<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\TourismSpotController;
use Illuminate\Support\Facades\Route;
use App\Models\TourismSpot;
use App\Models\User;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/peta-sebaran', [HomeController::class, 'peta'])->name('peta');

// --- HALAMAN DASHBOARD (Hanya bisa diakses jika Login) ---
Route::get('/dashboard', function () {
    $totalSpots = TourismSpot::count();
    $totalAdmins = User::count();
    $latestSpots = TourismSpot::latest()->limit(5)->get();
    return view('dashboard', compact('totalSpots', 'totalAdmins', 'latestSpots'));
})->middleware(['auth', 'verified'])->name('dashboard');

// --- GRUP ROUTE ADMIN/USER ---
Route::middleware('auth')->group(function () {

    // Route untuk Profil (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route untuk Kelola Wisata (CRUD)
    Route::resource('admin/spots', TourismSpotController::class);
});

require __DIR__ . '/auth.php';
