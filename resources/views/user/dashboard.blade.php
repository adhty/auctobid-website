{{-- User Dashboard - Modern Design --}}
@extends('layouts.dashboard-template')

@section('title', 'Dashboard Masyarakat')
@section('dashboard-title', 'Panel Masyarakat')
@section('user-initial', strtoupper(substr(auth()->user()->name ?? 'M', 0, 1)))
@section('user-name', auth()->user()->name ?? 'Masyarakat')
@section('user-role', 'Bidder')
@section('role-icon', '👥')
@section('role-name', 'Masyarakat')
@section('role-description', 'Peserta Lelang & Penawaran')
@section('page-title', 'Dashboard Lelang')
@section('page-description', 'Selamat datang di AUCTOBID - Kelola aktivitas lelang Anda dengan mudah')

@section('sidebar-menu')
    <a href="{{ route('user.dashboard') }}" class="nav-item flex items-center px-4 py-3 text-green-700 bg-green-100 rounded-lg mb-2 transition-all duration-200 border-l-4 border-green-500">
        <i class="fas fa-tachometer-alt mr-3 text-lg"></i>
        <span class="font-medium">Dashboard</span>
    </a>
    <a href="{{ route('lelang.index') }}" class="nav-item flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-green-600 rounded-lg mb-2 transition-all duration-200">
        <i class="fas fa-gavel mr-3 text-lg"></i>
        <span class="font-medium">Jelajahi Lelang</span>
    </a>
    <a href="{{ route('user.my-bids') }}" class="nav-item flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-blue-600 rounded-lg mb-2 transition-all duration-200">
        <i class="fas fa-hand-holding-usd mr-3 text-lg"></i>
        <span class="font-medium">Penawaran Saya</span>
    </a>
    <a href="{{ route('register') }}" class="nav-item flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-purple-600 rounded-lg mb-2 transition-all duration-200">
        <i class="fas fa-user-plus mr-3 text-lg"></i>
        <span class="font-medium">Registrasi User</span>
    </a>
    <a href="{{ route('user.privilege') }}" class="nav-item flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-indigo-600 rounded-lg mb-2 transition-all duration-200">
        <i class="fas fa-shield-alt mr-3 text-lg"></i>
        <span class="font-medium">Hak Akses</span>
    </a>

    <!-- Quick Actions Section -->
    <div class="mt-6 pt-6 border-t border-gray-200">
        <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Quick Actions</h4>
        <a href="{{ route('lelang.index') }}" class="nav-item flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-green-50 hover:text-green-700 rounded-lg mb-1 transition-all duration-200">
            <i class="fas fa-search mr-2"></i>
            <span>Cari Lelang</span>
        </a>
        <a href="{{ route('user.my-bids') }}" class="nav-item flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-blue-50 hover:text-blue-700 rounded-lg mb-1 transition-all duration-200">
            <i class="fas fa-history mr-2"></i>
            <span>Riwayat Bid</span>
        </a>
    </div>
@endsection

@section('page-actions')
    <a href="{{ route('lelang.index') }}" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
        <i class="fas fa-gavel mr-2"></i>
        Jelajahi Lelang
    </a>
    <a href="{{ route('user.my-bids') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
        <i class="fas fa-history mr-2"></i>
        Riwayat Bid
    </a>
@endsection

@section('stats-cards')
    <!-- Stats Card 1 - Lelang Aktif -->
    <div class="stats-card bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-xl shadow-lg hover:shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-3xl font-bold mb-1">12</div>
                <div class="text-sm opacity-90 font-medium">Lelang Aktif</div>
                <div class="text-xs opacity-75 mt-1">Tersedia untuk bid</div>
            </div>
            <div class="text-4xl opacity-80">
                <i class="fas fa-gavel"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-green-400 border-opacity-30">
            <div class="flex items-center text-xs opacity-90">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>+3 dari minggu lalu</span>
            </div>
        </div>
    </div>

    <!-- Stats Card 2 - Penawaran Saya -->
    <div class="stats-card bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-lg hover:shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-3xl font-bold mb-1">5</div>
                <div class="text-sm opacity-90 font-medium">Penawaran Saya</div>
                <div class="text-xs opacity-75 mt-1">Bid yang diajukan</div>
            </div>
            <div class="text-4xl opacity-80">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-blue-400 border-opacity-30">
            <div class="flex items-center text-xs opacity-90">
                <i class="fas fa-clock mr-1"></i>
                <span>2 sedang berlangsung</span>
            </div>
        </div>
    </div>

    <!-- Stats Card 3 - Lelang Dimenangkan -->
    <div class="stats-card bg-gradient-to-br from-yellow-500 to-yellow-600 text-white p-6 rounded-xl shadow-lg hover:shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-3xl font-bold mb-1">2</div>
                <div class="text-sm opacity-90 font-medium">Lelang Dimenangkan</div>
                <div class="text-xs opacity-75 mt-1">Bid berhasil</div>
            </div>
            <div class="text-4xl opacity-80">
                <i class="fas fa-trophy"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-yellow-400 border-opacity-30">
            <div class="flex items-center text-xs opacity-90">
                <i class="fas fa-percentage mr-1"></i>
                <span>40% win rate</span>
            </div>
        </div>
    </div>

    <!-- Stats Card 4 - Total Nilai -->
    <div class="stats-card bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-xl shadow-lg hover:shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-2xl font-bold mb-1">Rp 2.1M</div>
                <div class="text-sm opacity-90 font-medium">Total Nilai Bid</div>
                <div class="text-xs opacity-75 mt-1">Nilai penawaran</div>
            </div>
            <div class="text-4xl opacity-80">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-purple-400 border-opacity-30">
            <div class="flex items-center text-xs opacity-90">
                <i class="fas fa-chart-line mr-1"></i>
                <span>Rata-rata Rp 420K</span>
            </div>
        </div>
    </div>
@endsection

@section('main-content')
    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Jelajahi Lelang -->
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-green-500 transform hover:-translate-y-1">
            <div class="flex items-center mb-4">
                <div class="bg-gradient-to-br from-green-100 to-green-200 p-4 rounded-full shadow-md">
                    <i class="fas fa-search text-green-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 ml-4">Jelajahi Lelang</h3>
            </div>
            <p class="text-gray-600 mb-6 leading-relaxed">Temukan berbagai lelang menarik dan mulai ajukan penawaran terbaik Anda</p>
            <a href="{{ route('lelang.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-200 w-full justify-center font-semibold shadow-md hover:shadow-lg">
                <span>Lihat Semua Lelang</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <!-- Penawaran Saya -->
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-blue-500 transform hover:-translate-y-1">
            <div class="flex items-center mb-4">
                <div class="bg-gradient-to-br from-blue-100 to-blue-200 p-4 rounded-full shadow-md">
                    <i class="fas fa-hand-holding-usd text-blue-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 ml-4">Penawaran Saya</h3>
            </div>
            <p class="text-gray-600 mb-6 leading-relaxed">Pantau status dan riwayat semua penawaran yang telah Anda ajukan</p>
            <a href="{{ route('user.my-bids') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 w-full justify-center font-semibold shadow-md hover:shadow-lg">
                <span>Lihat Penawaran</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <!-- Registrasi User -->
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-purple-500 transform hover:-translate-y-1">
            <div class="flex items-center mb-4">
                <div class="bg-gradient-to-br from-purple-100 to-purple-200 p-4 rounded-full shadow-md">
                    <i class="fas fa-user-plus text-purple-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 ml-4">Registrasi User</h3>
            </div>
            <p class="text-gray-600 mb-6 leading-relaxed">Daftarkan akun masyarakat baru untuk bergabung dalam sistem lelang</p>
            <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg hover:from-purple-700 hover:to-purple-800 transition-all duration-200 w-full justify-center font-semibold shadow-md hover:shadow-lg">
                <span>Daftar User Baru</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    <!-- Dashboard Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Main Content Area -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Lelang Populer -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Lelang Populer</h2>
                    <a href="{{ route('lelang.index') }}" class="text-green-600 hover:text-green-700 font-medium text-sm">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <div class="space-y-4">
                    <!-- Sample Popular Auction 1 -->
                    <div class="flex items-center p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-lg border border-green-200 hover:shadow-md transition-all duration-200">
                        <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center text-white text-2xl mr-4">
                            🏠
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">Rumah Minimalis Jakarta</h3>
                            <p class="text-sm text-gray-600">📍 Jakarta Selatan • 120m²</p>
                            <p class="text-sm font-medium text-green-600">Bid Tertinggi: Rp 850.000.000</p>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-gray-500">Berakhir dalam</div>
                            <div class="text-sm font-bold text-red-600">2 hari</div>
                        </div>
                    </div>

                    <!-- Sample Popular Auction 2 -->
                    <div class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border border-blue-200 hover:shadow-md transition-all duration-200">
                        <div class="w-16 h-16 bg-blue-500 rounded-lg flex items-center justify-center text-white text-2xl mr-4">
                            🚗
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">Toyota Avanza 2020</h3>
                            <p class="text-sm text-gray-600">📍 Jakarta Pusat • Manual</p>
                            <p class="text-sm font-medium text-blue-600">Bid Tertinggi: Rp 180.000.000</p>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-gray-500">Berakhir dalam</div>
                            <div class="text-sm font-bold text-red-600">5 jam</div>
                        </div>
                    </div>

                    <!-- Sample Popular Auction 3 -->
                    <div class="flex items-center p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg border border-purple-200 hover:shadow-md transition-all duration-200">
                        <div class="w-16 h-16 bg-purple-500 rounded-lg flex items-center justify-center text-white text-2xl mr-4">
                            🏢
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">Ruko 2 Lantai Tangerang</h3>
                            <p class="text-sm text-gray-600">📍 Tangerang • 4x15m</p>
                            <p class="text-sm font-medium text-purple-600">Bid Tertinggi: Rp 1.200.000.000</p>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-gray-500">Berakhir dalam</div>
                            <div class="text-sm font-bold text-red-600">1 hari</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penawaran Terbaru Saya -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Penawaran Terbaru Saya</h2>
                    <a href="{{ route('user.my-bids') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <div class="space-y-3">
                    <!-- Sample Recent Bid 1 -->
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-lg border border-yellow-200">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                            <div>
                                <h4 class="font-medium text-gray-800">Honda Vario 150 2021</h4>
                                <p class="text-sm text-gray-600">Bid: Rp 22.000.000</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-yellow-600 font-medium">Posisi #2</div>
                            <div class="text-xs text-gray-500">3 jam lalu</div>
                        </div>
                    </div>

                    <!-- Sample Recent Bid 2 -->
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-lg border border-green-200">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                            <div>
                                <h4 class="font-medium text-gray-800">Rumah Minimalis Bekasi</h4>
                                <p class="text-sm text-gray-600">Bid: Rp 850.000.000</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-green-600 font-medium">🏆 Menang</div>
                            <div class="text-xs text-gray-500">2 hari lalu</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">

            <!-- Fitur Akses -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Hak Akses Masyarakat</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span class="text-gray-700">Login & Logout Sistem</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span class="text-gray-700">Registrasi Akun Baru</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span class="text-gray-700">Melakukan Penawaran</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span class="text-gray-700">Melihat Semua Lelang</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span class="text-gray-700">Pantau Riwayat Bid</span>
                    </li>
                </ul>

                <div class="mt-4 pt-4 border-t border-gray-200">
                    <a href="{{ route('user.privilege') }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                        Lihat Detail Privilege <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Aktivitas Terbaru -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-hand-holding-usd text-blue-600 mr-2"></i>
                            <span class="text-gray-700">Penawaran baru dibuat</span>
                        </div>
                        <span class="text-gray-500 text-xs">5 menit</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-eye text-green-600 mr-2"></i>
                            <span class="text-gray-700">Melihat lelang mobil</span>
                        </div>
                        <span class="text-gray-500 text-xs">15 menit</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-sign-in-alt text-gray-600 mr-2"></i>
                            <span class="text-gray-700">Login ke sistem</span>
                        </div>
                        <span class="text-gray-500 text-xs">1 jam</span>
                    </div>
                </div>
            </div>

            <!-- Tips & Panduan -->
            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold mb-3">💡 Tips Lelang</h3>
                <ul class="space-y-2 text-sm opacity-90">
                    <li>• Pantau lelang secara berkala</li>
                    <li>• Tentukan batas maksimal bid</li>
                    <li>• Bid di menit-menit terakhir</li>
                    <li>• Periksa detail barang dengan teliti</li>
                </ul>
                <div class="mt-4">
                    <a href="#" class="text-white hover:text-indigo-200 text-sm font-medium underline">
                        Baca Panduan Lengkap
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto refresh stats every 30 seconds
    setInterval(function() {
        // You can implement AJAX call to refresh stats here
        console.log('Refreshing stats...');
    }, 30000);

    // Add click tracking for quick actions
    document.querySelectorAll('.nav-item').forEach(function(item) {
        item.addEventListener('click', function() {
            console.log('Navigation clicked:', this.textContent.trim());
        });
    });
});
</script>
@endpush
