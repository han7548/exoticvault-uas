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
        $claims = WarrantyClaim::with(['user', 'reviewer'])
            ->latest()
            ->paginate(10);

        return view('admin.warranty-claims.index', compact('claims'));
    }

    public function show(WarrantyClaim $warrantyClaim)
    {
        $warrantyClaim->load(['user', 'reviewer']);

        return view('admin.warranty-claims.show', compact('warrantyClaim'));
    }

    public function resolve(Request $request, WarrantyClaim $warrantyClaim)
    {
        $validated = $request->validate([
            'claim_status' => ['required', 'in:approved_refund,replacement_sent,rejected'],
            'admin_response' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $warrantyClaim) {
            $warrantyClaim->update([
                'claim_status' => $validated['claim_status'],
                'admin_response' => $validated['admin_response'],
                'reviewed_by' => auth()->id(),
                'resolved_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.warranty-claims.index')
            ->with('success', "Klaim garansi #{$warrantyClaim->id} diperbarui menjadi {$validated['claim_status']}.");
    }
}