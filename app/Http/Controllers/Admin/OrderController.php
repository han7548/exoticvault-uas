<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'ilike', "%{$search}%")
                  ->orWhere('recipient_name', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product.category']);

        return view('admin.orders.show', compact('order'));
    }

    public function approve(Order $order)
    {
        $updated = DB::transaction(function () use ($order) {
            $lockedOrder = Order::where('id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== 'pending_verification') {
                return false;
            }

            $lockedOrder->update(['status' => 'approved']);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Pesanan ini tidak dapat disetujui karena statusnya sudah bukan menunggu verifikasi.');
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', "Pesanan {$order->invoice_number} berhasil disetujui dan siap diproses ke pengiriman.");
    }

    public function reject(Order $order)
    {
        $updated = DB::transaction(function () use ($order) {
            $lockedOrder = Order::with('items')
                ->where('id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== 'pending_verification') {
                return false;
            }

            foreach ($lockedOrder->items as $item) {
                $product = Product::where('id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $newStock = $product->stock + $item->qty;
                    $product->update([
                        'stock'  => $newStock,
                        'status' => ($product->status === 'out_of_stock' && $newStock > 0)
                            ? 'available'
                            : $product->status,
                    ]);
                }
            }

            $lockedOrder->update(['status' => 'rejected']);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Pesanan ini tidak dapat ditolak karena statusnya sudah bukan menunggu verifikasi.');
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', "Pesanan {$order->invoice_number} telah ditolak dan stok produk berhasil dikembalikan.");
    }
}
