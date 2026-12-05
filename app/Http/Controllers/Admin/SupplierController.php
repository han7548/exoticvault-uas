<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount(['products', 'restocks']);

        if ($request->filled('search')) {
            $term = '%'.mb_strtolower(trim((string) $request->input('search'))).'%';

            $query->where(function ($query) use ($term) {
                $query->whereRaw('LOWER(name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(contact_person) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(city) LIKE ?', [$term])
                    ->orWhereRaw("LOWER(COALESCE(specialty, '')) LIKE ?", [$term]);
            });
        }

        $suppliers = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.create');
    }

    public function store(SupplierRequest $request)
    {
        Supplier::create($request->validated());

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Data breeder / supplier berhasil ditambahkan.');
    }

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

    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update(SupplierRequest $request, Supplier $supplier)
    {
        $supplier->update($request->validated());

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Data breeder / supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        try {
            $supplier->delete();

            return redirect()
                ->route('admin.suppliers.index')
                ->with('success', 'Data breeder / supplier berhasil dihapus.');
        } catch (QueryException $exception) {
            if ($this->isForeignKeyViolation($exception)) {
                return redirect()
                    ->route('admin.suppliers.index')
                    ->with('error', 'Supplier tidak dapat dihapus karena masih terhubung dengan produk atau riwayat restock.');
            }

            throw $exception;
        }
    }

    private function isForeignKeyViolation(QueryException $exception): bool
    {
        // SQLSTATE 23503 = PostgreSQL foreign_key_violation.
        // SQLite reports foreign key failures as SQLSTATE 23000.
        return $exception->getCode() === '23503'
            || str_contains(strtolower($exception->getMessage()), 'foreign key constraint');
    }
}
