<?php

use App\Enums\UserRole;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Member 3: Material Supply Storefront, Cart & Checkout
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'addToCart'])->name('add');
    Route::patch('/{product}', [CartController::class, 'updateQuantity'])->name('update');
    Route::delete('/{product}', [CartController::class, 'removeFromCart'])->name('remove');
    Route::delete('/', [CartController::class, 'clearCart'])->name('clear');
});

Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/', [CheckoutController::class, 'store'])->name('store');
    Route::get('/confirmation/{order:order_number}', [CheckoutController::class, 'confirmation'])->name('confirmation');
});

// Public frontend pages (shell view ready for Member 4 controller)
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
