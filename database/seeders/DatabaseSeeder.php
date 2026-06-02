<?php

namespace Database\Seeders;

use App\Models\Saldo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'owner',
            'name' => 'Owner Toko',
            'password' => Hash::make('owner2025'),
            'role' => 'Manager',
        ]);

        User::create([
            'username' => 'admin',
            'name' => 'Admin Toko',
            'password' => Hash::make('admin2025'),
            'role' => 'Admin',
        ]);

        User::create([
            'username' => 'kasir',
            'name' => 'Kasir Toko',
            'password' => Hash::make('kasir2025'),
            'role' => 'CS',
        ]);

        Saldo::create(['saldo_awal' => 0]);
    }
}
