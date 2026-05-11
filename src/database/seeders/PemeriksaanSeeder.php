<?php

namespace Database\Seeders;

use App\Models\Pemeriksaan;
use Illuminate\Database\Seeder;

class PemeriksaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pemeriksaan::create([
            'pasien_id' => 1,
            'dokter_id' => 1,
            'tanggal_periksa' => now(),
            'keluhan' => 'Demam',
        ]);
    }
}
