<?php

namespace Database\Seeders;

use App\Models\Pembaca;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PembacaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Pembaca::create([
            'nama' => 'Rizky',
            'email' => 'rizky@mail.com',
            'telepon' => '08123456789',
        ]);

        Pembaca::create([
            'nama' => 'Andi',
            'email' => 'andi@mail.com',
            'telepon' => '082345678901',
        ]);
    }
}
