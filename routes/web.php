<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();
    $role = $user?->role?->name;

    if ($role === 'customer') {
        return app(CatalogController::class)->home();
    }

    $stats = [
        'pending_orders'    => 0,
        'ready_products'    => 0,
        'quarantine_stocks' => 0,
        'open_claims'       => 0,
        'active_deliveries' => 0,
    ];

    try {
        if (Schema::hasTable('orders')) {
            $stats['pending_orders'] = DB::table('orders')
                ->whereIn('status', ['pending', 'waiting_verification', 'menunggu_verifikasi'])
                ->count();
        }
        if (Schema::hasTable('products')) {
            $stats['ready_products'] = DB::table('products')->count();
            if (Schema::hasColumn('products', 'status')) {
                $stats['quarantine_stocks'] = DB::table('products')
                    ->where('status', 'quarantine')
                    ->count();
            }
        }
        if ($stats['quarantine_stocks'] === 0 && Schema::hasTable('quarantine_stocks')) {
            $stats['quarantine_stocks'] = DB::table('quarantine_stocks')->count();
        }
        if (Schema::hasTable('warranty_claims')) {
            $stats['open_claims'] = DB::table('warranty_claims')
                ->whereIn('status', ['pending', 'open', 'menunggu'])
                ->count();
        }
        if (Schema::hasTable('shipments')) {
            $stats['active_deliveries'] = DB::table('shipments')
                ->whereIn('status', ['assigned', 'in_transit', 'dikirim', 'proses'])
                ->count();
        }
    } catch (\Throwable $e) {
        // Biarkan angka default 0 jika ada perbedaan nama kolom
    }

    return view('dashboard', compact('stats'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/public.php';
require __DIR__.'/admin.php';
require __DIR__.'/customer.php';
require __DIR__.'/courier.php';
