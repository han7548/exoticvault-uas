<?php

use App\Http\Controllers\Courier\DeliveryController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:courier'])->prefix('courier')->name('courier.')->group(function () {
    Route::get('/deliveries', [DeliveryController::class, 'index'])->name('deliveries.index');
    Route::get('/deliveries/{shipment}', [DeliveryController::class, 'show'])->name('deliveries.show');
    Route::patch('/deliveries/{shipment}/status', [DeliveryController::class, 'updateStatus'])->name('deliveries.update-status');
});