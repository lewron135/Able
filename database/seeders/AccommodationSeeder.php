<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AccommodationSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Ramp kursi roda', 'Akses masuk dan antarlantai bisa dilalui kursi roda.'],
            ['Toilet disabilitas', 'Toilet dengan pegangan, ruang putar, dan pintu lebar.'],
            ['Juru bahasa isyarat (JBI)', 'Tersedia JBI untuk wawancara, rapat, dan pelatihan.'],
            ['Ramah pembaca layar', 'Perangkat dan aplikasi kerja kompatibel dengan NVDA/VoiceOver.'],
            ['Kerja remote', 'Pekerjaan bisa dilakukan sepenuhnya dari rumah.'],
            ['Jam kerja fleksibel', 'Jam mulai dan selesai kerja bisa disesuaikan.'],
            ['Caption saat rapat', 'Rapat daring dan luring disertai teks/caption langsung.'],
            ['Meja yang bisa diatur', 'Tinggi meja dan kursi kerja bisa disesuaikan.'],
        ];

        foreach ($items as [$name, $description]) {
            Accommodation::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description],
            );
        }
    }
}
