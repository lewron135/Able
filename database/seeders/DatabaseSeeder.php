<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AccommodationSeeder::class,
            CategorySeeder::class,
            // DemoDataSeeder::class, // TODO (Rizki): akun demo, perusahaan, lowongan, lamaran
        ]);
    }
}
