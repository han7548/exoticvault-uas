<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RestockController;
use App\Http\Controllers\Admin\SupplierController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Member 1: M1 Products
    Route::resource('products', ProductController::class);

    // Member 2: M2 Categories, T2 Order Approvals
    // Member 3: M3 Suppliers, T3 Restocks
    Route::resource('suppliers', SupplierController::class);
    Route::resource('restocks', RestockController::class)->only(['index', 'create', 'store', 'show']);

    // Member 4: T4 Dispatch, T5 Warranty Resolution, Recap Report
});
