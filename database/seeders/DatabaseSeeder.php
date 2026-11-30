<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Weather;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Dummy user untuk halaman profil
        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi.santoso@example.com',
            'phone'    => '081234567890',
            'location' => 'Tegal, Jawa Tengah',
            'bio'      => 'Admin sistem monitoring cuaca. Bertugas memantau kondisi cuaca harian di beberapa wilayah.',
            'password' => bcrypt('password'),
        ]);

        // 20 data dummy cuaca
        $locations = ['Tegal', 'Semarang', 'Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Malang', 'Solo'];
        $conditions = Weather::conditions();

        for ($i = 0; $i < 20; $i++) {
            Weather::create([
                'location'    => $locations[array_rand($locations)],
                'temperature' => rand(180, 340) / 10,   // 18.0 - 34.0 C
                'humidity'    => rand(40, 95),
                'wind_speed'  => rand(2, 40),
                'condition'   => $conditions[array_rand($conditions)],
                'recorded_at' => now()->subHours($i * 3),
            ]);
        }
    }
}
