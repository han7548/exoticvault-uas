<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role->name === 'admin';
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'category_id'    => ['required', 'exists:categories,id'],
            'supplier_id'    => ['required', 'exists:suppliers,id'],
            'sku'            => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($productId)],
            'name'           => ['required', 'string', 'max:150'],
            'species_morph'  => ['nullable', 'string', 'max:150'],
            'price'          => ['required', 'numeric', 'min:0'],
            'stock'          => ['required', 'integer', 'min:0'],
            'is_live_animal' => ['required', 'boolean'],
            'status'         => ['required', Rule::in(['available', 'quarantine', 'out_of_stock'])],
            'image'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description'    => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'supplier_id.required' => 'Breeder / pemasok wajib dipilih.',
            'sku.required'         => 'Kode SKU wajib diisi.',
            'sku.unique'           => 'Kode SKU sudah terdaftar pada produk lain.',
            'name.required'        => 'Nama satwa atau produk wajib diisi.',
            'price.min'            => 'Harga tidak boleh kurang dari 0.',
            'stock.min'            => 'Stok tidak boleh bernilai negatif.',
            'image.max'            => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
