@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#1a237e]">Sistem Login Unified AUCTOBID</h1>
        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Login Sekarang
        </a>
    </div>
    
    <!-- Konsep Unified Login -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">🔐 Konsep Unified Login</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-3 text-green-800">✅ Yang Dilakukan:</h3>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-start">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2 mt-2"></span>
                        <span><strong>Satu halaman login</strong> untuk semua role</span>
                    </li>
                    <li class="flex items-start">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2 mt-2"></span>
                        <span><strong>Backend cek role</strong> setelah login berhasil</span>
                    </li>
                    <li class="flex items-start">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2 mt-2"></span>
                        <span><strong>Auto redirect</strong> ke dashboard sesuai role</span>
                    </li>
                    <li class="flex items-start">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2 mt-2"></span>
                        <span><strong>UI berbeda</strong> per role setelah login</span>
                    </li>
                    <li class="flex items-start">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2 mt-2"></span>
                        <span><strong>Middleware</strong> mengatur hak akses</span>
                    </li>
                </ul>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-3 text-red-800">❌ Yang Tidak Dilakukan:</h3>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-start">
                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2 mt-2"></span>
                        <span>Halaman login terpisah per role</span>
                    </li>
                    <li class="flex items-start">
                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2 mt-2"></span>
                        <span>User pilih role sebelum login</span>
                    </li>
                    <li class="flex items-start">
                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2 mt-2"></span>
                        <span>Endpoint login berbeda per role</span>
                    </li>
                    <li class="flex items-start">
                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2 mt-2"></span>
                        <span>Manual redirect ke dashboard umum</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Flow Login -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">🔄 Flow Login System</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-2xl mb-2">1️⃣</div>
                <h3 class="font-semibold mb-2">User Input</h3>
                <p class="text-sm text-gray-600">User masukkan username & password di halaman /login</p>
            </div>
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-2xl mb-2">2️⃣</div>
                <h3 class="font-semibold mb-2">Backend Check</h3>
                <p class="text-sm text-gray-600">AuthController cek di tabel admin, petugas, masyarakat</p>
            </div>
            <div class="text-center p-4 bg-yellow-50 rounded-lg">
                <div class="text-2xl mb-2">3️⃣</div>
                <h3 class="font-semibold mb-2">Role Detection</h3>
                <p class="text-sm text-gray-600">System detect role dan return data + token</p>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <div class="text-2xl mb-2">4️⃣</div>
                <h3 class="font-semibold mb-2">Auto Redirect</h3>
                <p class="text-sm text-gray-600">Frontend redirect ke dashboard sesuai role</p>
            </div>
        </div>
    </div>

    <!-- Redirect Rules -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">🎯 Aturan Redirect</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="border-l-4 border-blue-500 pl-4">
                <h3 class="font-semibold text-blue-800 mb-2">Administrator</h3>
                <div class="space-y-2 text-sm">
                    <p><strong>Role:</strong> administrator</p>
                    <p><strong>Redirect ke:</strong> /admin/dashboard</p>
                    <p><strong>Login dengan:</strong> admin / admin123</p>
                    <p><strong>Akses:</strong> Panel admin lengkap</p>
                </div>
            </div>
            <div class="border-l-4 border-yellow-500 pl-4">
                <h3 class="font-semibold text-yellow-800 mb-2">Petugas</h3>
                <div class="space-y-2 text-sm">
                    <p><strong>Role:</strong> petugas</p>
                    <p><strong>Redirect ke:</strong> /petugas/dashboard</p>
                    <p><strong>Login dengan:</strong> petugas / petugas123</p>
                    <p><strong>Akses:</strong> Panel petugas</p>
                </div>
            </div>
            <div class="border-l-4 border-green-500 pl-4">
                <h3 class="font-semibold text-green-800 mb-2">Masyarakat</h3>
                <div class="space-y-2 text-sm">
                    <p><strong>Role:</strong> masyarakat</p>
                    <p><strong>Redirect ke:</strong> /user/dashboard</p>
                    <p><strong>Login dengan:</strong> username terdaftar</p>
                    <p><strong>Akses:</strong> Dashboard user</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Technical Implementation -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">⚙️ Implementasi Teknis</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-3">Backend (AuthController)</h3>
                <div class="bg-gray-100 p-3 rounded font-mono text-sm">
                    <p class="mb-2">// Cek di 3 tabel secara berurutan</p>
                    <p class="text-blue-600">1. Admin::where('username', $username)</p>
                    <p class="text-green-600">2. Petugas::where('username', $username)</p>
                    <p class="text-purple-600">3. Masyarakat::where('username', $username)</p>
                </div>
                <p class="text-sm text-gray-600 mt-2">Return role + token jika berhasil</p>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-3">Frontend (JavaScript)</h3>
                <div class="bg-gray-100 p-3 rounded font-mono text-sm">
                    <p class="mb-2">// Redirect berdasarkan role</p>
                    <p class="text-blue-600">if (role === 'administrator')</p>
                    <p class="text-green-600">if (role === 'petugas')</p>
                    <p class="text-purple-600">if (role === 'masyarakat')</p>
                </div>
                <p class="text-sm text-gray-600 mt-2">Auto redirect ke dashboard yang sesuai</p>
            </div>
        </div>
    </div>

    <!-- API Endpoint -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-semibold text-[#1a237e] mb-4">🔗 API Endpoint</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-3">Unified Login</h3>
                <div class="bg-green-100 p-3 rounded">
                    <p class="font-mono text-green-800"><strong>POST</strong> /api/login</p>
                </div>
                <div class="mt-3 text-sm">
                    <p><strong>Body:</strong></p>
                    <div class="bg-gray-100 p-2 rounded font-mono text-xs">
                        {<br>
                        &nbsp;&nbsp;"username": "admin",<br>
                        &nbsp;&nbsp;"password": "admin123"<br>
                        }
                    </div>
                </div>
            </div>
            <div class="border rounded p-4">
                <h3 class="font-semibold text-lg mb-3">Response</h3>
                <div class="bg-blue-100 p-3 rounded">
                    <p class="font-mono text-blue-800">Success dengan role detection</p>
                </div>
                <div class="mt-3 text-sm">
                    <p><strong>Response:</strong></p>
                    <div class="bg-gray-100 p-2 rounded font-mono text-xs">
                        {<br>
                        &nbsp;&nbsp;"success": true,<br>
                        &nbsp;&nbsp;"data": {<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;"role": "administrator",<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;"token": "...",<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;"user": {...}<br>
                        &nbsp;&nbsp;}<br>
                        }
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
