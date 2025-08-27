@extends('layouts.app')

@section('title', 'Hak Akses Sistem - AuctoBid')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">Hak Akses Sistem</h1>
                    <p class="text-gray-600 text-lg">Pembagian privilege dan fitur dalam aplikasi AuctoBid</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('user.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Privilege Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Tabel Hak Akses</h2>
                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                        <i class="fas fa-info-circle"></i>
                        <span>✓ = Dapat Akses | - = Tidak Dapat Akses</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                            <tr>
                                <th class="px-6 py-4 text-left font-bold text-lg">Fitur</th>
                                <th class="px-6 py-4 text-center font-bold text-lg">Administrator</th>
                                <th class="px-6 py-4 text-center font-bold text-lg">Petugas</th>
                                <th class="px-6 py-4 text-center font-bold text-lg">Masyarakat</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-sign-in-alt mr-3 text-blue-600"></i>
                                        Login
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded-full font-bold text-xl">✓</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded-full font-bold text-xl">✓</span>
                                </td>
                                <td class="px-6 py-4 text-center bg-green-50">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-500 text-white rounded-full font-bold text-xl">✓</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-sign-out-alt mr-3 text-red-600"></i>
                                        Logout
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded-full font-bold text-xl">✓</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded-full font-bold text-xl">✓</span>
                                </td>
                                <td class="px-6 py-4 text-center bg-green-50">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-500 text-white rounded-full font-bold text-xl">✓</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-user-plus mr-3 text-purple-600"></i>
                                        Registrasi
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded-full font-bold text-xl">✓</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-100 text-gray-400 rounded-full font-bold text-xl">-</span>
                                </td>
                                <td class="px-6 py-4 text-center bg-green-50">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-500 text-white rounded-full font-bold text-xl">✓</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-box mr-3 text-indigo-600"></i>
                                        Pendataan Barang
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded-full font-bold text-xl">✓</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded-full font-bold text-xl">✓</span>
                                </td>
                                <td class="px-6 py-4 text-center bg-red-50">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-red-100 text-red-500 rounded-full font-bold text-xl">-</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-hand-holding-usd mr-3 text-yellow-600"></i>
                                        Penawaran
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-100 text-gray-400 rounded-full font-bold text-xl">-</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-100 text-gray-400 rounded-full font-bold text-xl">-</span>
                                </td>
                                <td class="px-6 py-4 text-center bg-green-50">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-500 text-white rounded-full font-bold text-xl">✓</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-gavel mr-3 text-orange-600"></i>
                                        Membuka dan Menutup Lelang
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-100 text-gray-400 rounded-full font-bold text-xl">-</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded-full font-bold text-xl">✓</span>
                                </td>
                                <td class="px-6 py-4 text-center bg-red-50">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-red-100 text-red-500 rounded-full font-bold text-xl">-</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-chart-bar mr-3 text-teal-600"></i>
                                        Generate Laporan
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded-full font-bold text-xl">✓</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded-full font-bold text-xl">✓</span>
                                </td>
                                <td class="px-6 py-4 text-center bg-red-50">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-red-100 text-red-500 rounded-full font-bold text-xl">-</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Detailed Privilege Information -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Privilege Masyarakat -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center mb-6">
                    <div class="bg-green-100 p-3 rounded-full mr-4">
                        <i class="fas fa-users text-green-600 text-2xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">Privilege Masyarakat</h2>
                </div>

                <div class="space-y-6">
                    <!-- Fitur yang Dapat Diakses -->
                    <div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-xl border border-green-200">
                        <h3 class="font-bold text-green-800 mb-4 flex items-center text-lg">
                            <i class="fas fa-check-circle mr-3"></i>
                            Fitur yang Dapat Diakses
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-start">
                                <i class="fas fa-sign-in-alt text-green-600 mr-3 mt-1"></i>
                                <div>
                                    <strong class="text-green-800">Login & Logout:</strong>
                                    <p class="text-sm text-green-700">Akses masuk dan keluar dari sistem dengan aman</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-user-plus text-green-600 mr-3 mt-1"></i>
                                <div>
                                    <strong class="text-green-800">Registrasi:</strong>
                                    <p class="text-sm text-green-700">Mendaftarkan akun masyarakat baru ke dalam sistem</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-hand-holding-usd text-green-600 mr-3 mt-1"></i>
                                <div>
                                    <strong class="text-green-800">Penawaran:</strong>
                                    <p class="text-sm text-green-700">Melakukan bid pada lelang yang tersedia dan aktif</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-eye text-green-600 mr-3 mt-1"></i>
                                <div>
                                    <strong class="text-green-800">Melihat Lelang:</strong>
                                    <p class="text-sm text-green-700">Mengakses dan melihat semua lelang yang tersedia</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fitur yang Tidak Dapat Diakses -->
                    <div class="bg-gradient-to-r from-red-50 to-red-100 p-6 rounded-xl border border-red-200">
                        <h3 class="font-bold text-red-800 mb-4 flex items-center text-lg">
                            <i class="fas fa-times-circle mr-3"></i>
                            Fitur yang Tidak Dapat Diakses
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-start">
                                <i class="fas fa-box text-red-600 mr-3 mt-1"></i>
                                <div>
                                    <strong class="text-red-800">Pendataan Barang:</strong>
                                    <p class="text-sm text-red-700">Tidak dapat menambah atau mengelola barang lelang</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-gavel text-red-600 mr-3 mt-1"></i>
                                <div>
                                    <strong class="text-red-800">Kontrol Lelang:</strong>
                                    <p class="text-sm text-red-700">Tidak dapat membuka atau menutup lelang</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-chart-bar text-red-600 mr-3 mt-1"></i>
                                <div>
                                    <strong class="text-red-800">Generate Laporan:</strong>
                                    <p class="text-sm text-red-700">Tidak dapat membuat laporan sistem</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role Comparison & API Info -->
            <div class="space-y-8">

                <!-- Fokus Utama -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-6">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <i class="fas fa-target text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Fokus Utama Masyarakat</h3>
                    </div>

                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-xl border border-blue-200">
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <i class="fas fa-bullseye text-blue-600 mr-3"></i>
                                <span class="text-blue-800 font-medium">Berpartisipasi dalam lelang sebagai penawar</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-user-friends text-blue-600 mr-3"></i>
                                <span class="text-blue-800 font-medium">Mendaftarkan akun masyarakat baru</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-search text-blue-600 mr-3"></i>
                                <span class="text-blue-800 font-medium">Melihat dan mengikuti lelang yang tersedia</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-trophy text-blue-600 mr-3"></i>
                                <span class="text-blue-800 font-medium">Melakukan penawaran kompetitif</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- API Endpoints -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-6">
                        <div class="bg-purple-100 p-3 rounded-full mr-4">
                            <i class="fas fa-code text-purple-600 text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">API Endpoints</h3>
                    </div>

                    <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-6 rounded-xl border border-purple-200">
                        <h4 class="font-bold text-purple-800 mb-4">Endpoints untuk Masyarakat:</h4>
                        <div class="space-y-2 font-mono text-sm">
                            <div class="flex items-center bg-white bg-opacity-70 p-2 rounded">
                                <span class="bg-green-500 text-white px-2 py-1 rounded text-xs mr-2">POST</span>
                                <span class="text-purple-700">/api/login</span>
                            </div>
                            <div class="flex items-center bg-white bg-opacity-70 p-2 rounded">
                                <span class="bg-green-500 text-white px-2 py-1 rounded text-xs mr-2">POST</span>
                                <span class="text-purple-700">/api/masyarakat/register</span>
                            </div>
                            <div class="flex items-center bg-white bg-opacity-70 p-2 rounded">
                                <span class="bg-green-500 text-white px-2 py-1 rounded text-xs mr-2">POST</span>
                                <span class="text-purple-700">/api/bid</span>
                            </div>
                            <div class="flex items-center bg-white bg-opacity-70 p-2 rounded">
                                <span class="bg-blue-500 text-white px-2 py-1 rounded text-xs mr-2">GET</span>
                                <span class="text-purple-700">/api/my-bids</span>
                            </div>
                            <div class="flex items-center bg-white bg-opacity-70 p-2 rounded">
                                <span class="bg-blue-500 text-white px-2 py-1 rounded text-xs mr-2">GET</span>
                                <span class="text-purple-700">/api/barang/{id}/bids</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('lelang.index') }}" class="block bg-white bg-opacity-20 hover:bg-opacity-30 p-3 rounded-lg transition-all duration-200">
                            <div class="flex items-center">
                                <i class="fas fa-gavel mr-3"></i>
                                <span class="font-medium">Jelajahi Lelang</span>
                            </div>
                        </a>
                        <a href="{{ route('user.my-bids') }}" class="block bg-white bg-opacity-20 hover:bg-opacity-30 p-3 rounded-lg transition-all duration-200">
                            <div class="flex items-center">
                                <i class="fas fa-history mr-3"></i>
                                <span class="font-medium">Lihat Penawaran Saya</span>
                            </div>
                        </a>
                        <a href="{{ route('register') }}" class="block bg-white bg-opacity-20 hover:bg-opacity-30 p-3 rounded-lg transition-all duration-200">
                            <div class="flex items-center">
                                <i class="fas fa-user-plus mr-3"></i>
                                <span class="font-medium">Registrasi User Baru</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to table rows
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.01)';
        });
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });

    // Add click to copy functionality for API endpoints
    const apiEndpoints = document.querySelectorAll('.font-mono span');
    apiEndpoints.forEach(endpoint => {
        endpoint.addEventListener('click', function() {
            navigator.clipboard.writeText(this.textContent);

            // Show copied notification
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
            notification.textContent = 'Endpoint copied to clipboard!';
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 2000);
        });
    });
});
</script>
@endpush

@endsection
