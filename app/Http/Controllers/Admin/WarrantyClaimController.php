<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WarrantyClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarrantyClaimController extends Controller
{
    public function index()
    {
        $claims = WarrantyClaim::with(['customer', 'resolver'])
            ->latest()
            ->paginate(10);

        return view('admin.warranty-claims.index', compact('claims'));
    }

    public function show(WarrantyClaim $warrantyClaim)
    {
        $warrantyClaim->load(['customer', 'resolver']);

        return view('admin.warranty-claims.show', compact('warrantyClaim'));
    }

    public function resolve(Request $request, WarrantyClaim $warrantyClaim)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'resolution_notes' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'status.required' => 'Keputusan klaim wajib dipilih.',
            'status.in' => 'Keputusan klaim harus approved atau rejected.',
            'resolution_notes.required' => 'Catatan resolusi wajib diisi.',
            'resolution_notes.min' => 'Catatan resolusi minimal 5 karakter.',
        ]);

        DB::transaction(function () use ($validated, $warrantyClaim) {
            $warrantyClaim->update([
                'status' => $validated['status'],
                'resolution_notes' => $validated['resolution_notes'],
                'resolved_by' => auth()->id(),
                'resolved_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.warranty-claims.index')
            ->with('success', "Klaim garansi #{$warrantyClaim->id} berhasil diperbarui menjadi {$validated['status']}.");
    }
}