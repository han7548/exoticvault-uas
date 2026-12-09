<?php

use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\WarrantyClaimController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    // Member 1: T1 Checkout & Orders
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Member 4: T5 DOA Warranty Claims
    Route::get('warranty-claims', [WarrantyClaimController::class, 'index'])->name('warranty-claims.index');
    Route::get('warranty-claims/create', [WarrantyClaimController::class, 'create'])->name('warranty-claims.create');
    Route::post('warranty-claims', [WarrantyClaimController::class, 'store'])->name('warranty-claims.store');
    Route::get('warranty-claims/{warrantyClaim}', [WarrantyClaimController::class, 'show'])->name('warranty-claims.show');
});