<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RestockRequest;
use App\Models\Product;
use App\Models\Restock;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RestockController extends Controller
{
    public function index(Request $request)
    {
        $query = Restock::with(['supplier', 'product', 'receivedBy']);

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->input('supplier_id'));
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->input('product_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('restocked_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('restocked_at', '<=', $request->input('date_to'));
        }

        $restocks = $query->latest('restocked_at')->paginate(10)->withQueryString();
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('admin.restocks.index', compact('restocks', 'suppliers', 'products'));
    }

    public function create()
    {
        $suppliers = Supplier::with(['products' => fn ($query) => $query->orderBy('name')])
            ->orderBy('name')
            ->get();

        $products = Product::with('supplier')->orderBy('name')->get();

        return view('admin.restocks.create', compact('suppliers', 'products'));
    }

    public function store(RestockRequest $request)
    {
        $data = $request->validated();
        $data['received_by'] = auth()->id();
        $data['restocked_at'] = $data['restocked_at'] ?? now();

        $restock = DB::transaction(function () use ($data) {
            $restock = Restock::create($data);

            $product = Product::whereKey($data['product_id'])->lockForUpdate()->firstOrFail();
            $product->stock += $data['qty_added'];

            if ($product->status === 'out_of_stock' && $product->stock > 0) {
                $product->status = 'available';
            }

            $product->save();

            return $restock;
        });

        return redirect()
            ->route('admin.restocks.show', $restock)
            ->with('success', 'Barang masuk berhasil dicatat dan stok produk telah diperbarui.');
    }

    public function show(Restock $restock)
    {
        $restock->load(['supplier', 'product.category', 'receivedBy']);

        return view('admin.restocks.show', compact('restock'));
    }
}
