@extends('layouts.app')

@section('content')

{{-- ===== Landing Section ===== --}}
<!-- Banner -->
<section class="bg-gradient-to-r from-yellow-600 to-yellow-500 text-white py-20 px-4 text-center relative overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-10"></div>
    <div class="relative z-10">
        <img src="{{ asset('logo.png') }}" alt="AuctoBid Logo" class="w-24 h-24 mb-6 rounded-full shadow-2xl mx-auto border-4 border-white">
        <h1 class="text-5xl font-bold mb-4 drop-shadow-lg">Selamat Datang di AuctoBid</h1>
        <p class="text-xl max-w-2xl mx-auto mb-8 leading-relaxed drop-shadow-md">
            Platform lelang terpercaya untuk tanah, rumah, kendaraan, dan banyak lagi.
            Temukan penawaran terbaik hanya di sini!
        </p>
        <div class="flex justify-center space-x-4">
            <a href="#categories" class="bg-white text-yellow-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all duration-300 shadow-lg">
                Jelajahi Lelang
            </a>
            @guest
                <a href="{{ route('register') }}" class="bg-transparent border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-yellow-600 transition-all duration-300">
                    Daftar Sekarang
                </a>
            @endguest
        </div>
    </div>
</section>

<!-- Kategori Lot -->
<section id="categories" class="bg-white rounded-t-3xl shadow-2xl pt-12 pb-16 px-6 max-w-7xl mx-auto -mt-16 relative z-20">
    <div class="text-center mb-10">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Kategori Lelang</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">Pilih kategori yang Anda minati dan temukan berbagai lot lelang berkualitas</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
        @php
            $kategori = [
                ['label' => 'Tanah', 'icon' => '🏞️', 'description' => 'Tanah strategis'],
                ['label' => 'Rumah', 'icon' => '🏠', 'description' => 'Hunian impian'],
                ['label' => 'Mobil', 'icon' => '🚗', 'description' => 'Kendaraan berkualitas'],
                ['label' => 'Motor', 'icon' => '🛵', 'description' => 'Motor pilihan'],
                ['label' => 'Ruko', 'icon' => '🏢', 'description' => 'Properti komersial'],
            ];
        @endphp
        @foreach ($kategori as $item)
        <a href="{{ url('/lelang/' . strtolower($item['label'])) }}"
           class="group flex flex-col items-center bg-white border-2 border-gray-200 rounded-xl p-6 hover:border-yellow-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
            <span class="text-4xl mb-3 group-hover:scale-110 transition-transform duration-300">{{ $item['icon'] }}</span>
            <span class="font-bold text-lg text-gray-800 mb-1">{{ $item['label'] }}</span>
            <span class="text-sm text-gray-500 text-center">{{ $item['description'] }}</span>
        </a>
        @endforeach
    </div>
</section>

@php
    $user = auth()->guard('admin')->user() ?? auth()->user();
    $level = $user->level ?? null;
@endphp

@if ($level === 'admin' || $level === 'petugas')
    {{-- ===== Dashboard Section ===== --}}
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Dashboard AuctoBid</h2>
                <p class="text-gray-600 text-lg">Kelola platform lelang dengan mudah dan efisien</p>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-blue-500 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Total Lot Lelang</h3>
                            <p class="text-4xl font-bold text-blue-600">24</p>
                            <p class="text-sm text-gray-500 mt-1">+3 dari bulan lalu</p>
                        </div>
                        <div class="text-blue-500 text-4xl">
                            <i class="fas fa-gavel"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-green-500 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">User Terdaftar</h3>
                            <p class="text-4xl font-bold text-green-600">104</p>
                            <p class="text-sm text-gray-500 mt-1">+12 dari bulan lalu</p>
                        </div>
                        <div class="text-green-500 text-4xl">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-yellow-500 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Lelang Aktif</h3>
                            <p class="text-4xl font-bold text-yellow-600">6</p>
                            <p class="text-sm text-gray-500 mt-1">Sedang berlangsung</p>
                        </div>
                        <div class="text-yellow-500 text-4xl">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Auctions Table -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-200">
                    <h3 class="text-2xl font-bold text-gray-800">Riwayat Lelang Terbaru</h3>
                    <p class="text-gray-600 mt-1">Pantau aktivitas lelang terkini</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lot</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penawar</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Tertinggi</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">MTR001</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        Motor
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Bayu</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">Rp 12.000.000</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Selesai
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <button class="text-indigo-600 hover:text-indigo-900 font-medium">Detail</button>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">RMH012</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        Rumah
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Putri</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">Rp 250.000.000</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Berlangsung
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <button class="text-indigo-600 hover:text-indigo-900 font-medium">Detail</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="px-8 py-4 border-t border-gray-200 bg-gray-50">
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-gray-700">Menampilkan 2 dari 24 lelang</p>
                        <a href="#" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm">Lihat Semua</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif


{{-- ===== Contact Section ===== --}}
<section id="contact" class="bg-gradient-to-r from-indigo-800 to-indigo-900 text-white py-16 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold mb-4">Hubungi Kami</h2>
            <p class="text-xl text-indigo-200 max-w-2xl mx-auto">
                Butuh bantuan atau memiliki pertanyaan? Tim kami siap membantu Anda 24/7
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div class="space-y-8">
                <div class="flex items-start space-x-4">
                    <div class="bg-indigo-600 p-3 rounded-lg">
                        <i class="fas fa-map-marker-alt text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Alamat Kantor</h3>
                        <p class="text-indigo-200">Jl. Contoh No. 123, Jakarta Pusat<br>DKI Jakarta 10110</p>
                    </div>
                </div>

                <div class="flex items-start space-x-4">
                    <div class="bg-indigo-600 p-3 rounded-lg">
                        <i class="fas fa-phone text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Telepon</h3>
                        <p class="text-indigo-200">021-12345678<br>0812-3456-7890</p>
                    </div>
                </div>

                <div class="flex items-start space-x-4">
                    <div class="bg-indigo-600 p-3 rounded-lg">
                        <i class="fas fa-envelope text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Email</h3>
                        <p class="text-indigo-200">support@auctobid.id<br>info@auctobid.id</p>
                    </div>
                </div>

                <div class="flex items-start space-x-4">
                    <div class="bg-indigo-600 p-3 rounded-lg">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Jam Operasional</h3>
                        <p class="text-indigo-200">Senin - Jumat: 08:00 - 17:00<br>Sabtu: 08:00 - 12:00</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white rounded-xl p-8 shadow-2xl">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Kirim Pesan</h3>
                <form class="space-y-6" action="#" method="POST">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="email" name="email"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Masukkan email" required>
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subjek</label>
                        <input type="text" id="subject" name="subject"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                               placeholder="Subjek pesan" required>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                        <textarea id="message" name="message" rows="5"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                                  placeholder="Tulis pesan Anda di sini..." required></textarea>
                    </div>

                    <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-200 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Form validation and submission
    document.addEventListener('DOMContentLoaded', function() {
        const contactForm = document.querySelector('#contact form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // Simple form validation
                const name = document.getElementById('name').value.trim();
                const email = document.getElementById('email').value.trim();
                const subject = document.getElementById('subject').value.trim();
                const message = document.getElementById('message').value.trim();

                if (!name || !email || !subject || !message) {
                    alert('Mohon lengkapi semua field yang diperlukan.');
                    return;
                }

                // Email validation
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    alert('Format email tidak valid.');
                    return;
                }

                // Simulate form submission
                alert('Terima kasih! Pesan Anda telah dikirim. Tim kami akan segera menghubungi Anda.');
                contactForm.reset();
            });
        }
    });
</script>
@endpush

@endsection
