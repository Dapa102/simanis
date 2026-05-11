<?php

namespace Database\Seeders;

use App\Models\Transaksi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Transaksi::create([
            'pelanggan_id' => 1,
            'produk_id' => 1,
            'jumlah' => 2,
            'total_harga' => 10000000,
        ]);
    }
}
