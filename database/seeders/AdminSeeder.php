<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Level;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil level administrator
        $adminLevel = Level::where('level', 'administrator')->first();
        
        if ($adminLevel) {
            Admin::create([
                'nama_admin' => 'Super Admin',
                'username' => 'admin',
                'email' => 'admin@auctobid.com',
                'password' => Hash::make('admin123'),
                'id_level' => $adminLevel->id_level
            ]);
        }
    }
}
