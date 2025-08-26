<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AuctoBid</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-[#d4a856] to-[#b8941f] min-h-screen flex">
    
    <!-- Left Side - Info -->
    <div class="w-1/2 flex items-center justify-center text-white p-8">
        <div class="text-center">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="w-32 h-32 mb-6 rounded-full shadow-lg mx-auto">
            <h1 class="text-4xl font-bold mb-4">AuctoBid</h1>
            <p class="text-lg mb-6">Platform Lelang Online Terpercaya</p>
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 text-left">
                <h3 class="font-semibold mb-3">🔐 Unified Login System</h3>
                <p class="text-sm mb-4">Satu halaman login untuk semua role:</p>
                <ul class="text-sm space-y-1">
                    <li>👑 <strong>Administrator</strong> - Kelola sistem</li>
                    <li>👨‍💼 <strong>Petugas</strong> - Kelola lelang</li>
                    <li>👥 <strong>Masyarakat</strong> - Ikut lelang</li>
                </ul>
            </div>
            <a href="{{ route('landing') }}" class="underline block mt-4">← Kembali ke Landing Page</a>
        </div>
    </div>

    <!-- Right Side - Login Form -->
    <div class="w-1/2 flex items-center justify-center">
        <form action="{{ route('web.login') }}" method="POST" class="w-[80%] max-w-md space-y-6 bg-white p-8 rounded-xl shadow-2xl">
            @csrf
            <h2 class="text-3xl font-bold text-[#743f00]">Login</h2>
            <p class="text-sm text-gray-600 mb-4">Masuk untuk semua role: Admin, Petugas, atau Masyarakat</p>

            <!-- Error Messages -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                <label class="block text-sm font-semibold text-[#743f00]">Username</label>
                <input type="text" name="username" required 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#d4a856]"
                       placeholder="Masukkan username Anda" value="{{ old('username') }}">
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#743f00]">Password</label>
                <input type="password" name="password" required 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#d4a856]"
                       placeholder="Masukkan password Anda">
            </div>

            <button type="submit" 
                    class="w-full bg-[#d4a856] text-white py-2 rounded-lg hover:bg-[#b8941f] transition-colors font-semibold">
                Login
            </button>

            <!-- Demo Accounts -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-gray-700 mb-2">🧪 Demo Accounts:</h4>
                <div class="text-xs text-gray-600 space-y-1">
                    <p><strong>Admin:</strong> username: admin, password: admin123</p>
                    <p><strong>Petugas:</strong> username: petugas, password: petugas123</p>
                    <p><strong>Masyarakat:</strong> Daftar akun baru atau gunakan akun yang sudah ada</p>
                </div>
            </div>

            <!-- Register Link -->
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-[#d4a856] hover:underline font-semibold">
                        Daftar sebagai Masyarakat
                    </a>
                </p>
            </div>
        </form>
    </div>

</body>
</html>
