<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supir;


class SupirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Supir::create([
            'nama' => 'Andi',
            'no_hp' => '081234567890',
            'status' => 'aktif',
        ]);

        Supir::create([
            'nama' => 'Budi',
            'no_hp' => '089876543210',
            'status' => 'aktif',
        ]);
    }
}
