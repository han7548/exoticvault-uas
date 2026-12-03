<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::where('name', 'admin')->first();
        $customer = Role::where('name', 'customer')->first();
        $courier = Role::where('name', 'courier')->first();

        User::create([
            'name' => 'Admin ExoticVault',
            'email' => 'admin@exoticvault.test',
            'password' => bcrypt('password'),
            'role_id' => $admin->id,
        ]);

        User::create([
            'name' => 'Budi Herpeto',
            'email' => 'customer@exoticvault.test',
            'password' => bcrypt('password'),
            'role_id' => $customer->id,
        ]);

        User::create([
            'name' => 'Rizky Kurir',
            'email' => 'kurir@exoticvault.test',
            'password' => bcrypt('password'),
            'role_id' => $courier->id,
        ]);
    }
}
