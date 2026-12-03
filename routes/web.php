<?php

use App\Http\Controllers\Admin\AdminCatalogController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminInquiryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceWorkflowController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/services', [StorefrontController::class, 'services'])->name('services.index');
Route::get('/inquiry', [InquiryController::class, 'index'])->name('inquiry.index');
Route::post('/inquiry', [InquiryController::class, 'store'])->name('inquiry.store');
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

// Services Paperwork, Printable BOQ Proposal & Milestone Billing
Route::get('/services/inquiries/{inquiry}/proposal', [ServiceWorkflowController::class, 'proposal'])->name('services.workflow.proposal');
Route::middleware(['auth'])->prefix('services/inquiries')->name('services.workflow.')->group(function () {
    Route::patch('/{inquiry}/workflow', [ServiceWorkflowController::class, 'updateWorkflow'])->name('update');
    Route::post('/{inquiry}/documents', [ServiceWorkflowController::class, 'uploadDocument'])->name('documents.store');
    Route::post('/{inquiry}/approve', [ServiceWorkflowController::class, 'approveProposal'])->name('approve');
    Route::post('/milestones/{milestone}/payment', [ServiceWorkflowController::class, 'submitMilestonePayment'])->name('milestones.payment');
    Route::patch('/milestones/{milestone}/status', [ServiceWorkflowController::class, 'updateMilestoneStatus'])->name('milestones.status');
    Route::patch('/permits/{permit}/status', [ServiceWorkflowController::class, 'updatePermitStatus'])->name('permits.status');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'active'])->name('dashboard');

Route::middleware(['auth', 'verified', 'isAdmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::patch('/inquiries/{inquiry}', [AdminInquiryController::class, 'update'])->name('inquiries.update');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');

        Route::get('/catalog', [AdminCatalogController::class, 'index'])->name('catalog.index');
        Route::post('/catalog', [AdminCatalogController::class, 'store'])->name('catalog.store');
        Route::get('/catalog/{product}/edit', [AdminCatalogController::class, 'edit'])->name('catalog.edit');
        Route::patch('/catalog/{product}', [AdminCatalogController::class, 'update'])->name('catalog.update');
        Route::delete('/catalog/{product}', [AdminCatalogController::class, 'destroy'])->name('catalog.destroy');
    });

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
