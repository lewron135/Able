<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Teknologi Informasi',
            'Desain & Kreatif',
            'Layanan Pelanggan',
            'Administrasi',
            'Keuangan & Akuntansi',
            'Pemasaran & Penjualan',
        ];

        foreach ($names as $name) {
            Category::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }
    }
}
