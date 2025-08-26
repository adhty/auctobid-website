@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#1a237e]">Daftar Lelang</h1>
        <a href="{{ route('lelang.create') }}" class="bg-[#d4a856] text-white px-4 py-2 rounded hover:bg-[#c49846]">
            Jual Barang
        </a>
    </div>
    
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($barangs as $barang)
            <div class="bg-white rounded-lg shadow-md overflow-hidden border">
                <div class="p-6">
                    <h2 class="text-xl font-semibold mb-2">{{ $barang->nama_barang }}</h2>
                    <p class="text-gray-600 mb-4">{{ Str::limit($barang->deskripsi, 100) }}</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <p class="text-sm text-gray-500">Harga Awal</p>
                            <p class="text-lg font-bold">Rp {{ number_format($barang->harga_awal, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Berakhir</p>
                            <p class="text-lg font-bold">{{ $barang->formatted_tanggal_akhir }}</p>
                        </div>
                    </div>
                    
                    <a href="{{ route('lelang.show', $barang->id) }}" class="block w-full text-center bg-[#1a237e] text-white py-2 rounded hover:bg-[#0a136e]">
                        Lihat Detail & Bid
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500 text-lg">Tidak ada barang yang sedang dilelang saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection