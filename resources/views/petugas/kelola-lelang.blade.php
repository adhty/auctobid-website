@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-[#1a237e]">Kelola Lelang</h1>
            <p class="text-gray-600 mt-1">Buka dan tutup status lelang barang</p>
        </div>
        <a href="{{ route('petugas.dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Filter & Stats -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold">Status Lelang</h2>
            <div class="flex space-x-2">
                <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Semua</button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Dibuka</button>
                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Ditutup</button>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-2xl font-bold text-green-600">{{ $lelangDibuka ?? 0 }}</div>
                <div class="text-sm text-gray-600">Lelang Dibuka</div>
            </div>
            <div class="text-center p-4 bg-red-50 rounded-lg">
                <div class="text-2xl font-bold text-red-600">{{ $lelangDitutup ?? 0 }}</div>
                <div class="text-sm text-gray-600">Lelang Ditutup</div>
            </div>
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-2xl font-bold text-blue-600">{{ $totalLelang ?? 0 }}</div>
                <div class="text-sm text-gray-600">Total Lelang</div>
            </div>
        </div>
    </div>

    <!-- Daftar Lelang -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <h2 class="text-xl font-semibold mb-4">Daftar Barang Lelang</h2>
            
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="py-3 px-4 text-left">Nama Barang</th>
                            <th class="py-3 px-4 text-left">Harga Awal</th>
                            <th class="py-3 px-4 text-left">Tanggal Berakhir</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Penawaran</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangs ?? [] as $barang)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-3 px-4">
                                    <div>
                                        <div class="font-semibold">{{ $barang->nama_barang }}</div>
                                        <div class="text-sm text-gray-600">{{ Str::limit($barang->deskripsi, 50) }}</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold">Rp {{ number_format($barang->harga_awal, 0, ',', '.') }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="text-sm">{{ $barang->formatted_tanggal_akhir }}</div>
                                    @if($barang->tanggal_akhir < now())
                                        <div class="text-xs text-red-500">Sudah berakhir</div>
                                    @else
                                        <div class="text-xs text-green-500">Masih berlangsung</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($barang->status === 'dibuka')
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">
                                            🟢 DIBUKA
                                        </span>
                                    @else
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">
                                            🔴 DITUTUP
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="text-sm">
                                        <div class="font-semibold">{{ $barang->bids->count() }} bid</div>
                                        @if($barang->bids->count() > 0)
                                            <div class="text-xs text-gray-600">
                                                Tertinggi: Rp {{ number_format($barang->bids->max('penawaran_harga'), 0, ',', '.') }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex justify-center space-x-2">
                                        @if($barang->status === 'dibuka')
                                            <form action="{{ route('petugas.tutup-lelang', $barang->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700"
                                                        onclick="return confirm('Yakin ingin menutup lelang ini?')">
                                                    Tutup
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('petugas.buka-lelang', $barang->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700"
                                                        onclick="return confirm('Yakin ingin membuka lelang ini?')">
                                                    Buka
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('lelang.show', $barang->id) }}" 
                                           class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700">
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                        <p>Belum ada barang lelang</p>
                                        <a href="{{ route('lelang.create') }}" class="text-blue-600 hover:text-blue-800 mt-2">
                                            Tambah barang lelang →
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
