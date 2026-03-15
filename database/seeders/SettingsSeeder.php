<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('settings')->insert([
            ['key' => 'site_title',    'value' => 'HaLong24h',                                                           'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_about_vi', 'value' => 'Dat phong villa, homestay cao cap va du thuyen Ha Long',               'created_at' => now(), 'updated_at' => now()],
            ['key' => 'site_about_en', 'value' => 'Book premium villas, homestays and Ha Long Bay cruises',               'created_at' => now(), 'updated_at' => now()],
            ['key' => 'shutdown',      'value' => '0',                                                                     'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
