<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name'              => 'Admin',
            'email'             => env('ADMIN_EMAIL', 'admin@halong24h.com'),
            'phone'             => env('ADMIN_PHONE', '0000000000'),
            'password'          => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe!@#2026')),
            'is_admin'          => true,
            'status'            => true,
            'email_verified_at' => now(),
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);
    }
}
