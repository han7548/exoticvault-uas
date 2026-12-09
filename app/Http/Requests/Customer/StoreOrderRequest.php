<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role->name === 'customer';
    }

    public function rules(): array
    {
        return [
            'recipient_name'     => ['required', 'string', 'max:150'],
            'recipient_phone'    => ['required', 'string', 'max:30'],
            'delivery_address'   => ['required', 'string', 'max:500'],
            'city_area'          => ['required', 'string', 'max:100'],
            'shipping_method'    => ['required', Rule::in(['instant_courier', 'overnight_ons', 'store_pickup'])],
            'payment_proof'      => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'customer_notes'     => ['nullable', 'string', 'max:500'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'distinct', 'exists:products,id'],
            'items.*.qty'        => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'recipient_name.required'      => 'Nama penerima wajib diisi.',
            'recipient_phone.required'     => 'Nomor WhatsApp / HP penerima wajib diisi.',
            'delivery_address.required'    => 'Alamat lengkap pengiriman wajib diisi.',
            'city_area.required'           => 'Kota / area pengiriman wajib diisi.',
            'shipping_method.required'     => 'Metode pengiriman wajib dipilih.',
            'payment_proof.required'       => 'Bukti transfer pembayaran wajib diunggah.',
            'payment_proof.image'          => 'Bukti transfer harus berupa file gambar (JPG/PNG/WEBP).',
            'payment_proof.max'            => 'Ukuran bukti transfer maksimal 2 MB.',
            'items.required'               => 'Minimal pilih 1 satwa atau produk untuk dipesan.',
            'items.*.product_id.required'  => 'Pilih satwa atau produk pada setiap baris item.',
            'items.*.product_id.distinct'  => 'Produk yang sama tidak boleh dipilih dua kali; gabungkan jumlahnya dalam satu baris.',
            'items.*.qty.min'              => 'Jumlah pembelian minimal 1 unit.',
        ];
    }
}
