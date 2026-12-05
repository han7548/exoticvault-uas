<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role?->name === 'admin';
    }

    public function rules(): array
    {
        $supplierId = $this->route('supplier')?->id;

        return [
            'name' => ['required', 'string', 'max:150', Rule::unique('suppliers', 'name')->ignore($supplierId)],
            'contact_person' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'specialty' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama breeder / supplier wajib diisi.',
            'name.unique' => 'Nama breeder / supplier sudah terdaftar.',
            'contact_person.required' => 'Nama kontak person wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'city.required' => 'Kota wajib diisi.',
            'specialty.max' => 'Spesialisasi maksimal 150 karakter.',
        ];
    }
}
