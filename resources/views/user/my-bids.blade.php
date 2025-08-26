@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-[#1a237e]">Penawaran Saya</h1>
            <p class="text-gray-600 mt-1">Pantau semua penawaran yang telah Anda ajukan</p>
        </div>
        <a href="{{ route('user.dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- Filter & Stats -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold">Filter Penawaran</h2>
            <div class="flex space-x-2">
                <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Semua</button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Aktif</button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Menang</button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Kalah</button>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-2xl font-bold text-blue-600">5</div>
                <div class="text-sm text-gray-600">Total Penawaran</div>
            </div>
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-2xl font-bold text-green-600">2</div>
                <div class="text-sm text-gray-600">Penawaran Aktif</div>
            </div>
            <div class="text-center p-4 bg-yellow-50 rounded-lg">
                <div class="text-2xl font-bold text-yellow-600">1</div>
                <div class="text-sm text-gray-600">Lelang Dimenangkan</div>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <div class="text-2xl font-bold text-purple-600">Rp 2.1M</div>
                <div class="text-sm text-gray-600">Total Nilai Penawaran</div>
            </div>
        </div>
    </div>

    <!-- Daftar Penawaran -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <h2 class="text-xl font-semibold mb-4">Riwayat Penawaran</h2>
            
            <div class="space-y-4">
                <!-- Sample Bid 1 - Winning -->
                <div class="border-l-4 border-green-500 bg-green-50 rounded-lg p-4">
                    <div class="flex justify-between items-start">
                        <div class="flex space-x-4">
                            <img src="https://via.placeholder.com/100x80/16a085/ffffff?text=Rumah" alt="Rumah" class="w-20 h-16 object-cover rounded">
                            <div>
                                <h3 class="font-semibold text-lg">Rumah Minimalis Bekasi</h3>
                                <div class="text-sm text-gray-600 mb-2">📍 Bekasi • 🏠 Rumah • 120m²</div>
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <span class="text-xs text-gray-500">Penawaran Saya:</span>
                                        <div class="font-bold text-green-600">Rp 850.000.000</div>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-500">Waktu:</span>
                                        <div class="text-sm">2 hari yang lalu</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold mb-2">
                                🏆 MENANG
                            </div>
                            <div class="text-xs text-gray-500">Posisi #1 dari 7 penawar</div>
                            <div class="text-xs text-gray-500">Lelang berakhir</div>
                        </div>
                    </div>
                </div>

                <!-- Sample Bid 2 - Leading -->
                <div class="border-l-4 border-blue-500 bg-blue-50 rounded-lg p-4">
                    <div class="flex justify-between items-start">
                        <div class="flex space-x-4">
                            <img src="https://via.placeholder.com/100x80/d4a856/ffffff?text=Mobil" alt="Mobil" class="w-20 h-16 object-cover rounded">
                            <div>
                                <h3 class="font-semibold text-lg">Toyota Avanza 2020</h3>
                                <div class="text-sm text-gray-600 mb-2">📍 Jakarta • 🚗 Mobil • Manual</div>
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <span class="text-xs text-gray-500">Penawaran Saya:</span>
                                        <div class="font-bold text-blue-600">Rp 180.000.000</div>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-500">Waktu:</span>
                                        <div class="text-sm">1 hari yang lalu</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold mb-2">
                                🥇 MEMIMPIN
                            </div>
                            <div class="text-xs text-gray-500">Posisi #1 dari 4 penawar</div>
                            <div class="text-xs text-red-500">⏰ 5 jam lagi</div>
                        </div>
                    </div>
                </div>

                <!-- Sample Bid 3 - Second Place -->
                <div class="border-l-4 border-yellow-500 bg-yellow-50 rounded-lg p-4">
                    <div class="flex justify-between items-start">
                        <div class="flex space-x-4">
                            <img src="https://via.placeholder.com/100x80/e74c3c/ffffff?text=Motor" alt="Motor" class="w-20 h-16 object-cover rounded">
                            <div>
                                <h3 class="font-semibold text-lg">Honda Vario 150 2021</h3>
                                <div class="text-sm text-gray-600 mb-2">📍 Bandung • 🛵 Motor • Matic</div>
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <span class="text-xs text-gray-500">Penawaran Saya:</span>
                                        <div class="font-bold text-yellow-600">Rp 22.000.000</div>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-500">Waktu:</span>
                                        <div class="text-sm">3 jam yang lalu</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold mb-2">
                                🥈 POSISI #2
                            </div>
                            <div class="text-xs text-gray-500">Posisi #2 dari 6 penawar</div>
                            <div class="text-xs text-red-500">⏰ 2 hari lagi</div>
                        </div>
                    </div>
                </div>

                <!-- Sample Bid 4 - Lost -->
                <div class="border-l-4 border-red-500 bg-red-50 rounded-lg p-4">
                    <div class="flex justify-between items-start">
                        <div class="flex space-x-4">
                            <img src="https://via.placeholder.com/100x80/8e44ad/ffffff?text=Tanah" alt="Tanah" class="w-20 h-16 object-cover rounded">
                            <div>
                                <h3 class="font-semibold text-lg">Tanah Kavling Depok</h3>
                                <div class="text-sm text-gray-600 mb-2">📍 Depok • 🏞️ Tanah • 200m²</div>
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <span class="text-xs text-gray-500">Penawaran Saya:</span>
                                        <div class="font-bold text-red-600">Rp 450.000.000</div>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-500">Waktu:</span>
                                        <div class="text-sm">1 minggu yang lalu</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold mb-2">
                                ❌ KALAH
                            </div>
                            <div class="text-xs text-gray-500">Posisi #3 dari 8 penawar</div>
                            <div class="text-xs text-gray-500">Lelang berakhir</div>
                        </div>
                    </div>
                </div>

                <!-- Sample Bid 5 - Outbid -->
                <div class="border-l-4 border-orange-500 bg-orange-50 rounded-lg p-4">
                    <div class="flex justify-between items-start">
                        <div class="flex space-x-4">
                            <img src="https://via.placeholder.com/100x80/2c3e50/ffffff?text=Ruko" alt="Ruko" class="w-20 h-16 object-cover rounded">
                            <div>
                                <h3 class="font-semibold text-lg">Ruko 2 Lantai Tangerang</h3>
                                <div class="text-sm text-gray-600 mb-2">📍 Tangerang • 🏢 Ruko • 4x15m</div>
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <span class="text-xs text-gray-500">Penawaran Saya:</span>
                                        <div class="font-bold text-orange-600">Rp 1.200.000.000</div>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-500">Waktu:</span>
                                        <div class="text-sm">30 menit yang lalu</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-semibold mb-2">
                                ⚠️ TERSALIP
                            </div>
                            <div class="text-xs text-gray-500">Posisi #3 dari 5 penawar</div>
                            <div class="text-xs text-red-500">⏰ 1 hari lagi</div>
                            <button class="mt-2 px-3 py-1 bg-orange-600 text-white text-xs rounded hover:bg-orange-700">
                                Naikkan Bid
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-6 flex justify-center">
                <div class="flex space-x-2">
                    <button class="px-3 py-1 bg-gray-200 text-gray-600 rounded">‹ Prev</button>
                    <button class="px-3 py-1 bg-blue-600 text-white rounded">1</button>
                    <button class="px-3 py-1 bg-gray-200 text-gray-700 rounded">2</button>
                    <button class="px-3 py-1 bg-gray-200 text-gray-700 rounded">3</button>
                    <button class="px-3 py-1 bg-gray-200 text-gray-600 rounded">Next ›</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
