<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Bid;

class BidSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Bid::create([
            'id_barang' => 1, // Toyota Avanza
            'id_user' => 2, // Siti Nurhaliza
            'penawaran_harga' => 155000000
        ]);
        
        Bid::create([
            'id_barang' => 1, // Toyota Avanza
            'id_user' => 3, // Ahmad Prasetyo
            'penawaran_harga' => 160000000
        ]);
        
        Bid::create([
            'id_barang' => 2, // Rumah 2 Lantai
            'id_user' => 1, // Budi Santoso
            'penawaran_harga' => 520000000
        ]);
        
        Bid::create([
            'id_barang' => 3, // Tanah 500m2
            'id_user' => 1, // Budi Santoso
            'penawaran_harga' => 260000000
        ]);
        
        Bid::create([
            'id_barang' => 3, // Tanah 500m2
            'id_user' => 2, // Siti Nurhaliza
            'penawaran_harga' => 270000000
        ]);
    }
}
