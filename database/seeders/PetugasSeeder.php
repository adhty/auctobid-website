<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Petugas;
use App\Models\Level;

class PetugasSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil level petugas
        $petugasLevel = Level::where('level', 'petugas')->first();
        
        if ($petugasLevel) {
            Petugas::create([
                'nama_petugas' => 'Petugas Lelang',
                'username' => 'petugas',
                'password' => Hash::make('petugas123'),
                'id_level' => $petugasLevel->id_level
            ]);
        }
    }
}
