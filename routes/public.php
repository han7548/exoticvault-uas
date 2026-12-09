<?php

use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

// Member 2 owns Guest storefront routes here
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{product}', [CatalogController::class, 'show'])->name('catalog.show');
