<?php

namespace App\Http\Controllers\Courier;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DeliveryController extends Controller
{
    public function index()
    {
    $deliveries = Shipment::where('courier_id', auth()->id())
        ->latest()
        ->paginate(10);

    return view('courier.deliveries.index', compact('deliveries'));
}

    public function show(Shipment $shipment)
    {
        abort_if(
            (int) $shipment->courier_id !== (int) auth()->id(),
            403,
            'Anda tidak berhak mengakses tugas pengiriman milik kurir lain.'
        );

        return view('courier.deliveries.show', compact('shipment'));
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        abort_if(
            (int) $shipment->courier_id !== (int) auth()->id(),
            403,
            'Anda tidak berhak mengubah status pengiriman milik kurir lain.'
        );

        $validated = $request->validate([
            'delivery_status' => ['required', 'in:picked_up,in_transit,delivered'],
            'recipient_received_by' => ['nullable', 'string', 'max:255'],
            'delivery_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $allowedNext = [
            'assigned' => ['picked_up'],
            'picked_up' => ['in_transit'],
            'in_transit' => ['delivered'],
            'delivered' => [],
        ];

        $nextStatuses = $allowedNext[$shipment->delivery_status] ?? [];
        if (!in_array($validated['delivery_status'], $nextStatuses, true)) {
            return back()->withErrors([
                'delivery_status' => "Perubahan status dari {$shipment->delivery_status} ke {$validated['delivery_status']} tidak valid.",
            ]);
        }

        if ($validated['delivery_status'] === 'delivered' && empty($validated['recipient_received_by'])) {
            return back()
                ->withInput()
                ->withErrors(['recipient_received_by' => 'Nama penerima wajib diisi saat status delivered.']);
        }

        $proofPath = $shipment->delivery_proof_path;
        if ($request->hasFile('delivery_proof')) {
            $proofPath = $request->file('delivery_proof')->store('delivery-proofs', 'public');
        }

        DB::transaction(function () use ($validated, $shipment, $proofPath) {
            $isDelivered = $validated['delivery_status'] === 'delivered';

            $shipment->update([
                'delivery_status' => $validated['delivery_status'],
                'recipient_received_by' => $validated['recipient_received_by'] ?? $shipment->recipient_received_by,
                'delivery_proof_path' => $proofPath,
                'delivered_at' => $isDelivered ? now() : $shipment->delivered_at,
            ]);

            if ($isDelivered
                && Schema::hasTable('orders')
                && Schema::hasColumn('orders', 'status')) {
                DB::table('orders')
                    ->where('id', $shipment->order_id)
                    ->update(['status' => 'completed']);
            }
        });

        return redirect()
            ->route('courier.deliveries.show', $shipment)
            ->with('success', "Status pengiriman berhasil diubah menjadi {$validated['delivery_status']}.");
    }
}