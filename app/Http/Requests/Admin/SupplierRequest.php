<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Validasi form supplier, dipakai untuk tambah dan edit.
class SupplierRequest extends FormRequest
{
    // Cuma admin yang boleh lewat.
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role?->name === 'admin';
    }

    public function rules(): array
    {
        // Ambil id supplier dari route; null kalau sedang tambah data baru.
        $supplierId = $this->route('supplier')?->id;

        return [
            // Nama wajib dan unik, tapi saat edit namanya sendiri tetap boleh.
            'name' => ['required', 'string', 'max:150', Rule::unique('suppliers', 'name')->ignore($supplierId)],
            'contact_person' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['required', 'string', 'max:100'],
            'specialty' => ['nullable', 'string', 'max:150'],
        ];
    }

    // Pesan error bahasa Indonesia biar enak dibaca.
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
