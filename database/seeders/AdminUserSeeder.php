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
            'email'             => 'admin@halong24h.com',
            'phone'             => '0325992001',
            'password'          => Hash::make('Abcd@1234'),
            'is_admin'          => true,
            'status'            => true,
            'email_verified_at' => now(),
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);
    }
}
