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
        $shipments = Shipment::with(['courier', 'assignedBy'])
            ->latest()
            ->paginate(10);

        return view('admin.shipments.index', compact('shipments'));
    }

    public function create()
    {
        $couriers = User::whereHas('role', function ($query) {
            $query->where('name', 'courier');
        })->orderBy('name')->get();

        // Fallback jika relasi role pada User bernama roles (many-to-many) atau berbeda
        if ($couriers->isEmpty()) {
            $couriers = User::orderBy('name')->get();
        }

        $approvedOrders = collect();
        if (Schema::hasTable('orders')) {
            $approvedOrders = DB::table('orders')
                ->where('status', 'approved')
                ->orderByDesc('id')
                ->get();
        }

        return view('admin.shipments.create', compact('couriers', 'approvedOrders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer', 'min:1'],
            'courier_id' => ['required', 'integer', 'exists:users,id'],
            'vehicle_type' => ['required', 'in:motor_box,mobil_ac'],
            'handling_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'order_id.required' => 'ID pesanan wajib diisi.',
            'courier_id.required' => 'Kurir wajib dipilih.',
            'courier_id.exists' => 'Akun kurir tidak ditemukan.',
            'vehicle_type.required' => 'Jenis kendaraan/penanganan wajib dipilih.',
            'vehicle_type.in' => 'Jenis kendaraan harus berupa motor_box atau mobil_ac.',
        ]);

        DB::transaction(function () use ($validated) {
            Shipment::create([
                'order_id' => $validated['order_id'],
                'assigned_by' => auth()->id(),
                'courier_id' => $validated['courier_id'],
                'vehicle_type' => $validated['vehicle_type'],
                'handling_notes' => $validated['handling_notes'] ?? null,
                'delivery_status' => 'assigned',
            ]);

            if (Schema::hasTable('orders')) {
                DB::table('orders')
                    ->where('id', $validated['order_id'])
                    ->update([
                        'status' => 'shipped',
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('admin.shipments.index')
            ->with('success', 'Pengiriman berhasil dijadwalkan dan ditugaskan ke kurir.');
    }

    public function edit(Shipment $shipment)
    {
        $couriers = User::orderBy('name')->get();

        return view('admin.shipments.edit', compact('shipment', 'couriers'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'courier_id' => ['required', 'integer', 'exists:users,id'],
            'vehicle_type' => ['required', 'in:motor_box,mobil_ac'],
            'handling_notes' => ['nullable', 'string', 'max:1000'],
            'delivery_status' => ['required', 'in:assigned,picked_up,in_transit,delivered,delivery_failed'],
        ]);

        DB::transaction(function () use ($validated, $shipment) {
            $isDelivered = $validated['delivery_status'] === 'delivered';

            $shipment->update([
                'courier_id' => $validated['courier_id'],
                'vehicle_type' => $validated['vehicle_type'],
                'handling_notes' => $validated['handling_notes'] ?? null,
                'delivery_status' => $validated['delivery_status'],
                'delivered_at' => $isDelivered ? ($shipment->delivered_at ?? now()) : $shipment->delivered_at,
            ]);

            if ($isDelivered && Schema::hasTable('orders')) {
                DB::table('orders')
                    ->where('id', $shipment->order_id)
                    ->update([
                        'status' => 'completed',
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('admin.shipments.index')
            ->with('success', 'Data pengiriman berhasil diperbarui.');
    }
}