<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreOrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::with('category')
            ->where('status', 'available')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('customer.orders.create', compact('products'));
    }

    public function store(StoreOrderRequest $request)
    {
        $validated = $request->validated();
        $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

        try {
            $order = DB::transaction(function () use ($validated, $proofPath) {
                $totalAmount = 0;
                $preparedItems = [];

                foreach ($validated['items'] as $index => $itemInput) {
                    // Lock row to prevent race-condition overselling
                    $product = Product::where('id', $itemInput['product_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($product->status !== 'available') {
                        throw ValidationException::withMessages([
                            "items.{$index}.product_id" => "Produk {$product->name} sedang tidak tersedia (status: {$product->status}).",
                        ]);
                    }

                    if ($product->stock < $itemInput['qty']) {
                        throw ValidationException::withMessages([
                            "items.{$index}.qty" => "Stok {$product->name} tidak mencukupi (tersisa {$product->stock} unit).",
                        ]);
                    }

                    $subtotal = $product->price * $itemInput['qty'];
                    $totalAmount += $subtotal;

                    $preparedItems[] = [
                        'product'    => $product,
                        'qty'        => $itemInput['qty'],
                        'unit_price' => $product->price,
                        'subtotal'   => $subtotal,
                    ];
                }

                $order = Order::create([
                    'invoice_number'     => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                    'user_id'            => auth()->id(),
                    'recipient_name'     => $validated['recipient_name'],
                    'recipient_phone'    => $validated['recipient_phone'],
                    'delivery_address'   => $validated['delivery_address'],
                    'city_area'          => $validated['city_area'],
                    'shipping_method'    => $validated['shipping_method'],
                    'total_amount'       => $totalAmount,
                    'payment_proof_path' => $proofPath,
                    'customer_notes'     => $validated['customer_notes'] ?? null,
                    'status'             => 'pending_verification',
                ]);

                foreach ($preparedItems as $line) {
                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $line['product']->id,
                        'qty'        => $line['qty'],
                        'unit_price' => $line['unit_price'],
                        'subtotal'   => $line['subtotal'],
                    ]);

                    // Deduct stock and update status if depleted
                    $newStock = $line['product']->stock - $line['qty'];
                    $line['product']->update([
                        'stock'  => $newStock,
                        'status' => $newStock === 0 ? 'out_of_stock' : $line['product']->status,
                    ]);
                }

                return $order;
            });

            return redirect()
                ->route('customer.orders.show', $order)
                ->with('success', "Pesanan {$order->invoice_number} berhasil dibuat! Stok telah diamankan sambil menunggu verifikasi Admin.");
        } catch (\Throwable $e) {
            // Delete uploaded payment proof if transaction rolled back
            Storage::disk('public')->delete($proofPath);
            throw $e;
        }
    }

    public function show(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403, 'Anda tidak berhak melihat pesanan milik pengguna lain.');

        $order->load(['items.product.category', 'user']);

        return view('customer.orders.show', compact('order'));
    }
}
