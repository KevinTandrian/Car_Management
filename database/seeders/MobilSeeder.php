<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mobil;

class MobilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mobil::create([
            'nomor_plat' => 'DD 1234 AB',
            'merk' => 'Toyota',
            'tipe' => 'Avanza',
            'tahun' => '2020',
            'status' => 'tersedia',
        ]);

        Mobil::create([
            'nomor_plat' => 'DD 5678 CD',
            'merk' => 'Mitsubishi',
            'tipe' => 'Xpander',
            'tahun' => '2021',
            'status' => 'tersedia',
        ]);
    }
}
