<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = !empty($validated['start_date'])
            ? Carbon::parse($validated['start_date'])->startOfDay()
            : null;

        $endDate = !empty($validated['end_date'])
            ? Carbon::parse($validated['end_date'])->endOfDay()
            : null;

        $hasCategories = Schema::hasTable('categories');
        $hasProducts = Schema::hasTable('products');
        $hasOrderItems = Schema::hasTable('order_items');
        $hasOrders = Schema::hasTable('orders');
        $hasSuppliers = Schema::hasTable('suppliers');

        // 1. Rekap pendapatan per kategori (DB::table + join + groupBy + SUM + COUNT)
        $rekapPendapatanKategori = collect();
        if ($hasCategories && $hasProducts) {
            if ($hasOrderItems && $hasOrders) {
                $qtyCol = Schema::hasColumn('order_items', 'quantity')
                    ? 'order_items.quantity'
                    : (Schema::hasColumn('order_items', 'qty') ? 'order_items.qty' : '1');

                $priceCol = Schema::hasColumn('order_items', 'price')
                    ? 'order_items.price'
                    : (Schema::hasColumn('order_items', 'unit_price') ? 'order_items.unit_price' : 'products.price');

                $dateCol = Schema::hasColumn('orders', 'created_at')
                    ? 'orders.created_at'
                    : 'order_items.created_at';

                $query = DB::table('categories')
                    ->leftJoin('products', 'products.category_id', '=', 'categories.id')
                    ->leftJoin('order_items', 'order_items.product_id', '=', 'products.id')
                    ->leftJoin('orders', 'orders.id', '=', 'order_items.order_id')
                    ->select(
                        'categories.id',
                        'categories.name as nama_kategori',
                        DB::raw('COUNT(DISTINCT order_items.id) as jumlah_transaksi'),
                        DB::raw("COALESCE(SUM({$qtyCol} * {$priceCol}), 0) as total_pendapatan")
                    );

                if ($startDate) {
                    $query->where($dateCol, '>=', $startDate);
                }
                if ($endDate) {
                    $query->where($dateCol, '<=', $endDate);
                }

                $rekapPendapatanKategori = $query
                    ->groupBy('categories.id', 'categories.name')
                    ->orderByDesc('total_pendapatan')
                    ->get();
            } else {
                $query = DB::table('categories')
                    ->leftJoin('products', 'products.category_id', '=', 'categories.id')
                    ->select(
                        'categories.id',
                        'categories.name as nama_kategori',
                        DB::raw('COUNT(products.id) as jumlah_transaksi'),
                        DB::raw('COALESCE(SUM(products.price), 0) as total_pendapatan')
                    );

                if ($startDate) {
                    $query->where('products.created_at', '>=', $startDate);
                }
                if ($endDate) {
                    $query->where('products.created_at', '<=', $endDate);
                }

                $rekapPendapatanKategori = $query
                    ->groupBy('categories.id', 'categories.name')
                    ->orderByDesc('total_pendapatan')
                    ->get();
            }
        }

        // 2. Produk / satwa terlaris (DB::table + join + groupBy + SUM + COUNT)
        $produkSatwaTerlaris = collect();
        if ($hasProducts) {
            if ($hasOrderItems) {
                $qtyCol = Schema::hasColumn('order_items', 'quantity')
                    ? 'order_items.quantity'
                    : (Schema::hasColumn('order_items', 'qty') ? 'order_items.qty' : '1');

                $priceCol = Schema::hasColumn('order_items', 'price')
                    ? 'order_items.price'
                    : (Schema::hasColumn('order_items', 'unit_price') ? 'order_items.unit_price' : 'products.price');

                $query = DB::table('products')
                    ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
                    ->leftJoin('order_items', 'order_items.product_id', '=', 'products.id');

                if ($hasOrders) {
                    $query->leftJoin('orders', 'orders.id', '=', 'order_items.order_id');
                    $dateCol = Schema::hasColumn('orders', 'created_at')
                        ? 'orders.created_at'
                        : 'order_items.created_at';
                } else {
                    $dateCol = 'order_items.created_at';
                }

                $query->select(
                    'products.id',
                    'products.name as nama_produk_satwa',
                    'categories.name as nama_kategori',
                    DB::raw('COUNT(order_items.id) as jumlah_order'),
                    DB::raw("COALESCE(SUM({$qtyCol}), 0) as total_terjual"),
                    DB::raw("COALESCE(SUM({$qtyCol} * {$priceCol}), 0) as total_nilai")
                );

                if ($startDate) {
                    $query->where($dateCol, '>=', $startDate);
                }
                if ($endDate) {
                    $query->where($dateCol, '<=', $endDate);
                }

                $produkSatwaTerlaris = $query
                    ->groupBy('products.id', 'products.name', 'categories.name')
                    ->orderByDesc('total_terjual')
                    ->limit(10)
                    ->get();
            } else {
                $query = DB::table('products')
                    ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
                    ->select(
                        'products.id',
                        'products.name as nama_produk_satwa',
                        'categories.name as nama_kategori',
                        DB::raw('0 as jumlah_order'),
                        DB::raw('0 as total_terjual'),
                        DB::raw('0 as total_nilai')
                    );

                if ($startDate) {
                    $query->where('products.created_at', '>=', $startDate);
                }
                if ($endDate) {
                    $query->where('products.created_at', '<=', $endDate);
                }

                $produkSatwaTerlaris = $query
                    ->groupBy('products.id', 'products.name', 'categories.name')
                    ->orderBy('products.name')
                    ->limit(10)
                    ->get();
            }
        }

        // 3. Total belanja restock per supplier (DB::table + join + groupBy + SUM + COUNT)
        $belanjaRestockSupplier = collect();
        $restockTable = Schema::hasTable('restocks')
            ? 'restocks'
            : (Schema::hasTable('stock_restocks') ? 'stock_restocks' : null);

        if ($hasSuppliers) {
            if ($restockTable) {
                $costCol = Schema::hasColumn($restockTable, 'total_cost')
                    ? "{$restockTable}.total_cost"
                    : (Schema::hasColumn($restockTable, 'subtotal')
                        ? "{$restockTable}.subtotal"
                        : '0');

                $dateCol = "{$restockTable}.created_at";

                $query = DB::table('suppliers')
                    ->leftJoin($restockTable, "{$restockTable}.supplier_id", '=', 'suppliers.id')
                    ->select(
                        'suppliers.id',
                        'suppliers.name as nama_supplier',
                        DB::raw("COUNT({$restockTable}.id) as jumlah_restock"),
                        DB::raw("COALESCE(SUM({$costCol}), 0) as total_belanja")
                    );

                if ($startDate) {
                    $query->where($dateCol, '>=', $startDate);
                }
                if ($endDate) {
                    $query->where($dateCol, '<=', $endDate);
                }

                $belanjaRestockSupplier = $query
                    ->groupBy('suppliers.id', 'suppliers.name')
                    ->orderByDesc('total_belanja')
                    ->get();
            } else {
                $query = DB::table('suppliers')
                    ->select(
                        'suppliers.id',
                        'suppliers.name as nama_supplier',
                        DB::raw('0 as jumlah_restock'),
                        DB::raw('0 as total_belanja')
                    );

                if ($startDate) {
                    $query->where('suppliers.created_at', '>=', $startDate);
                }
                if ($endDate) {
                    $query->where('suppliers.created_at', '<=', $endDate);
                }

                $belanjaRestockSupplier = $query
                    ->groupBy('suppliers.id', 'suppliers.name')
                    ->orderBy('suppliers.name')
                    ->get();
            }
        }

        return view('admin.reports.index', compact(
            'rekapPendapatanKategori',
            'produkSatwaTerlaris',
            'belanjaRestockSupplier'
        ));
    }
}