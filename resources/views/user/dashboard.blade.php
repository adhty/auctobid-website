@extends('layouts.app')

@section('content')
<div class="p-8">
    <!-- Header dengan Welcome Message -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-[#1a237e]">Dashboard Lelang</h1>
            <p class="text-gray-600 mt-1">Selamat datang di AUCTOBID - Platform Lelang Online</p>
        </div>
        <div class="text-right">
            <div class="text-sm text-gray-500">Status Akun</div>
            <div class="text-lg font-semibold text-green-600">✓ Terverifikasi</div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-2xl font-bold">12</div>
                    <div class="text-sm opacity-90">Lelang Aktif</div>
                </div>
                <div class="text-3xl opacity-80">🏛️</div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-2xl font-bold">5</div>
                    <div class="text-sm opacity-90">Penawaran Saya</div>
                </div>
                <div class="text-3xl opacity-80">💰</div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-2xl font-bold">2</div>
                    <div class="text-sm opacity-90">Lelang Dimenangkan</div>
                </div>
                <div class="text-3xl opacity-80">🏆</div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-2xl font-bold">3</div>
                    <div class="text-sm opacity-90">Watchlist</div>
                </div>
                <div class="text-3xl opacity-80">👁️</div>
            </div>
        </div>
    </div>

    <!-- Main Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Jelajahi Lelang -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow border-l-4 border-blue-500">
            <div class="flex items-center mb-4">
                <div class="bg-blue-100 p-3 rounded-full">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 ml-3">Jelajahi Lelang</h3>
            </div>
            <p class="text-gray-600 mb-4">Temukan lelang menarik dan mulai penawaran Anda</p>
            <a href="{{ route('lelang.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors w-full justify-center">
                <span>Lihat Semua Lelang</span>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <!-- Penawaran Saya -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow border-l-4 border-green-500">
            <div class="flex items-center mb-4">
                <div class="bg-green-100 p-3 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 ml-3">Penawaran Saya</h3>
            </div>
            <p class="text-gray-600 mb-4">Pantau status semua penawaran yang telah Anda ajukan</p>
            <a href="{{ route('user.my-bids') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors w-full justify-center">
                <span>Lihat Penawaran</span>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <!-- Watchlist -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow border-l-4 border-purple-500">
            <div class="flex items-center mb-4">
                <div class="bg-purple-100 p-3 rounded-full">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 ml-3">Watchlist</h3>
            </div>
            <p class="text-gray-600 mb-4">Lelang yang Anda pantau dan minati</p>
            <a href="#" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors w-full justify-center">
                <span>Lihat Watchlist</span>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>

    <!-- Lelang Hot & Trending -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-[#1a237e]">🔥 Lelang Hot & Trending</h2>
            <a href="{{ route('lelang.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Semua →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Sample Hot Auction 1 -->
            <div class="border rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
                <div class="relative">
                    <img src="https://via.placeholder.com/300x200/1a237e/ffffff?text=Rumah+Mewah" alt="Rumah Mewah" class="w-full h-48 object-cover">
                    <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-bold">HOT</div>
                    <div class="absolute top-2 right-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">2 hari lagi</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">Rumah Mewah Jakarta Selatan</h3>
                    <div class="text-sm text-gray-600 mb-2">📍 Jakarta Selatan • 🏠 Rumah</div>
                    <div class="flex justify-between items-center mb-3">
                        <div>
                            <div class="text-xs text-gray-500">Harga Awal</div>
                            <div class="font-bold text-green-600">Rp 2.5 Miliar</div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-gray-500">Bid Tertinggi</div>
                            <div class="font-bold text-blue-600">Rp 2.8 Miliar</div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <div class="text-xs text-gray-500">👥 15 penawar</div>
                        <a href="#" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Bid Sekarang</a>
                    </div>
                </div>
            </div>

            <!-- Sample Hot Auction 2 -->
            <div class="border rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
                <div class="relative">
                    <img src="https://via.placeholder.com/300x200/d4a856/ffffff?text=Mobil+Sport" alt="Mobil Sport" class="w-full h-48 object-cover">
                    <div class="absolute top-2 left-2 bg-orange-500 text-white px-2 py-1 rounded text-xs font-bold">TRENDING</div>
                    <div class="absolute top-2 right-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">5 jam lagi</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">BMW M3 Competition 2022</h3>
                    <div class="text-sm text-gray-600 mb-2">📍 Jakarta Pusat • 🚗 Mobil</div>
                    <div class="flex justify-between items-center mb-3">
                        <div>
                            <div class="text-xs text-gray-500">Harga Awal</div>
                            <div class="font-bold text-green-600">Rp 1.2 Miliar</div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-gray-500">Bid Tertinggi</div>
                            <div class="font-bold text-blue-600">Rp 1.35 Miliar</div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <div class="text-xs text-gray-500">👥 8 penawar</div>
                        <a href="#" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Bid Sekarang</a>
                    </div>
                </div>
            </div>

            <!-- Sample Hot Auction 3 -->
            <div class="border rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
                <div class="relative">
                    <img src="https://via.placeholder.com/300x200/16a085/ffffff?text=Tanah+Strategis" alt="Tanah" class="w-full h-48 object-cover">
                    <div class="absolute top-2 left-2 bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">NEW</div>
                    <div class="absolute top-2 right-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">1 hari lagi</div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">Tanah Komersial Bandung</h3>
                    <div class="text-sm text-gray-600 mb-2">📍 Bandung • 🏞️ Tanah</div>
                    <div class="flex justify-between items-center mb-3">
                        <div>
                            <div class="text-xs text-gray-500">Harga Awal</div>
                            <div class="font-bold text-green-600">Rp 800 Juta</div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-gray-500">Bid Tertinggi</div>
                            <div class="font-bold text-blue-600">Rp 950 Juta</div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <div class="text-xs text-gray-500">👥 12 penawar</div>
                        <a href="#" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Bid Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kategori Lelang -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-6">📂 Jelajahi Berdasarkan Kategori</h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <a href="{{ url('/lelang/tanah') }}" class="group flex flex-col items-center border-2 border-gray-200 rounded-lg p-6 hover:border-blue-500 hover:bg-blue-50 transition-all duration-300">
                <span class="text-4xl mb-3 group-hover:scale-110 transition-transform">🏞️</span>
                <span class="font-semibold text-gray-700 group-hover:text-blue-600">Tanah</span>
                <span class="text-xs text-gray-500 mt-1">5 lelang aktif</span>
            </a>

            <a href="{{ url('/lelang/rumah') }}" class="group flex flex-col items-center border-2 border-gray-200 rounded-lg p-6 hover:border-green-500 hover:bg-green-50 transition-all duration-300">
                <span class="text-4xl mb-3 group-hover:scale-110 transition-transform">🏠</span>
                <span class="font-semibold text-gray-700 group-hover:text-green-600">Rumah</span>
                <span class="text-xs text-gray-500 mt-1">8 lelang aktif</span>
            </a>

            <a href="{{ url('/lelang/mobil') }}" class="group flex flex-col items-center border-2 border-gray-200 rounded-lg p-6 hover:border-yellow-500 hover:bg-yellow-50 transition-all duration-300">
                <span class="text-4xl mb-3 group-hover:scale-110 transition-transform">🚗</span>
                <span class="font-semibold text-gray-700 group-hover:text-yellow-600">Mobil</span>
                <span class="text-xs text-gray-500 mt-1">12 lelang aktif</span>
            </a>

            <a href="{{ url('/lelang/motor') }}" class="group flex flex-col items-center border-2 border-gray-200 rounded-lg p-6 hover:border-purple-500 hover:bg-purple-50 transition-all duration-300">
                <span class="text-4xl mb-3 group-hover:scale-110 transition-transform">🛵</span>
                <span class="font-semibold text-gray-700 group-hover:text-purple-600">Motor</span>
                <span class="text-xs text-gray-500 mt-1">6 lelang aktif</span>
            </a>

            <a href="{{ url('/lelang/ruko') }}" class="group flex flex-col items-center border-2 border-gray-200 rounded-lg p-6 hover:border-red-500 hover:bg-red-50 transition-all duration-300">
                <span class="text-4xl mb-3 group-hover:scale-110 transition-transform">🏢</span>
                <span class="font-semibold text-gray-700 group-hover:text-red-600">Ruko</span>
                <span class="text-xs text-gray-500 mt-1">3 lelang aktif</span>
            </a>
        </div>
    </div>

    <!-- Penawaran Terbaru Saya -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-[#1a237e]">💰 Penawaran Terbaru Saya</h2>
            <a href="{{ route('user.my-bids') }}" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Semua →</a>
        </div>

        <div class="space-y-4">
            <!-- Sample Bid 1 -->
            <div class="border rounded-lg p-4 hover:bg-gray-50 transition-colors">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-4">
                        <img src="https://via.placeholder.com/80x60/1a237e/ffffff?text=Rumah" alt="Rumah" class="w-16 h-12 object-cover rounded">
                        <div>
                            <h3 class="font-semibold">Rumah Minimalis Bekasi</h3>
                            <div class="text-sm text-gray-600">Penawaran: <span class="font-bold text-blue-600">Rp 850 Juta</span></div>
                            <div class="text-xs text-gray-500">2 jam yang lalu</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-semibold text-green-600">Posisi #2</div>
                        <div class="text-xs text-gray-500">dari 7 penawar</div>
                    </div>
                </div>
            </div>

            <!-- Sample Bid 2 -->
            <div class="border rounded-lg p-4 hover:bg-gray-50 transition-colors">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-4">
                        <img src="https://via.placeholder.com/80x60/d4a856/ffffff?text=Mobil" alt="Mobil" class="w-16 h-12 object-cover rounded">
                        <div>
                            <h3 class="font-semibold">Toyota Avanza 2020</h3>
                            <div class="text-sm text-gray-600">Penawaran: <span class="font-bold text-blue-600">Rp 180 Juta</span></div>
                            <div class="text-xs text-gray-500">1 hari yang lalu</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-semibold text-yellow-600">Posisi #1</div>
                        <div class="text-xs text-gray-500">dari 4 penawar</div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div class="text-center py-8 text-gray-500">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
                <p>Belum ada penawaran lainnya</p>
                <a href="{{ route('lelang.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">Mulai menawar sekarang →</a>
            </div>
        </div>
    </div>

    <!-- Tips & Panduan -->
    <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg p-6 mb-8">
        <div class="flex items-center mb-4">
            <div class="bg-blue-100 p-2 rounded-full mr-3">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h2 class="text-xl font-semibold text-[#1a237e]">💡 Tips Sukses Menawar</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <h3 class="font-semibold text-blue-600 mb-2">🎯 Strategi Penawaran</h3>
                <p class="text-sm text-gray-600">Pelajari riwayat harga dan tentukan batas maksimal sebelum menawar</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <h3 class="font-semibold text-green-600 mb-2">⏰ Timing yang Tepat</h3>
                <p class="text-sm text-gray-600">Pantau lelang secara berkala, terutama menjelang waktu berakhir</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <h3 class="font-semibold text-purple-600 mb-2">📊 Riset Pasar</h3>
                <p class="text-sm text-gray-600">Bandingkan harga dengan lelang serupa untuk mendapat nilai terbaik</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions Footer -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Siap untuk mulai menawar?</h3>
                <p class="text-gray-600">Jelajahi ribuan lelang menarik dan temukan barang impian Anda</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('user.privilege') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Lihat Privilege
                </a>
                <a href="{{ route('lelang.index') }}" class="px-6 py-2 bg-[#1a237e] text-white rounded-lg hover:bg-[#0a136e] transition-colors">
                    Mulai Menawar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
