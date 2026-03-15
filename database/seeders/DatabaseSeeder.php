<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LookupDataSeeder::class,
            BuildingSeeder::class,
            AdminUserSeeder::class,
            CruiseAndTourSeeder::class,
            SettingsSeeder::class,
            SampleRoomSeeder::class,
        ]);
    }
}
