<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\WarrantyClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WarrantyClaimController extends Controller
{
    public function index()
    {
        $claims = WarrantyClaim::with(['reviewer'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.warranty-claims.index', compact('claims'));
    }

    public function create()
    {
        $completedOrderItems = collect();

        if (Schema::hasTable('order_items') && Schema::hasTable('orders')) {
            $query = DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.user_id', auth()->id());

            if (Schema::hasColumn('orders', 'status')) {
                $query->where('orders.status', 'completed');
            }

            if (Schema::hasTable('products')) {
                $query->leftJoin('products', 'products.id', '=', 'order_items.product_id')
                    ->select(
                        'order_items.id',
                        'order_items.order_id',
                        'products.name as product_name'
                    );
            } else {
                $query->select('order_items.id', 'order_items.order_id');
            }

            $completedOrderItems = $query->orderByDesc('order_items.id')->get();
        }

        return view('customer.warranty-claims.create', compact('completedOrderItems'));
    }

    public function store(Request $request)
    {
        $itemRules = ['required', 'integer', 'min:1'];
        if (Schema::hasTable('order_items')) {
            $itemRules[] = 'exists:order_items,id';
        }

        $validated = $request->validate([
            'order_item_id' => $itemRules,
            'issue_type' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,mp4,mov', 'max:10240'],
        ]);

        if (Schema::hasTable('order_items') && Schema::hasTable('orders')) {
            $query = DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('order_items.id', $validated['order_item_id'])
                ->where('orders.user_id', auth()->id());

            if (Schema::hasColumn('orders', 'status')) {
                $query->where('orders.status', 'completed');
            }

            if (!$query->exists()) {
                return back()
                    ->withInput()
                    ->withErrors(['order_item_id' => 'Klaim hanya dapat diajukan untuk item pesanan milik sendiri yang sudah berstatus completed.']);
            }
        }

        $proofPath = $request->file('proof')->store('warranty-evidences', 'public');

        DB::transaction(function () use ($validated, $proofPath) {
            WarrantyClaim::create([
                'order_item_id' => $validated['order_item_id'],
                'user_id' => auth()->id(),
                'issue_type' => $validated['issue_type'],
                'proof_path' => $proofPath,
                'description' => $validated['description'],
                'claim_status' => 'pending',
            ]);
        });

        return redirect()
            ->route('customer.warranty-claims.index')
            ->with('success', 'Pengajuan klaim garansi DOA berhasil dikirim.');
    }

    public function show(WarrantyClaim $warrantyClaim)
    {
        abort_if(
            (int) $warrantyClaim->user_id !== (int) auth()->id(),
            403,
            'Anda tidak berhak melihat klaim garansi milik pengguna lain.'
        );

        return view('customer.warranty-claims.show', compact('warrantyClaim'));
    }
}