<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model supplier / breeder. Nyambung ke produk dan restock.
class Supplier extends Model
{
    // Kolom yang boleh diisi lewat create() atau update().
    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'city',
        'specialty',
    ];

    // Satu supplier bisa memasok banyak produk.
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // Satu supplier bisa punya banyak catatan restock.
    public function restocks(): HasMany
    {
        return $this->hasMany(Restock::class);
    }
}
