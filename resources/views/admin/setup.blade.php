@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#1a237e]">Setup & Seeder Information</h1>
        <a href="{{ route('admin.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            ← Kembali ke Admin Panel
        </a>
    </div>
    
    <!-- Database Seeder Info -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">📊 Database Seeder</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-3">Seeder yang Tersedia:</h3>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center">
                        <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                        <strong>LevelSeeder:</strong> Data level (administrator, petugas)
                    </li>
                    <li class="flex items-center">
                        <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                        <strong>AdminSeeder:</strong> Data admin default
                    </li>
                    <li class="flex items-center">
                        <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                        <strong>PetugasSeeder:</strong> Data petugas
                    </li>
                    <li class="flex items-center">
                        <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                        <strong>MasyarakatSeeder:</strong> Data masyarakat
                    </li>
                    <li class="flex items-center">
                        <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                        <strong>BarangSeeder:</strong> Data barang lelang
                    </li>
                    <li class="flex items-center">
                        <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                        <strong>BidSeeder:</strong> Data penawaran
                    </li>
                </ul>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-3">Command untuk Menjalankan:</h3>
                <div class="bg-gray-100 p-3 rounded font-mono text-sm">
                    <p class="mb-2"># Jalankan semua seeder</p>
                    <p class="text-blue-600">php artisan db:seed</p>
                </div>
                <div class="bg-gray-100 p-3 rounded font-mono text-sm mt-3">
                    <p class="mb-2"># Jalankan seeder tertentu</p>
                    <p class="text-blue-600">php artisan db:seed --class=AdminSeeder</p>
                </div>
                <div class="bg-gray-100 p-3 rounded font-mono text-sm mt-3">
                    <p class="mb-2"># Reset dan seed ulang</p>
                    <p class="text-blue-600">php artisan migrate:fresh --seed</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Login Info -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">🔐 Informasi Login Admin</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border rounded p-4 bg-blue-50">
                <h3 class="font-semibold text-lg mb-3 text-blue-800">Admin Default (dari Seeder):</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="font-medium">Nama:</span>
                        <span>Super Admin</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium">Username:</span>
                        <span class="font-mono bg-white px-2 py-1 rounded">admin</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium">Email:</span>
                        <span class="font-mono bg-white px-2 py-1 rounded">admin@auctobid.com</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium">Password:</span>
                        <span class="font-mono bg-white px-2 py-1 rounded">admin123</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium">Level:</span>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">administrator</span>
                    </div>
                </div>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-3">URL Login:</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Admin Login:</p>
                        <a href="{{ route('admin.login') }}" class="text-blue-600 hover:underline font-mono">
                            {{ url('/admin/login') }}
                        </a>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">User Login:</p>
                        <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-mono">
                            {{ url('/login') }}
                        </a>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Admin Panel:</p>
                        <a href="{{ route('admin.index') }}" class="text-blue-600 hover:underline font-mono">
                            {{ url('/admin') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- API Endpoints -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">🔗 API Endpoints untuk Admin</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-3">Authentication:</h3>
                <div class="space-y-2 text-sm font-mono">
                    <div class="bg-green-100 p-2 rounded">
                        <span class="text-green-800 font-bold">POST</span> /api/admin/login
                    </div>
                    <div class="bg-blue-100 p-2 rounded">
                        <span class="text-blue-800 font-bold">POST</span> /api/admin/register
                    </div>
                    <div class="bg-red-100 p-2 rounded">
                        <span class="text-red-800 font-bold">POST</span> /api/logout
                    </div>
                </div>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-3">Admin Functions:</h3>
                <div class="space-y-2 text-sm font-mono">
                    <div class="bg-purple-100 p-2 rounded">
                        <span class="text-purple-800 font-bold">GET</span> /api/laporan/lelang
                    </div>
                    <div class="bg-purple-100 p-2 rounded">
                        <span class="text-purple-800 font-bold">GET</span> /api/laporan/penawaran
                    </div>
                    <div class="bg-purple-100 p-2 rounded">
                        <span class="text-purple-800 font-bold">GET</span> /api/laporan/user
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">⚡ Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.login') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <svg class="w-6 h-6 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                <span class="font-medium text-gray-700">Login sebagai Admin</span>
            </a>
            
            <a href="{{ route('admin.privilege') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                <span class="font-medium text-gray-700">Lihat Privilege</span>
            </a>
            
            <a href="{{ route('admin.features') }}" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                <svg class="w-6 h-6 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                <span class="font-medium text-gray-700">Lihat Fitur Website</span>
            </a>
        </div>
    </div>
</div>
@endsection
