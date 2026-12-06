<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'assigned_by',
        'courier_id',
        'vehicle_type',
        'handling_notes',
        'delivery_status',
        'recipient_received_by',
        'delivery_proof_path',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'delivered_at' => 'datetime',
        ];
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    // Aktifkan / sesuaikan jika model Order sudah tersedia di proyek
    // public function order(): BelongsTo
    // {
    //     return $this->belongsTo(Order::class, 'order_id');
    // }
}