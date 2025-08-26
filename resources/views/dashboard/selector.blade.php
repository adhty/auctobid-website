@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-12">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Pilih Dashboard Anda</h1>
            <p class="text-gray-600 text-lg">Silakan pilih dashboard sesuai dengan role Anda di sistem AUCTOBID</p>
        </div>

        <!-- Dashboard Options -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Admin Dashboard -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                <div class="bg-gradient-to-r from-red-500 to-red-600 p-6 text-white">
                    <div class="text-center">
                        <div class="text-4xl mb-3">👑</div>
                        <h3 class="text-xl font-bold">Administrator</h3>
                        <p class="text-red-100 text-sm">Full system control</p>
                    </div>
                </div>
                <div class="p-6">
                    <ul class="space-y-3 text-sm text-gray-600 mb-6">
                        <li class="flex items-center">
                            <span class="text-green-500 mr-2">✓</span>
                            Kelola semua data sistem
                        </li>
                        <li class="flex items-center">
                            <span class="text-green-500 mr-2">✓</span>
                            Manage user & petugas
                        </li>
                        <li class="flex items-center">
                            <span class="text-green-500 mr-2">✓</span>
                            Generate laporan lengkap
                        </li>
                        <li class="flex items-center">
                            <span class="text-green-500 mr-2">✓</span>
                            Pendataan barang lelang
                        </li>
                    </ul>
                    <a href="{{ route('admin.dashboard') }}" 
                       class="block w-full text-center bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 transition-colors font-semibold">
                        Masuk Dashboard Admin
                    </a>
                </div>
            </div>

            <!-- Petugas Dashboard -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 text-white">
                    <div class="text-center">
                        <div class="text-4xl mb-3">👨‍💼</div>
                        <h3 class="text-xl font-bold">Petugas</h3>
                        <p class="text-blue-100 text-sm">Auction management</p>
                    </div>
                </div>
                <div class="p-6">
                    <ul class="space-y-3 text-sm text-gray-600 mb-6">
                        <li class="flex items-center">
                            <span class="text-green-500 mr-2">✓</span>
                            Pendataan barang lelang
                        </li>
                        <li class="flex items-center">
                            <span class="text-green-500 mr-2">✓</span>
                            Buka & tutup lelang
                        </li>
                        <li class="flex items-center">
                            <span class="text-green-500 mr-2">✓</span>
                            Generate laporan
                        </li>
                        <li class="flex items-center">
                            <span class="text-red-500 mr-2">✗</span>
                            Kelola user sistem
                        </li>
                    </ul>
                    <a href="{{ route('petugas.dashboard') }}" 
                       class="block w-full text-center bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                        Masuk Dashboard Petugas
                    </a>
                </div>
            </div>

            <!-- User/Masyarakat Dashboard -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 text-white">
                    <div class="text-center">
                        <div class="text-4xl mb-3">👥</div>
                        <h3 class="text-xl font-bold">Masyarakat</h3>
                        <p class="text-green-100 text-sm">Bidding & participation</p>
                    </div>
                </div>
                <div class="p-6">
                    <ul class="space-y-3 text-sm text-gray-600 mb-6">
                        <li class="flex items-center">
                            <span class="text-green-500 mr-2">✓</span>
                            Lihat semua lelang
                        </li>
                        <li class="flex items-center">
                            <span class="text-green-500 mr-2">✓</span>
                            Ajukan penawaran
                        </li>
                        <li class="flex items-center">
                            <span class="text-green-500 mr-2">✓</span>
                            Registrasi user baru
                        </li>
                        <li class="flex items-center">
                            <span class="text-red-500 mr-2">✗</span>
                            Input barang lelang
                        </li>
                    </ul>
                    <a href="{{ route('user.dashboard') }}" 
                       class="block w-full text-center bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition-colors font-semibold">
                        Masuk Dashboard Masyarakat
                    </a>
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="mt-12 bg-white rounded-xl shadow-lg p-8">
            <div class="text-center">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Belum Punya Akun?</h2>
                <p class="text-gray-600 mb-6">Daftar sekarang untuk mulai berpartisipasi dalam lelang online</p>
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('register') }}" 
                       class="bg-[#1a237e] text-white px-6 py-3 rounded-lg hover:bg-[#0a136e] transition-colors font-semibold">
                        Daftar Sebagai Masyarakat
                    </a>
                    <a href="{{ route('landing') }}" 
                       class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition-colors font-semibold">
                        Kembali ke Home
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Access -->
        <div class="mt-8 text-center">
            <p class="text-gray-500 text-sm mb-4">Akses Cepat:</p>
            <div class="flex justify-center space-x-6">
                <a href="{{ route('lelang.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    🏛️ Lihat Semua Lelang
                </a>
                <a href="{{ route('privilege.comparison') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    📊 Perbandingan Privilege
                </a>
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    🔐 Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
