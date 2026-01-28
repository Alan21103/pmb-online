<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'nama' => 'Administrator Utama',
            'email'      => 'admin@pmb.com',
            'password'   => Hash::make('password123'), // Password untuk login
        ]);
    }
}