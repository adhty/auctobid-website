@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#1a237e]">Fitur-Fitur Website AUCTOBID</h1>
        <a href="{{ route('admin.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            ← Kembali ke Admin Panel
        </a>
    </div>
    
    <!-- Landing Page Features -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">🏠 Landing Page</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Kategori Lelang</h3>
                <ul class="text-sm space-y-1">
                    <li>🏞️ Tanah</li>
                    <li>🏠 Rumah</li>
                    <li>🚗 Mobil</li>
                    <li>🛵 Motor</li>
                    <li>🏢 Ruko</li>
                </ul>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Informasi Umum</h3>
                <ul class="text-sm space-y-1">
                    <li>• Banner promosi</li>
                    <li>• Cara penawaran lelang</li>
                    <li>• Form kontak</li>
                    <li>• Link ke registrasi & login</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Authentication Features -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">🔐 Authentication System</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Login</h3>
                <ul class="text-sm space-y-1">
                    <li>• Multi-role login</li>
                    <li>• Username & Email</li>
                    <li>• Password authentication</li>
                    <li>• Token-based session</li>
                </ul>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Register</h3>
                <ul class="text-sm space-y-1">
                    <li>• Nama lengkap</li>
                    <li>• Username unik</li>
                    <li>• Email verification</li>
                    <li>• Nomor telepon</li>
                    <li>• Password confirmation</li>
                </ul>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Logout</h3>
                <ul class="text-sm space-y-1">
                    <li>• Multi-guard logout</li>
                    <li>• Session cleanup</li>
                    <li>• Redirect to landing</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Auction Management -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">🏛️ Manajemen Lelang</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Pendataan Barang</h3>
                <ul class="text-sm space-y-1">
                    <li>• Form input barang</li>
                    <li>• Nama & deskripsi barang</li>
                    <li>• Harga awal lelang</li>
                    <li>• Tanggal berakhir</li>
                    <li>• Upload foto barang</li>
                    <li>• Status lelang (draft/aktif)</li>
                </ul>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Kontrol Lelang</h3>
                <ul class="text-sm space-y-1">
                    <li>• Buka lelang (Petugas)</li>
                    <li>• Tutup lelang (Petugas)</li>
                    <li>• Monitoring status</li>
                    <li>• Daftar semua lelang</li>
                    <li>• Detail lelang</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bidding System -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">💰 Sistem Penawaran</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Penawaran</h3>
                <ul class="text-sm space-y-1">
                    <li>• Form bid untuk masyarakat</li>
                    <li>• Validasi harga minimum</li>
                    <li>• Real-time bidding</li>
                    <li>• Increment otomatis</li>
                </ul>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Riwayat Penawaran</h3>
                <ul class="text-sm space-y-1">
                    <li>• Daftar semua bid</li>
                    <li>• Nama penawar</li>
                    <li>• Harga penawaran</li>
                    <li>• Waktu penawaran</li>
                    <li>• Sorting by highest bid</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Reporting System -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">📊 Generate Laporan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Laporan Lelang</h3>
                <ul class="text-sm space-y-1">
                    <li>• Total lelang</li>
                    <li>• Lelang aktif/selesai</li>
                    <li>• Total nilai awal</li>
                    <li>• Data per lelang</li>
                    <li>• Filter tanggal & status</li>
                </ul>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Laporan Penawaran</h3>
                <ul class="text-sm space-y-1">
                    <li>• Total penawaran</li>
                    <li>• Total nilai penawaran</li>
                    <li>• Rata-rata penawaran</li>
                    <li>• Penawaran tertinggi</li>
                    <li>• Data per penawaran</li>
                </ul>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Laporan User</h3>
                <ul class="text-sm space-y-1">
                    <li>• Total user</li>
                    <li>• User aktif lelang</li>
                    <li>• User aktif penawaran</li>
                    <li>• Data per user</li>
                    <li>• Statistik aktivitas</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- API Endpoints -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">🔗 API Endpoints</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Authentication API</h3>
                <ul class="text-sm space-y-1 font-mono">
                    <li>• POST /api/masyarakat/login</li>
                    <li>• POST /api/masyarakat/register</li>
                    <li>• POST /api/admin/login</li>
                    <li>• POST /api/petugas/login</li>
                </ul>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Lelang API</h3>
                <ul class="text-sm space-y-1 font-mono">
                    <li>• GET /api/lelang</li>
                    <li>• POST /api/lelang/{id}/buka</li>
                    <li>• POST /api/lelang/{id}/tutup</li>
                    <li>• POST /api/bid</li>
                </ul>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-2">Laporan API</h3>
                <ul class="text-sm space-y-1 font-mono">
                    <li>• GET /api/laporan/lelang</li>
                    <li>• GET /api/laporan/penawaran</li>
                    <li>• GET /api/laporan/user</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
