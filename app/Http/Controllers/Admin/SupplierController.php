<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

// Controller data master supplier / breeder (M3).
class SupplierController extends Controller
{
    public function index(Request $request)
    {
        // Daftar supplier: hitung jumlah produk & restock biar nggak query di dalam loop.
        $query = Supplier::withCount(['products', 'restocks']);

        if ($request->filled('search')) {
            // Cari di nama, kontak, kota, dan spesialisasi; dibandingin lowercase biar fleksibel.
            $term = '%'.mb_strtolower(trim((string) $request->input('search'))).'%';

            $query->where(function ($query) use ($term) {
                $query->whereRaw('LOWER(name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(contact_person) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(city) LIKE ?', [$term])
                    ->orWhereRaw("LOWER(COALESCE(specialty, '')) LIKE ?", [$term]);
            });
        }

        // Urut nama, 10 per halaman, dan kata kunci tetap kebawa saat pindah halaman.
        $suppliers = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.suppliers.index', compact('suppliers'));
    }

    // Form tambah supplier.
    public function create()
    {
        return view('admin.suppliers.create');
    }

    // Simpan supplier baru; validasi input ditangani SupplierRequest.
    public function store(SupplierRequest $request)
    {
        Supplier::create($request->validated());

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Data breeder / supplier berhasil ditambahkan.');
    }

    // Detail supplier: produk yang dipasok + 20 restock terakhir.
    public function show(Supplier $supplier)
    {
        $supplier->loadCount(['products', 'restocks']);

        $products = $supplier->products()
            ->with('category')
            ->orderBy('name')
            ->get();

        $restocks = $supplier->restocks()
            ->with('product')
            ->latest('restocked_at')
            ->limit(20)
            ->get();

        return view('admin.suppliers.show', compact('supplier', 'products', 'restocks'));
    }

    // Form edit supplier.
    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    // Simpan perubahan data supplier.
    public function update(SupplierRequest $request, Supplier $supplier)
    {
        $supplier->update($request->validated());

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Data breeder / supplier berhasil diperbarui.');
    }

    // Hapus supplier; kalau masih dipakai produk/restock, database bakal menolak.
    public function destroy(Supplier $supplier)
    {
        try {
            $supplier->delete();

            return redirect()
                ->route('admin.suppliers.index')
                ->with('success', 'Data breeder / supplier berhasil dihapus.');
        } catch (QueryException $exception) {
            if ($this->isForeignKeyViolation($exception)) {
                // Ubah error foreign key jadi flash message yang ramah, bukan halaman 500.
                return redirect()
                    ->route('admin.suppliers.index')
                    ->with('error', 'Supplier tidak dapat dihapus karena masih terhubung dengan produk atau riwayat restock.');
            }

            throw $exception;
        }
    }

    private function isForeignKeyViolation(QueryException $exception): bool
    {
        // Kode 23503 = foreign key violation di PostgreSQL.
        // SQLite melaporkan error yang sama sebagai 23000.
        return $exception->getCode() === '23503'
            || str_contains(strtolower($exception->getMessage()), 'foreign key constraint');
    }
}
