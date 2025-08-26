@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-3xl font-bold text-[#1a237e] mb-4">Lelang Tanah</h1>
    <p>Daftar lelang tanah akan muncul di sini.</p>
    <div class="mt-6">
        <a href="{{ route('lelang.index') }}" class="bg-[#1a237e] text-white px-4 py-2 rounded hover:bg-[#0a136e]">
            Lihat Semua Lelang
        </a>
    </div>
</div>
@endsection
