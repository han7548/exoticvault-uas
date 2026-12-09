<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model restock: catatan barang masuk dari supplier (T3).
class Restock extends Model
{
    // Kolom yang boleh diisi lewat create() atau update().
    protected $fillable = [
        'supplier_id',
        'product_id',
        'received_by',
        'qty_added',
        'unit_cost',
        'batch_notes',
        'restocked_at',
    ];

    // unit_cost disimpan sebagai decimal 2 angka; restocked_at jadi objek tanggal.
    protected function casts(): array
    {
        return [
            'unit_cost' => 'decimal:2',
            'restocked_at' => 'datetime',
        ];
    }

    // Restock punya satu supplier.
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    // Restock menambah stok satu produk.
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Admin yang menerima barang.
    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
