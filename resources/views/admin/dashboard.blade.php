{{-- Template: AdminLTE-Style Dashboard --}}
@extends('layouts.dashboard-template')

@section('title', 'Admin Dashboard')
@section('dashboard-title', 'Administrator Panel')
@section('user-color', 'red')
@section('user-initial', 'A')
@section('user-name', 'Administrator')
@section('user-role', 'System Admin')
@section('role-color', 'red')
@section('role-icon', '👑')
@section('role-name', 'Administrator')
@section('role-description', 'Full system control')
@section('page-title', 'Dashboard Administrator')
@section('page-description', 'Kelola seluruh sistem AUCTOBID dengan akses penuh')

@section('sidebar-menu')
    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-red-700 bg-red-100 rounded-lg">
        <i class="fas fa-tachometer-alt mr-3"></i>
        Dashboard
    </a>
    <a href="{{ route('admin.features') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
        <i class="fas fa-cogs mr-3"></i>
        Fitur Sistem
    </a>
    <a href="{{ route('admin.setup') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
        <i class="fas fa-tools mr-3"></i>
        Setup Sistem
    </a>
    <a href="{{ route('admin.privilege') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
        <i class="fas fa-shield-alt mr-3"></i>
        Privilege
    </a>
    <a href="{{ route('lelang.create') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
        <i class="fas fa-plus mr-3"></i>
        Input Barang
    </a>
@endsection

@section('page-actions')
    <a href="{{ route('admin.setup') }}" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
        <i class="fas fa-tools mr-1"></i>
        Setup
    </a>
@endsection

@section('stats-cards')
    <!-- Stats Card 1 -->
    <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-2xl font-bold">150</div>
                <div class="text-sm opacity-90">Total Users</div>
            </div>
            <div class="text-3xl opacity-80">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Stats Card 2 -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-2xl font-bold">25</div>
                <div class="text-sm opacity-90">Active Auctions</div>
            </div>
            <div class="text-3xl opacity-80">
                <i class="fas fa-gavel"></i>
            </div>
        </div>
    </div>

    <!-- Stats Card 3 -->
    <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-2xl font-bold">1,250</div>
                <div class="text-sm opacity-90">Total Bids</div>
            </div>
            <div class="text-3xl opacity-80">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
        </div>
    </div>

    <!-- Stats Card 4 -->
    <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-2xl font-bold">Rp 2.5M</div>
                <div class="text-sm opacity-90">Total Revenue</div>
            </div>
            <div class="text-3xl opacity-80">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>
    </div>
@endsection

@section('main-content')
    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Privilege Management Card -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow border-l-4 border-red-500">
            <div class="flex items-center mb-4">
                <div class="bg-red-100 p-3 rounded-full">
                    <i class="fas fa-shield-alt text-red-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 ml-3">Privilege Management</h3>
            </div>
            <p class="text-gray-600 mb-4">Kelola hak akses dan privilege untuk setiap role dalam sistem</p>
            <a href="{{ route('admin.privilege') }}" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors w-full justify-center">
                <span>Lihat Privilege</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <!-- User Management Card -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow border-l-4 border-green-500">
            <div class="flex items-center mb-4">
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-users text-green-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 ml-3">User Management</h3>
            </div>
            <p class="text-gray-600 mb-4">Kelola pengguna, petugas, dan administrator sistem</p>
            <a href="#" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors w-full justify-center">
                <span>Kelola User</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <!-- System Setup Card -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow border-l-4 border-purple-500">
            <div class="flex items-center mb-4">
                <div class="bg-purple-100 p-3 rounded-full">
                    <i class="fas fa-tools text-purple-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 ml-3">System Setup</h3>
            </div>
            <p class="text-gray-600 mb-4">Konfigurasi dan setup sistem AUCTOBID</p>
            <a href="{{ route('admin.setup') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors w-full justify-center">
                <span>Setup Sistem</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    <!-- System Overview -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">System Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Administrator Capabilities</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Full system access</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> User management</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Privilege management</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> System configuration</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Generate reports</li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Recent Activity</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                        <span>New user registered</span>
                        <span class="text-gray-500">2 min ago</span>
                    </div>
                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                        <span>Auction created</span>
                        <span class="text-gray-500">5 min ago</span>
                    </div>
                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                        <span>System backup completed</span>
                        <span class="text-gray-500">1 hour ago</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
