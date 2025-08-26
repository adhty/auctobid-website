@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#1a237e]">Fitur Minimal dan Pembagian Privilege dalam Aplikasi</h1>
    </div>
    
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse border border-black">
                    <thead>
                        <tr class="bg-gray-800 text-white">
                            <th class="border border-black px-6 py-3 text-left font-bold text-lg">Fitur</th>
                            <th class="border border-black px-6 py-3 text-center font-bold text-lg">Administrator</th>
                            <th class="border border-black px-6 py-3 text-center font-bold text-lg">Petugas</th>
                            <th class="border border-black px-6 py-3 text-center font-bold text-lg">Masyarakat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-gray-100">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Login</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center bg-green-100">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-200">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Logout</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center bg-green-100">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Registrasi</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-gray-400 font-bold text-xl">-</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center bg-green-100">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-200">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Pendataan Barang</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center bg-red-100">
                                <span class="text-gray-400 font-bold text-xl">-</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Penawaran</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-gray-400 font-bold text-xl">-</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-gray-400 font-bold text-xl">-</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center bg-green-100">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-200">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Membuka dan Menutup Lelang</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-gray-400 font-bold text-xl">-</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center bg-red-100">
                                <span class="text-gray-400 font-bold text-xl">-</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Generate Laporan</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-black font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center bg-red-100">
                                <span class="text-gray-400 font-bold text-xl">-</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Penjelasan Privilege Masyarakat -->
            <div class="mt-8">
                <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">Privilege Masyarakat dalam Sistem AUCTOBID</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Fitur yang Dapat Diakses -->
                    <div class="bg-green-50 p-4 rounded-lg border">
                        <h3 class="font-semibold text-green-800 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Fitur yang Dapat Diakses Masyarakat
                        </h3>
                        <ul class="text-sm text-green-700 space-y-2">
                            <li>• <strong>Login:</strong> Akses masuk ke sistem</li>
                            <li>• <strong>Logout:</strong> Keluar dari sistem</li>
                            <li>• <strong>Registrasi:</strong> Mendaftarkan akun masyarakat baru</li>
                            <li>• <strong>Penawaran:</strong> Melakukan bid pada lelang yang tersedia</li>
                        </ul>
                    </div>

                    <!-- Fitur yang Tidak Dapat Diakses -->
                    <div class="bg-red-50 p-4 rounded-lg border">
                        <h3 class="font-semibold text-red-800 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Fitur yang Tidak Dapat Diakses
                        </h3>
                        <ul class="text-sm text-red-700 space-y-2">
                            <li>• <strong>Pendataan Barang:</strong> Tidak dapat input barang untuk lelang</li>
                            <li>• <strong>Membuka/Menutup Lelang:</strong> Tidak dapat mengontrol status lelang</li>
                            <li>• <strong>Generate Laporan:</strong> Tidak dapat membuat laporan sistem</li>
                        </ul>
                    </div>

                    <!-- Fokus Utama Masyarakat -->
                    <div class="bg-blue-50 p-4 rounded-lg border">
                        <h3 class="font-semibold text-blue-800 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                            Fokus Utama Masyarakat
                        </h3>
                        <ul class="text-sm text-blue-700 space-y-2">
                            <li>• Berpartisipasi dalam lelang sebagai penawar</li>
                            <li>• Mendaftarkan akun masyarakat baru</li>
                            <li>• Melihat dan mengikuti lelang yang tersedia</li>
                            <li>• Melakukan penawaran kompetitif</li>
                        </ul>
                    </div>

                    <!-- API Endpoints untuk Masyarakat -->
                    <div class="bg-purple-50 p-4 rounded-lg border">
                        <h3 class="font-semibold text-purple-800 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                            API Endpoints Masyarakat
                        </h3>
                        <ul class="text-sm text-purple-700 space-y-1 font-mono">
                            <li>• POST /api/login (unified)</li>
                            <li>• POST /api/masyarakat/register</li>
                            <li>• POST /api/bid</li>
                            <li>• GET /api/my-bids</li>
                            <li>• GET /api/barang/{id}/bids</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
