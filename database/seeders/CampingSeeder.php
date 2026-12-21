<?php

namespace Database\Seeders;

use App\Models\Camping;
use Illuminate\Database\Seeder;

class CampingSeeder extends Seeder
{
    public function run(): void
    {
        Camping::query()->firstOrCreate(
            ['nama_paket' => 'Lahangan Sweet'],
            [
                'deskripsi' => 'Paket camping Lahangan Sweet.',
                'tarif' => 65000,
                'tarif_sewa_tenda' => 300000,
                'kapasitas_tenda' => 20,
                'status' => 'Aktif',
            ]
        );
    }
}
