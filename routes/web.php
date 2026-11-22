<?php

use App\Enums\UserRole;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Public frontend pages (shell views ready for Member 3 & Member 4 controllers)
Route::view('/shop', 'shop.index')->name('shop.index');
Route::view('/cart', 'cart.index')->name('cart.index');
Route::view('/services', 'services.index')->name('services.index');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'active'])->name('dashboard');

Route::middleware(['auth', 'verified', 'isAdmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard', [
                'totalUsers' => User::count(),
                'adminCount' => User::where('role', UserRole::ADMIN)->count(),
                'staffCount' => User::where('role', UserRole::STAFF)->count(),
                'clientCount' => User::where('role', UserRole::CLIENT)->count(),
            ]);
        })->name('dashboard');
    });

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
