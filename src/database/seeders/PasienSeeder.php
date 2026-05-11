<?php

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pasien::create([
            'nama' => 'Budi',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2000-01-01',
            'alamat' => 'Jakarta',
        ]);
    }
}
