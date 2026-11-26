<?php

use App\Enums\UserRole;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StorefrontController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/services', [StorefrontController::class, 'services'])->name('services.index');
Route::get('/shop', [StorefrontController::class, 'shop'])->name('shop.index');
Route::get('/product/{slug}', [StorefrontController::class, 'product'])->name('products.show');
Route::get('/cart', [StorefrontController::class, 'cart'])->name('cart.index');
Route::get('/checkout', [StorefrontController::class, 'checkout'])->name('checkout.index');
Route::post('/checkout', [StorefrontController::class, 'placeOrder'])->name('checkout.store');
Route::get('/my-account', [StorefrontController::class, 'portal'])->name('portal');
Route::post('/my-account/logout', [StorefrontController::class, 'portalLogout'])
    ->middleware('auth')
    ->name('portal.logout');
Route::view('/privacy-policy', 'privacy')->name('privacy');
Route::view('/refund_returns', 'refund-returns')->name('refund.returns');
Route::post('/ajax/gwapo', [StorefrontController::class, 'ajax'])->name('gwapo.ajax');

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
