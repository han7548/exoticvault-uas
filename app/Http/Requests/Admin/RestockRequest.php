<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

// Validasi form restock / barang masuk.
class RestockRequest extends FormRequest
{
    // Cuma admin yang boleh lewat.
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role?->name === 'admin';
    }

    public function rules(): array
    {
        // Aturan dasar: supplier & produk harus ada, qty minimal 1, biaya minimal 0.
        return [
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'product_id' => ['required', 'exists:products,id'],
            'qty_added' => ['required', 'integer', 'min:1'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'batch_notes' => ['nullable', 'string', 'max:1000'],
            'restocked_at' => ['nullable', 'date'],
        ];
    }

    // Pesan error bahasa Indonesia biar gampang dipahami admin.
    public function messages(): array
    {
        return [
            'supplier_id.required' => 'Breeder / supplier wajib dipilih.',
            'supplier_id.exists' => 'Breeder / supplier yang dipilih tidak ditemukan.',
            'product_id.required' => 'Produk yang di-restock wajib dipilih.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'qty_added.required' => 'Jumlah barang masuk wajib diisi.',
            'qty_added.min' => 'Jumlah barang masuk minimal 1 unit.',
            'unit_cost.required' => 'Harga satuan dari supplier wajib diisi.',
            'unit_cost.min' => 'Harga satuan tidak boleh kurang dari 0.',
            'restocked_at.date' => 'Tanggal barang masuk tidak valid.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        // Pengecekan tambahan: produk harus berasal dari supplier yang dipilih.
        $validator->after(function (Validator $validator) {
            $product = Product::find($this->input('product_id'));

            if ($product && (int) $product->supplier_id !== (int) $this->input('supplier_id')) {
                $validator->errors()->add(
                    'product_id',
                    'Produk yang dipilih bukan berasal dari supplier yang dipilih.'
                );
            }
        });
    }
}
