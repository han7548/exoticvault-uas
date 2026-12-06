<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\WarrantyClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarrantyClaimController extends Controller
{
    public function index()
    {
        $claims = WarrantyClaim::with(['resolver'])
            ->where('customer_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.warranty-claims.index', compact('claims'));
    }

    public function create()
    {
        return view('customer.warranty-claims.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'min:10', 'max:2000'],
            'evidence' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,mp4,mov', 'max:10240'],
        ], [
            'order_id.required' => 'ID pesanan wajib diisi.',
            'reason.required' => 'Alasan / kronologi klaim DOA wajib diisi.',
            'reason.min' => 'Alasan klaim minimal 10 karakter.',
            'evidence.required' => 'Bukti foto atau video wajib diunggah.',
            'evidence.mimes' => 'Format bukti harus JPG, JPEG, PNG, WEBP, MP4, atau MOV.',
            'evidence.max' => 'Ukuran file bukti maksimal 10 MB.',
        ]);

        $evidencePath = $request->file('evidence')->store('warranty-evidences', 'public');

        DB::transaction(function () use ($validated, $evidencePath) {
            WarrantyClaim::create([
                'order_id' => $validated['order_id'],
                'customer_id' => auth()->id(),
                'reason' => $validated['reason'],
                'evidence_path' => $evidencePath,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('customer.warranty-claims.index')
            ->with('success', 'Pengajuan klaim garansi DOA berhasil dikirim dan menunggu tinjauan admin.');
    }

    public function show(WarrantyClaim $warrantyClaim)
    {
        abort_if((int) $warrantyClaim->customer_id !== (int) auth()->id(), 403, 'Anda tidak berhak melihat klaim garansi milik pengguna lain.');

        return view('customer.warranty-claims.show', compact('warrantyClaim'));
    }
}