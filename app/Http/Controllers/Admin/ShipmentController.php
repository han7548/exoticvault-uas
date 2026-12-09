<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with(['courier', 'assigner'])
            ->latest()
            ->paginate(10);

        return view('admin.shipments.index', compact('shipments'));
    }

    public function create()
    {
        $couriers = User::whereHas('role', fn ($q) => $q->where('name', 'courier'))
            ->orderBy('name')
            ->get();

        $approvedOrders = collect();
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'status')) {
            $approvedOrders = DB::table('orders')
                ->where('status', 'approved')
                ->orderByDesc('id')
                ->get();
        }

        return view('admin.shipments.create', compact('couriers', 'approvedOrders'));
    }

    public function store(Request $request)
    {
        $orderRules = ['required', 'integer', 'min:1'];
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'status')) {
            $orderRules[] = 'exists:orders,id';
        }

        $validated = $request->validate([
            'order_id' => $orderRules,
            'courier_id' => ['required', 'integer', 'exists:users,id'],
            'vehicle_type' => ['required', 'string', 'max:100'],
            'handling_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'status')) {
            $order = DB::table('orders')->where('id', $validated['order_id'])->first();
            if ($order && $order->status !== 'approved') {
                return back()
                    ->withInput()
                    ->withErrors(['order_id' => 'Hanya pesanan berstatus approved yang dapat dijadwalkan pengirimannya.']);
            }
        }

        DB::transaction(function () use ($validated) {
            Shipment::create([
                'order_id' => $validated['order_id'],
                'assigned_by' => auth()->id(),
                'courier_id' => $validated['courier_id'],
                'vehicle_type' => $validated['vehicle_type'],
                'handling_notes' => $validated['handling_notes'] ?? null,
                'delivery_status' => 'assigned',
            ]);
        });

        return redirect()
            ->route('admin.shipments.index')
            ->with('success', 'Jadwal pengiriman (assigned) berhasil dibuat.');
    }

    public function edit(Shipment $shipment)
    {
        $couriers = User::whereHas('role', fn ($q) => $q->where('name', 'courier'))
            ->orderBy('name')
            ->get();

        return view('admin.shipments.edit', compact('shipment', 'couriers'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'courier_id' => ['required', 'integer', 'exists:users,id'],
            'vehicle_type' => ['required', 'string', 'max:100'],
            'handling_notes' => ['nullable', 'string', 'max:2000'],
            'delivery_status' => ['required', 'in:assigned,picked_up,in_transit,delivered'],
            'recipient_received_by' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $shipment) {
            $deliveredAt = $validated['delivery_status'] === 'delivered'
                ? ($shipment->delivered_at ?? now())
                : null;

            $shipment->update([
                'courier_id' => $validated['courier_id'],
                'vehicle_type' => $validated['vehicle_type'],
                'handling_notes' => $validated['handling_notes'] ?? null,
                'delivery_status' => $validated['delivery_status'],
                'recipient_received_by' => $validated['recipient_received_by'] ?? $shipment->recipient_received_by,
                'delivered_at' => $deliveredAt,
            ]);

            if ($validated['delivery_status'] === 'delivered'
                && Schema::hasTable('orders')
                && Schema::hasColumn('orders', 'status')) {
                DB::table('orders')
                    ->where('id', $shipment->order_id)
                    ->update(['status' => 'completed']);
            }
        });

        return redirect()
            ->route('admin.shipments.index')
            ->with('success', 'Data pengiriman berhasil diperbarui.');
    }
}