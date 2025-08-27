{{-- Template: AdminLTE-Style Dashboard --}}
@extends('layouts.dashboard-template')

@section('title', 'Petugas Dashboard')
@section('dashboard-title', 'Petugas Panel')
@section('user-color', 'blue')
@section('user-initial', 'P')
@section('user-name', 'Petugas')
@section('user-role', 'Auction Officer')
@section('role-color', 'blue')
@section('role-icon', '👨‍💼')
@section('role-name', 'Petugas')
@section('role-description', 'Auction management')
@section('page-title', 'Dashboard Petugas')
@section('page-description', 'Kelola lelang dan pendataan barang dengan efisien')

@section('sidebar-menu')
    <a href="{{ route('petugas.dashboard') }}" class="flex items-center px-4 py-2 text-blue-700 bg-blue-100 rounded-lg">
        <i class="fas fa-tachometer-alt mr-3"></i>
        Dashboard
    </a>
    <a href="{{ route('petugas.kelola-lelang') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
        <i class="fas fa-gavel mr-3"></i>
        Kelola Lelang
    </a>
    <a href="{{ route('lelang.create') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
        <i class="fas fa-plus mr-3"></i>
        Input Barang
    </a>
    <a href="{{ route('petugas.laporan') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
        <i class="fas fa-chart-bar mr-3"></i>
        Generate Laporan
    </a>
    <a href="{{ route('petugas.privilege') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
        <i class="fas fa-shield-alt mr-3"></i>
        Privilege
    </a>
@endsection

@section('page-actions')
    <a href="{{ route('petugas.kelola-lelang') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        <i class="fas fa-gavel mr-1"></i>
        Kelola Lelang
    </a>
@endsection

@section('stats-cards')
    <!-- Stats Card 1 -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-2xl font-bold">12</div>
                <div class="text-sm opacity-90">Lelang Aktif</div>
            </div>
            <div class="text-3xl opacity-80">
                <i class="fas fa-gavel"></i>
            </div>
        </div>
    </div>

    <!-- Stats Card 2 -->
    <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-2xl font-bold">8</div>
                <div class="text-sm opacity-90">Lelang Ditutup</div>
            </div>
            <div class="text-3xl opacity-80">
                <i class="fas fa-lock"></i>
            </div>
        </div>
    </div>

    <!-- Stats Card 3 -->
    <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-2xl font-bold">45</div>
                <div class="text-sm opacity-90">Total Barang</div>
            </div>
            <div class="text-3xl opacity-80">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>

    <!-- Stats Card 4 -->
    <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-2xl font-bold">320</div>
                <div class="text-sm opacity-90">Total Penawaran</div>
            </div>
            <div class="text-3xl opacity-80">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
        </div>
    </div>
@endsection

@section('main-content')
    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Kelola Lelang Card -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow border-l-4 border-blue-500">
            <div class="flex items-center mb-4">
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-gavel text-blue-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 ml-3">Kelola Lelang</h3>
            </div>
            <p class="text-gray-600 mb-4">Buka dan tutup lelang, kelola status lelang</p>
            <a href="{{ route('petugas.kelola-lelang') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors w-full justify-center">
                <span>Kelola Lelang</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <!-- Pendataan Barang Card -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center mb-4">
                <div class="bg-green-100 p-3 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 ml-3">Pendataan Barang</h3>
            </div>
            <p class="text-gray-600 mb-4">Input dan kelola data barang yang akan dilelang</p>
            <a href="{{ route('lelang.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                <span>Input Barang</span>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <!-- Generate Laporan Card -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center mb-4">
                <div class="bg-purple-100 p-3 rounded-full">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 ml-3">Generate Laporan</h3>
            </div>
            <p class="text-gray-600 mb-4">Buat laporan lelang dan aktivitas sistem</p>
            <a href="{{ route('petugas.laporan') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                <span>Buat Laporan</span>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

    </div>

    <!-- Petugas Overview -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Petugas Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Tugas Utama Petugas</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center"><i class="fas fa-check text-blue-500 mr-2"></i> Pendataan barang lelang</li>
                    <li class="flex items-center"><i class="fas fa-check text-blue-500 mr-2"></i> Membuka dan menutup lelang</li>
                    <li class="flex items-center"><i class="fas fa-check text-blue-500 mr-2"></i> Generate laporan</li>
                    <li class="flex items-center"><i class="fas fa-times text-red-500 mr-2"></i> Registrasi user</li>
                    <li class="flex items-center"><i class="fas fa-times text-red-500 mr-2"></i> Melakukan penawaran</li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Aktivitas Terbaru</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                        <span>Lelang dibuka</span>
                        <span class="text-gray-500">10 min ago</span>
                    </div>
                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                        <span>Barang baru ditambahkan</span>
                        <span class="text-gray-500">30 min ago</span>
                    </div>
                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                        <span>Laporan generated</span>
                        <span class="text-gray-500">2 hours ago</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
