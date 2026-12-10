<?php

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\Admin\WarrantyClaimController as AdminWarrantyClaimController;
use App\Http\Controllers\Admin\RestockController;
use App\Http\Controllers\Admin\SupplierController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\CategoryController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Member 1: M1 Products + Read-only Orders view for T1
    Route::resource('products', ProductController::class);
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');

    // Member 2: M2 Categories, T2 Order Approvals
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::patch('orders/{order}/approve', [AdminOrderController::class, 'approve'])->name('orders.approve');
    Route::patch('orders/{order}/reject', [AdminOrderController::class, 'reject'])->name('orders.reject');
    // Member 3: M3 Suppliers, T3 Restocks
    Route::resource('suppliers', SupplierController::class);
    Route::resource('restocks', RestockController::class)->only(['index', 'create', 'store', 'show']);

    // Member 4: T4 Dispatch, T5 Warranty Resolution, Recap Report
    Route::resource('shipments', ShipmentController::class)->only(['index', 'create', 'store', 'edit', 'update']);

    Route::get('/warranty-claims', [AdminWarrantyClaimController::class, 'index'])->name('warranty-claims.index');
    Route::get('/warranty-claims/{warrantyClaim}', [AdminWarrantyClaimController::class, 'show'])->name('warranty-claims.show');
    Route::patch('/warranty-claims/{warrantyClaim}/resolve', [AdminWarrantyClaimController::class, 'resolve'])->name('warranty-claims.resolve');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
