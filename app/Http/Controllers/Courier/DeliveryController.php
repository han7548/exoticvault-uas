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
        $deliveries = Shipment::with(['assignedBy'])
            ->where('courier_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('courier.deliveries.index', compact('deliveries'));
    }

    public function show(Shipment $shipment)
    {
        abort_if((int) $shipment->courier_id !== (int) auth()->id(), 403, 'Anda tidak berhak mengakses tugas pengiriman kurir lain.');

        return view('courier.deliveries.show', compact('shipment'));
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        abort_if((int) $shipment->courier_id !== (int) auth()->id(), 403, 'Anda tidak berhak memperbarui pengiriman kurir lain.');

        $validated = $request->validate([
            'delivery_status' => ['required', 'in:picked_up,in_transit,delivered,delivery_failed'],
            'recipient_received_by' => ['nullable', 'string', 'max:150'],
            'delivery_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'delivery_status.required' => 'Status pengiriman wajib dipilih.',
            'delivery_status.in' => 'Status pengiriman tidak valid.',
            'delivery_proof.image' => 'Bukti pengiriman harus berupa file gambar.',
            'delivery_proof.max' => 'Ukuran bukti pengiriman maksimal 2 MB.',
        ]);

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
            ->route('courier.deliveries.index')
            ->with('success', 'Status pengiriman berhasil diperbarui.');
    }
}