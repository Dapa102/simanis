<?php

namespace Database\Seeders;

use App\Models\Pustakawan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PustakawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pustakawan::create([
            'nama' => 'Siti',
            'shift' => 'Pagi',
        ]);
    }
}
