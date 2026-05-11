<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Buku::create([
            'pustakawan_id' => 1,
            'judul' => 'Laravel Dasar',
            'penulis' => 'Andi',
            'stok' => 10,
        ]);
    }
}
