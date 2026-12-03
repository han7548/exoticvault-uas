<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:courier'])->prefix('courier')->name('courier.')->group(function () {
    // Member 4: T4 Assigned Deliveries & Status Updates
});
