<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Masyarakat;

class MasyarakatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Masyarakat::create([
            'nama_lengkap' => 'Budi Santoso',
            'username' => 'budi',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'telp' => '081234567890'
        ]);
        
        Masyarakat::create([
            'nama_lengkap' => 'Siti Nurhaliza',
            'username' => 'siti',
            'email' => 'siti@example.com',
            'password' => Hash::make('password123'),
            'telp' => '081234567891'
        ]);
        
        Masyarakat::create([
            'nama_lengkap' => 'Ahmad Prasetyo',
            'username' => 'ahmad',
            'email' => 'ahmad@example.com',
            'password' => Hash::make('password123'),
            'telp' => '081234567892'
        ]);
    }
}
