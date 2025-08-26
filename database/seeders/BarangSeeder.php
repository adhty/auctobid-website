<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Barang::create([
            'nama_barang' => 'Toyota Avanza 2020',
            'deskripsi' => 'Mobil keluarga yang nyaman dan irit bahan bakar',
            'harga_awal' => 150000000,
            'tanggal_daftar' => now(),
            'tanggal_akhir' => now()->addDays(7),
            'foto' => null,
            'status' => 'dibuka',
            'id_user' => 1 // Budi Santoso
        ]);
        
        Barang::create([
            'nama_barang' => 'Rumah 2 Lantai',
            'deskripsi' => 'Rumah strategis di pusat kota dengan 3 kamar tidur',
            'harga_awal' => 500000000,
            'tanggal_daftar' => now(),
            'tanggal_akhir' => now()->addDays(14),
            'foto' => null,
            'status' => 'dibuka',
            'id_user' => 2 // Siti Nurhaliza
        ]);
        
        Barang::create([
            'nama_barang' => 'Tanah 500m2',
            'deskripsi' => 'Tanah kosong di daerah industri',
            'harga_awal' => 250000000,
            'tanggal_daftar' => now(),
            'tanggal_akhir' => now()->addDays(10),
            'foto' => null,
            'status' => 'dibuka',
            'id_user' => 3 // Ahmad Prasetyo
        ]);
    }
}
