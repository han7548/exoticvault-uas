<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::insert([
            ['name' => 'admin', 'label' => 'Store Keeper / Admin', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'customer', 'label' => 'Customer / Pembeli', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'courier', 'label' => 'Kurir Pengiriman', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
