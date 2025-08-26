@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#1a237e]">Fitur Minimal dan Pembagian Privilege dalam Administrator</h1>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse border border-black">
                    <thead>
                        <tr class="bg-gray-800 text-white">
                            <th class="border border-black px-6 py-3 text-left font-bold text-lg">Fitur</th>
                            <th class="border border-black px-6 py-3 text-center font-bold text-lg">Administrator</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-gray-100">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Login</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-200">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Logout</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Registrasi</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-200">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Pendataan Barang</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Penawaran</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-gray-400 font-bold text-xl">-</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-200">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Membuka dan Menutup Lelang</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-gray-400 font-bold text-xl">-</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Generate Laporan</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Penjelasan Fitur Website -->
            <div class="mt-8">
                <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">Fitur-Fitur Website AUCTOBID</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Authentication Features -->
                    <div class="bg-blue-50 p-4 rounded-lg border">
                        <h3 class="font-semibold text-blue-800 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            Authentication
                        </h3>
                        <ul class="text-sm text-blue-700 space-y-2">
                            <li>• <strong>Login:</strong> Multi-role (Admin, Petugas, Masyarakat)</li>
                            <li>• <strong>Logout:</strong> Semua role dapat logout</li>
                            <li>• <strong>Register:</strong> Pendaftaran akun masyarakat</li>
                        </ul>
                    </div>

                    <!-- Auction Management -->
                    <div class="bg-green-50 p-4 rounded-lg border">
                        <h3 class="font-semibold text-green-800 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            Manajemen Lelang
                        </h3>
                        <ul class="text-sm text-green-700 space-y-2">
                            <li>• <strong>Pendataan Barang:</strong> Input barang untuk dilelang</li>
                            <li>• <strong>Buka/Tutup Lelang:</strong> Kontrol status lelang</li>
                            <li>• <strong>Kategori:</strong> Tanah, Rumah, Mobil, Motor, Ruko</li>
                        </ul>
                    </div>

                    <!-- Bidding System -->
                    <div class="bg-purple-50 p-4 rounded-lg border">
                        <h3 class="font-semibold text-purple-800 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                            Sistem Penawaran
                        </h3>
                        <ul class="text-sm text-purple-700 space-y-2">
                            <li>• <strong>Penawaran:</strong> Masyarakat dapat melakukan bid</li>
                            <li>• <strong>Riwayat Bid:</strong> Tracking semua penawaran</li>
                            <li>• <strong>Real-time:</strong> Update penawaran langsung</li>
                        </ul>
                    </div>

                    <!-- Reporting System -->
                    <div class="bg-orange-50 p-4 rounded-lg border">
                        <h3 class="font-semibold text-orange-800 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Generate Laporan
                        </h3>
                        <ul class="text-sm text-orange-700 space-y-2">
                            <li>• <strong>Laporan Lelang:</strong> Data semua lelang</li>
                            <li>• <strong>Laporan Penawaran:</strong> Data semua bid</li>
                            <li>• <strong>Laporan User:</strong> Data pengguna sistem</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
