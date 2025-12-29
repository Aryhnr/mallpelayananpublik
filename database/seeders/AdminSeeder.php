<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'username' => 'superadmin',
            'email' => 'superadmin@mpp.com',
            'password' => Hash::make('superadmin123'),
            'role' => 'super_admin'
        ]);
    }
}
