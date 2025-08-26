@extends('layouts.app')

@section('content')
<div class="p-8">
    <a href="{{ route('lelang.index') }}" class="text-[#1a237e] hover:text-[#0a136e] mb-4 inline-block">
        ← Kembali ke Daftar Lelang
    </a>
    
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
    
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="p-6">
            <h1 class="text-3xl font-bold text-[#1a237e] mb-2">{{ $barang->nama_barang }}</h1>
            <p class="text-gray-600 mb-6">{{ $barang->deskripsi }}</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="border rounded p-4">
                    <p class="text-sm text-gray-500">Harga Awal</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($barang->harga_awal, 0, ',', '.') }}</p>
                </div>
                
                <div class="border rounded p-4">
                    <p class="text-sm text-gray-500">Tanggal Mulai</p>
                    <p class="text-2xl font-bold">{{ $barang->formatted_tanggal_daftar }}</p>
                </div>
                
                <div class="border rounded p-4">
                    <p class="text-sm text-gray-500">Tanggal Berakhir</p>
                    <p class="text-2xl font-bold">{{ $barang->formatted_tanggal_akhir }}</p>
                </div>
            </div>
            
            @if($barang->status === 'dibuka')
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

                <div class="border rounded p-4 mb-6">
                    <h2 class="text-xl font-bold mb-4">Ajukan Penawaran</h2>

                    @php
                        $highestBid = $barang->bids->max('penawaran_harga');
                        $minBid = $highestBid ? $highestBid + 1 : $barang->harga_awal + 1;
                        $currentPrice = $highestBid ? $highestBid : $barang->harga_awal;
                    @endphp

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="font-semibold text-blue-800">Informasi Penawaran</h3>
                        </div>
                        <div class="text-sm text-blue-700">
                            <p><strong>Harga Saat Ini:</strong> Rp {{ number_format($currentPrice, 0, ',', '.') }}</p>
                            <p><strong>Penawaran Minimal:</strong> Rp {{ number_format($minBid, 0, ',', '.') }}</p>
                            <p class="mt-2 text-blue-600">💡 <em>Anda bebas memasukkan harga berapa saja asalkan lebih tinggi dari harga saat ini</em></p>
                        </div>
                    </div>
                    
                    <form action="{{ route('bid.store', $barang->id) }}" method="POST">
                        @csrf
                        <div class="flex items-center">
                            <div class="mr-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="penawaran_harga">
                                    Masukkan Penawaran Anda (Rp)
                                </label>
                                <input type="number" name="penawaran_harga" id="penawaran_harga"
                                       min="{{ $minBid }}" step="1"
                                       class="shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline w-full"
                                       placeholder="Contoh: {{ number_format($minBid + 50000, 0, ',', '.') }}"
                                       required>
                            </div>
                            <div class="self-end">
                                <button type="submit" class="bg-[#1a237e] hover:bg-[#0a136e] text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Bid Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            @else
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    Lelang sudah ditutup.
                </div>
            @endif
            
            <div class="border rounded p-4">
                <h2 class="text-xl font-bold mb-4">Riwayat Penawaran</h2>
                
                @if($barang->bids->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="py-2 px-4 text-left">Penawar</th>
                                    <th class="py-2 px-4 text-left">Harga Penawaran</th>
                                    <th class="py-2 px-4 text-left">Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barang->bids->sortByDesc('penawaran_harga') as $bid)
                                    <tr class="border-b">
                                        <td class="py-2 px-4">{{ $bid->masyarakat->nama_lengkap }}</td>
                                        <td class="py-2 px-4 font-bold">{{ $bid->formatted_penawaran_harga }}</td>
                                        <td class="py-2 px-4">{{ $bid->formatted_created_at }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500">Belum ada penawaran untuk barang ini.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection