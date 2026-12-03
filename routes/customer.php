<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    // Member 1: T1 Checkout & Orders
    // Member 4: T5 DOA Warranty Claims
});
