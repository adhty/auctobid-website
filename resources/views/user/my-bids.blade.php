@extends('layouts.app')

@section('title', 'Penawaran Saya - AuctoBid')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">Penawaran Saya</h1>
                    <p class="text-gray-600 text-lg">Pantau dan kelola semua penawaran yang telah Anda ajukan</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('user.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali ke Dashboard
                    </a>
                    <a href="{{ route('lelang.index') }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-plus mr-2"></i>
                        Buat Penawaran Baru
                    </a>
                </div>
            </div>
        </div>

        <!-- Filter & Stats Section -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <!-- Filter Controls -->
            <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 space-y-4 md:space-y-0">
                <h2 class="text-2xl font-bold text-gray-800">Filter Penawaran</h2>
                <div class="flex flex-wrap gap-2">
                    <button class="filter-btn active px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-200 shadow-md" data-filter="all">
                        <i class="fas fa-list mr-1"></i>
                        Semua
                    </button>
                    <button class="filter-btn px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-all duration-200" data-filter="active">
                        <i class="fas fa-clock mr-1"></i>
                        Aktif
                    </button>
                    <button class="filter-btn px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-all duration-200" data-filter="won">
                        <i class="fas fa-trophy mr-1"></i>
                        Menang
                    </button>
                    <button class="filter-btn px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-all duration-200" data-filter="lost">
                        <i class="fas fa-times mr-1"></i>
                        Kalah
                    </button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl border border-blue-200 hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl font-bold text-blue-600 mb-2">5</div>
                    <div class="text-sm text-gray-600 font-medium">Total Penawaran</div>
                    <div class="text-xs text-blue-500 mt-1">Semua bid yang diajukan</div>
                </div>
                <div class="text-center p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-xl border border-green-200 hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl font-bold text-green-600 mb-2">2</div>
                    <div class="text-sm text-gray-600 font-medium">Penawaran Aktif</div>
                    <div class="text-xs text-green-500 mt-1">Sedang berlangsung</div>
                </div>
                <div class="text-center p-6 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl border border-yellow-200 hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl font-bold text-yellow-600 mb-2">1</div>
                    <div class="text-sm text-gray-600 font-medium">Lelang Dimenangkan</div>
                    <div class="text-xs text-yellow-500 mt-1">20% win rate</div>
                </div>
                <div class="text-center p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl border border-purple-200 hover:shadow-lg transition-all duration-300">
                    <div class="text-2xl font-bold text-purple-600 mb-2">Rp 2.1M</div>
                    <div class="text-sm text-gray-600 font-medium">Total Nilai Penawaran</div>
                    <div class="text-xs text-purple-500 mt-1">Rata-rata Rp 420K</div>
                </div>
            </div>
        </div>

        <!-- Daftar Penawaran -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Riwayat Penawaran</h2>
                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                        <i class="fas fa-sort mr-1"></i>
                        <span>Urutkan berdasarkan waktu terbaru</span>
                    </div>
                </div>

                <div class="space-y-6" id="bids-container">
                    <!-- Sample Bid 1 - Winning -->
                    <div class="bid-item won border-l-4 border-green-500 bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-6 hover:shadow-lg transition-all duration-300" data-status="won">
                        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start space-y-4 lg:space-y-0">
                            <div class="flex space-x-4">
                                <div class="relative">
                                    <img src="https://via.placeholder.com/120x100/16a085/ffffff?text=Rumah" alt="Rumah" class="w-24 h-20 object-cover rounded-lg shadow-md">
                                    <div class="absolute -top-2 -right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">
                                        🏆
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-xl text-gray-800 mb-2">Rumah Minimalis Bekasi</h3>
                                    <div class="flex items-center text-sm text-gray-600 mb-3">
                                        <i class="fas fa-map-marker-alt mr-1 text-green-600"></i>
                                        <span class="mr-4">Bekasi</span>
                                        <i class="fas fa-home mr-1 text-green-600"></i>
                                        <span class="mr-4">Rumah</span>
                                        <i class="fas fa-ruler-combined mr-1 text-green-600"></i>
                                        <span>120m²</span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="bg-white bg-opacity-70 p-3 rounded-lg">
                                            <span class="text-xs text-gray-500 block">Penawaran Saya:</span>
                                            <div class="font-bold text-green-700 text-lg">Rp 850.000.000</div>
                                        </div>
                                        <div class="bg-white bg-opacity-70 p-3 rounded-lg">
                                            <span class="text-xs text-gray-500 block">Waktu Penawaran:</span>
                                            <div class="text-sm font-medium text-gray-700">2 hari yang lalu</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right lg:ml-4">
                                <div class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-bold mb-3 shadow-md">
                                    🏆 MENANG
                                </div>
                                <div class="text-xs text-gray-600 mb-1">Posisi #1 dari 7 penawar</div>
                                <div class="text-xs text-gray-500">Lelang berakhir</div>
                                <div class="mt-3">
                                    <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition-all duration-200">
                                        <i class="fas fa-eye mr-1"></i>
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Bid 2 - Leading -->
                    <div class="bid-item active border-l-4 border-blue-500 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-6 hover:shadow-lg transition-all duration-300" data-status="active">
                        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start space-y-4 lg:space-y-0">
                            <div class="flex space-x-4">
                                <div class="relative">
                                    <img src="https://via.placeholder.com/120x100/d4a856/ffffff?text=Mobil" alt="Mobil" class="w-24 h-20 object-cover rounded-lg shadow-md">
                                    <div class="absolute -top-2 -right-2 bg-blue-500 text-white text-xs px-2 py-1 rounded-full">
                                        🥇
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-xl text-gray-800 mb-2">Toyota Avanza 2020</h3>
                                    <div class="flex items-center text-sm text-gray-600 mb-3">
                                        <i class="fas fa-map-marker-alt mr-1 text-blue-600"></i>
                                        <span class="mr-4">Jakarta</span>
                                        <i class="fas fa-car mr-1 text-blue-600"></i>
                                        <span class="mr-4">Mobil</span>
                                        <i class="fas fa-cogs mr-1 text-blue-600"></i>
                                        <span>Manual</span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="bg-white bg-opacity-70 p-3 rounded-lg">
                                            <span class="text-xs text-gray-500 block">Penawaran Saya:</span>
                                            <div class="font-bold text-blue-700 text-lg">Rp 180.000.000</div>
                                        </div>
                                        <div class="bg-white bg-opacity-70 p-3 rounded-lg">
                                            <span class="text-xs text-gray-500 block">Waktu Penawaran:</span>
                                            <div class="text-sm font-medium text-gray-700">1 hari yang lalu</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right lg:ml-4">
                                <div class="bg-blue-500 text-white px-4 py-2 rounded-full text-sm font-bold mb-3 shadow-md">
                                    🥇 MEMIMPIN
                                </div>
                                <div class="text-xs text-gray-600 mb-1">Posisi #1 dari 4 penawar</div>
                                <div class="text-xs text-red-600 font-medium">⏰ 5 jam lagi</div>
                                <div class="mt-3 space-y-2">
                                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-all duration-200">
                                        <i class="fas fa-plus mr-1"></i>
                                        Naikkan Bid
                                    </button>
                                    <button class="w-full bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm transition-all duration-200">
                                        <i class="fas fa-eye mr-1"></i>
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Bid 3 - Second Place -->
                    <div class="bid-item active border-l-4 border-yellow-500 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-xl p-6 hover:shadow-lg transition-all duration-300" data-status="active">
                        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start space-y-4 lg:space-y-0">
                            <div class="flex space-x-4">
                                <div class="relative">
                                    <img src="https://via.placeholder.com/120x100/e74c3c/ffffff?text=Motor" alt="Motor" class="w-24 h-20 object-cover rounded-lg shadow-md">
                                    <div class="absolute -top-2 -right-2 bg-yellow-500 text-white text-xs px-2 py-1 rounded-full">
                                        🥈
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-xl text-gray-800 mb-2">Honda Vario 150 2021</h3>
                                    <div class="flex items-center text-sm text-gray-600 mb-3">
                                        <i class="fas fa-map-marker-alt mr-1 text-yellow-600"></i>
                                        <span class="mr-4">Bandung</span>
                                        <i class="fas fa-motorcycle mr-1 text-yellow-600"></i>
                                        <span class="mr-4">Motor</span>
                                        <i class="fas fa-cogs mr-1 text-yellow-600"></i>
                                        <span>Matic</span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="bg-white bg-opacity-70 p-3 rounded-lg">
                                            <span class="text-xs text-gray-500 block">Penawaran Saya:</span>
                                            <div class="font-bold text-yellow-700 text-lg">Rp 22.000.000</div>
                                        </div>
                                        <div class="bg-white bg-opacity-70 p-3 rounded-lg">
                                            <span class="text-xs text-gray-500 block">Waktu Penawaran:</span>
                                            <div class="text-sm font-medium text-gray-700">3 jam yang lalu</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right lg:ml-4">
                                <div class="bg-yellow-500 text-white px-4 py-2 rounded-full text-sm font-bold mb-3 shadow-md">
                                    🥈 POSISI #2
                                </div>
                                <div class="text-xs text-gray-600 mb-1">Posisi #2 dari 6 penawar</div>
                                <div class="text-xs text-red-600 font-medium">⏰ 2 hari lagi</div>
                                <div class="mt-3 space-y-2">
                                    <button class="w-full bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg text-sm transition-all duration-200">
                                        <i class="fas fa-plus mr-1"></i>
                                        Naikkan Bid
                                    </button>
                                    <button class="w-full bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm transition-all duration-200">
                                        <i class="fas fa-eye mr-1"></i>
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Bid 4 - Lost -->
                    <div class="bid-item lost border-l-4 border-red-500 bg-gradient-to-r from-red-50 to-red-100 rounded-xl p-6 hover:shadow-lg transition-all duration-300" data-status="lost">
                        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start space-y-4 lg:space-y-0">
                            <div class="flex space-x-4">
                                <div class="relative">
                                    <img src="https://via.placeholder.com/120x100/8e44ad/ffffff?text=Tanah" alt="Tanah" class="w-24 h-20 object-cover rounded-lg shadow-md">
                                    <div class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                        ❌
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-xl text-gray-800 mb-2">Tanah Kavling Depok</h3>
                                    <div class="flex items-center text-sm text-gray-600 mb-3">
                                        <i class="fas fa-map-marker-alt mr-1 text-red-600"></i>
                                        <span class="mr-4">Depok</span>
                                        <i class="fas fa-mountain mr-1 text-red-600"></i>
                                        <span class="mr-4">Tanah</span>
                                        <i class="fas fa-ruler-combined mr-1 text-red-600"></i>
                                        <span>200m²</span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="bg-white bg-opacity-70 p-3 rounded-lg">
                                            <span class="text-xs text-gray-500 block">Penawaran Saya:</span>
                                            <div class="font-bold text-red-700 text-lg">Rp 450.000.000</div>
                                        </div>
                                        <div class="bg-white bg-opacity-70 p-3 rounded-lg">
                                            <span class="text-xs text-gray-500 block">Waktu Penawaran:</span>
                                            <div class="text-sm font-medium text-gray-700">1 minggu yang lalu</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right lg:ml-4">
                                <div class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold mb-3 shadow-md">
                                    ❌ KALAH
                                </div>
                                <div class="text-xs text-gray-600 mb-1">Posisi #3 dari 8 penawar</div>
                                <div class="text-xs text-gray-500">Lelang berakhir</div>
                                <div class="mt-3">
                                    <button class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm transition-all duration-200">
                                        <i class="fas fa-eye mr-1"></i>
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Bid 5 - Outbid -->
                    <div class="bid-item active border-l-4 border-orange-500 bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl p-6 hover:shadow-lg transition-all duration-300" data-status="active">
                        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start space-y-4 lg:space-y-0">
                            <div class="flex space-x-4">
                                <div class="relative">
                                    <img src="https://via.placeholder.com/120x100/2c3e50/ffffff?text=Ruko" alt="Ruko" class="w-24 h-20 object-cover rounded-lg shadow-md">
                                    <div class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs px-2 py-1 rounded-full">
                                        ⚠️
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-xl text-gray-800 mb-2">Ruko 2 Lantai Tangerang</h3>
                                    <div class="flex items-center text-sm text-gray-600 mb-3">
                                        <i class="fas fa-map-marker-alt mr-1 text-orange-600"></i>
                                        <span class="mr-4">Tangerang</span>
                                        <i class="fas fa-building mr-1 text-orange-600"></i>
                                        <span class="mr-4">Ruko</span>
                                        <i class="fas fa-ruler-combined mr-1 text-orange-600"></i>
                                        <span>4x15m</span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="bg-white bg-opacity-70 p-3 rounded-lg">
                                            <span class="text-xs text-gray-500 block">Penawaran Saya:</span>
                                            <div class="font-bold text-orange-700 text-lg">Rp 1.200.000.000</div>
                                        </div>
                                        <div class="bg-white bg-opacity-70 p-3 rounded-lg">
                                            <span class="text-xs text-gray-500 block">Waktu Penawaran:</span>
                                            <div class="text-sm font-medium text-gray-700">30 menit yang lalu</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right lg:ml-4">
                                <div class="bg-orange-500 text-white px-4 py-2 rounded-full text-sm font-bold mb-3 shadow-md">
                                    ⚠️ TERSALIP
                                </div>
                                <div class="text-xs text-gray-600 mb-1">Posisi #3 dari 5 penawar</div>
                                <div class="text-xs text-red-600 font-medium">⏰ 1 hari lagi</div>
                                <div class="mt-3 space-y-2">
                                    <button class="w-full bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm transition-all duration-200">
                                        <i class="fas fa-plus mr-1"></i>
                                        Naikkan Bid
                                    </button>
                                    <button class="w-full bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm transition-all duration-200">
                                        <i class="fas fa-eye mr-1"></i>
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="mt-8 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                    <div class="text-sm text-gray-600">
                        Menampilkan 1-5 dari 5 penawaran
                    </div>
                    <div class="flex space-x-2">
                        <button class="px-4 py-2 bg-gray-200 text-gray-600 rounded-lg hover:bg-gray-300 transition-all duration-200 disabled:opacity-50" disabled>
                            <i class="fas fa-chevron-left mr-1"></i>
                            Sebelumnya
                        </button>
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg font-medium">1</button>
                        <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-all duration-200">2</button>
                        <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-all duration-200">3</button>
                        <button class="px-4 py-2 bg-gray-200 text-gray-600 rounded-lg hover:bg-gray-300 transition-all duration-200">
                            Selanjutnya
                            <i class="fas fa-chevron-right ml-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const bidItems = document.querySelectorAll('.bid-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.dataset.filter;

            // Update active button
            filterButtons.forEach(btn => {
                btn.classList.remove('active', 'bg-blue-600', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });
            this.classList.add('active', 'bg-blue-600', 'text-white');
            this.classList.remove('bg-gray-200', 'text-gray-700');

            // Filter bid items
            bidItems.forEach(item => {
                if (filter === 'all') {
                    item.style.display = 'block';
                } else {
                    const status = item.dataset.status;
                    if (status === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                }
            });
        });
    });

    // Auto refresh countdown timers
    function updateCountdowns() {
        const countdowns = document.querySelectorAll('[data-countdown]');
        countdowns.forEach(countdown => {
            // Update countdown logic here
        });
    }

    // Update every minute
    setInterval(updateCountdowns, 60000);
});
</script>
@endpush

@endsection
