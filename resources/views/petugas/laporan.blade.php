@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-[#1a237e]">Generate Laporan</h1>
            <p class="text-gray-600 mt-1">Laporan aktivitas lelang dan penawaran</p>
        </div>
        <a href="{{ route('petugas.dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-2xl font-bold">{{ $totalLelang }}</div>
                    <div class="text-sm opacity-90">Total Lelang</div>
                </div>
                <div class="text-3xl opacity-80">📊</div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-2xl font-bold">{{ $lelangAktif }}</div>
                    <div class="text-sm opacity-90">Lelang Aktif</div>
                </div>
                <div class="text-3xl opacity-80">🟢</div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-2xl font-bold">{{ $lelangSelesai }}</div>
                    <div class="text-sm opacity-90">Lelang Selesai</div>
                </div>
                <div class="text-3xl opacity-80">🔴</div>
            </div>
        </div>
    </div>

    <!-- Filter & Export -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold">Filter Laporan</h2>
            <div class="flex space-x-2">
                <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export Excel
                </button>
                <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    Export PDF
                </button>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                <input type="date" class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                <input type="date" class="w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">Semua Status</option>
                    <option value="dibuka">Dibuka</option>
                    <option value="ditutup">Ditutup</option>
                </select>
            </div>
            <div class="flex items-end">
                <button class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Laporan Detail -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <h2 class="text-xl font-semibold mb-4">Laporan Detail Lelang</h2>
            
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="py-3 px-4 text-left">No</th>
                            <th class="py-3 px-4 text-left">Nama Barang</th>
                            <th class="py-3 px-4 text-left">Harga Awal</th>
                            <th class="py-3 px-4 text-left">Tanggal Mulai</th>
                            <th class="py-3 px-4 text-left">Tanggal Berakhir</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Total Bid</th>
                            <th class="py-3 px-4 text-left">Bid Tertinggi</th>
                            <th class="py-3 px-4 text-left">Pemenang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangs as $index => $barang)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-3 px-4">{{ $index + 1 }}</td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold">{{ $barang->nama_barang }}</div>
                                    <div class="text-sm text-gray-600">{{ Str::limit($barang->deskripsi, 30) }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold">Rp {{ number_format($barang->harga_awal, 0, ',', '.') }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="text-sm">{{ $barang->formatted_tanggal_daftar }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="text-sm">{{ $barang->formatted_tanggal_akhir }}</div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($barang->status === 'dibuka')
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">
                                            DIBUKA
                                        </span>
                                    @else
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">
                                            DITUTUP
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="font-semibold">{{ $barang->bids->count() }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    @if($barang->bids->count() > 0)
                                        <div class="font-semibold text-green-600">
                                            Rp {{ number_format($barang->bids->max('penawaran_harga'), 0, ',', '.') }}
                                        </div>
                                    @else
                                        <div class="text-gray-500">-</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    @php
                                        $winningBid = $barang->bids->sortByDesc('penawaran_harga')->first();
                                    @endphp
                                    @if($winningBid && $barang->status === 'ditutup')
                                        <div class="text-sm">
                                            <div class="font-semibold">{{ $winningBid->masyarakat->nama_lengkap ?? 'N/A' }}</div>
                                            <div class="text-gray-600">{{ $winningBid->masyarakat->username ?? 'N/A' }}</div>
                                        </div>
                                    @else
                                        <div class="text-gray-500">-</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                        <p>Belum ada data lelang</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold mb-4">Ringkasan Statistik</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-blue-50 p-4 rounded-lg">
                <div class="text-2xl font-bold text-blue-600">
                    {{ $barangs->sum(function($barang) { return $barang->bids->count(); }) }}
                </div>
                <div class="text-sm text-gray-600">Total Penawaran</div>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <div class="text-2xl font-bold text-green-600">
                    Rp {{ number_format($barangs->sum('harga_awal'), 0, ',', '.') }}
                </div>
                <div class="text-sm text-gray-600">Total Nilai Awal</div>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg">
                <div class="text-2xl font-bold text-yellow-600">
                    Rp {{ number_format($barangs->sum(function($barang) { return $barang->bids->max('penawaran_harga') ?? 0; }), 0, ',', '.') }}
                </div>
                <div class="text-sm text-gray-600">Total Nilai Tertinggi</div>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg">
                <div class="text-2xl font-bold text-purple-600">
                    {{ $barangs->filter(function($barang) { return $barang->bids->count() > 0; })->count() }}
                </div>
                <div class="text-sm text-gray-600">Lelang dengan Penawaran</div>
            </div>
        </div>
    </div>
</div>
@endsection
