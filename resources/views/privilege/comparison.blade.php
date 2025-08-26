@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#1a237e]">Perbandingan Privilege Administrator vs Petugas</h1>
        <div class="space-x-2">
            <a href="{{ route('admin.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Admin Panel</a>
            <a href="{{ route('petugas.index') }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Petugas Panel</a>
        </div>
    </div>
    
    <!-- Tabel Perbandingan Privilege -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="p-6">
            <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">Tabel Privilege Lengkap</h2>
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
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-200">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Logout</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Registrasi</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-red-600 font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-200">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Pendataan Barang</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-red-600 font-bold text-xl">✗</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Penawaran</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-red-600 font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-red-600 font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-200">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Membuka dan Menutup Lelang</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-red-600 font-bold text-xl">✗</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-red-600 font-bold text-xl">✗</span>
                            </td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td class="border border-black px-6 py-3 font-medium text-lg">Generate Laporan</td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-green-600 font-bold text-xl">✓</span>
                            </td>
                            <td class="border border-black px-6 py-3 text-center">
                                <span class="text-red-600 font-bold text-xl">✗</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Analisis Privilege -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Administrator -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center mb-4">
                <div class="bg-blue-100 p-3 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-blue-800 ml-3">Administrator</h3>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>Total Fitur:</span>
                    <span class="font-bold">7</span>
                </div>
                <div class="flex justify-between">
                    <span>Dapat Akses:</span>
                    <span class="font-bold text-green-600">5</span>
                </div>
                <div class="flex justify-between">
                    <span>Tidak Dapat:</span>
                    <span class="font-bold text-red-600">2</span>
                </div>
                <div class="flex justify-between">
                    <span>Persentase:</span>
                    <span class="font-bold text-blue-600">71%</span>
                </div>
            </div>
            <div class="mt-4">
                <h4 class="font-semibold mb-2">Fokus Utama:</h4>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• Manajemen user & registrasi</li>
                    <li>• Pendataan barang</li>
                    <li>• Generate laporan</li>
                    <li>• Supervisi sistem</li>
                </ul>
            </div>
        </div>

        <!-- Petugas -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center mb-4">
                <div class="bg-yellow-100 p-3 rounded-full">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-yellow-800 ml-3">Petugas</h3>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>Total Fitur:</span>
                    <span class="font-bold">7</span>
                </div>
                <div class="flex justify-between">
                    <span>Dapat Akses:</span>
                    <span class="font-bold text-green-600">5</span>
                </div>
                <div class="flex justify-between">
                    <span>Tidak Dapat:</span>
                    <span class="font-bold text-red-600">2</span>
                </div>
                <div class="flex justify-between">
                    <span>Persentase:</span>
                    <span class="font-bold text-yellow-600">71%</span>
                </div>
            </div>
            <div class="mt-4">
                <h4 class="font-semibold mb-2">Fokus Utama:</h4>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• Operasional lelang</li>
                    <li>• Buka/tutup lelang</li>
                    <li>• Pendataan barang</li>
                    <li>• Generate laporan</li>
                </ul>
            </div>
        </div>

        <!-- Masyarakat -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center mb-4">
                <div class="bg-green-100 p-3 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-green-800 ml-3">Masyarakat</h3>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>Total Fitur:</span>
                    <span class="font-bold">7</span>
                </div>
                <div class="flex justify-between">
                    <span>Dapat Akses:</span>
                    <span class="font-bold text-green-600">4</span>
                </div>
                <div class="flex justify-between">
                    <span>Tidak Dapat:</span>
                    <span class="font-bold text-red-600">3</span>
                </div>
                <div class="flex justify-between">
                    <span>Persentase:</span>
                    <span class="font-bold text-green-600">57%</span>
                </div>
            </div>
            <div class="mt-4">
                <h4 class="font-semibold mb-2">Fokus Utama:</h4>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• Registrasi akun</li>
                    <li>• Melakukan penawaran</li>
                    <li>• Melihat lelang</li>
                    <li>• Partisipasi lelang</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Quick Access -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold mb-4">Quick Access</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.privilege') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <span class="font-medium text-blue-700">Privilege Admin</span>
            </a>
            <a href="{{ route('petugas.privilege') }}" class="flex items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                <span class="font-medium text-yellow-700">Privilege Petugas</span>
            </a>
            <a href="{{ route('admin.login') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                <span class="font-medium text-green-700">Login Admin</span>
            </a>
            <a href="{{ route('petugas.login') }}" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                <span class="font-medium text-purple-700">Login Petugas</span>
            </a>
        </div>
    </div>
</div>
@endsection
