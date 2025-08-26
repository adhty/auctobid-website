<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petugas Login - AUCTOBID</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex h-screen bg-gray-100">
    <div class="w-1/2 bg-[#d4a856] flex flex-col justify-between p-12">
        <div>
            <img src="{{ asset('logo.png') }}" class="w-20 mb-5 rounded-full">
            <h1 class="text-white text-3xl font-bold">Petugas Login</h1>
            <p class="text-yellow-100 mt-2">Panel Petugas AUCTOBID</p>
        </div>
        <div class="text-white text-sm space-y-2">
            <p>Bukan petugas?</p>
            <a href="{{ route('login') }}" class="underline block">Login sebagai User</a>
            <a href="{{ route('admin.login') }}" class="underline block">Login sebagai Admin</a>
            <a href="{{ route('landing') }}" class="underline block">← Kembali ke Landing Page</a>
        </div>
    </div>

    <div class="w-1/2 flex items-center justify-center">
        <form id="petugasLoginForm" class="w-[80%] max-w-md space-y-6">
            <h2 class="text-3xl font-bold text-[#d4a856]">Petugas Login</h2>
            
            <div>
                <label class="block text-sm font-semibold text-[#d4a856]">Username</label>
                <input type="text" name="username" required placeholder="petugas"
                    class="w-full px-4 py-2 mt-1 border rounded-md bg-yellow-50 focus:outline-none focus:ring-2 focus:ring-[#d4a856]">
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#d4a856]">Password</label>
                <input type="password" name="password" placeholder="••••••••"
                    class="w-full px-4 py-2 mt-1 border rounded-md bg-yellow-50 focus:outline-none focus:ring-2 focus:ring-[#d4a856]" required>
            </div>

            <div id="errorMessage" class="text-red-600 text-sm"></div>

            <button type="submit"
                class="w-full bg-[#d4a856] text-white font-semibold py-2 rounded-md shadow hover:bg-[#c49846] transition-colors">
                Login sebagai Petugas
            </button>

            <!-- Info Login Default -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mt-4">
                <h3 class="font-semibold text-yellow-800 mb-2">Login Default (dari Seeder):</h3>
                <p class="text-sm text-yellow-700">Username: <strong>petugas</strong></p>
                <p class="text-sm text-yellow-700">Password: <strong>petugas123</strong></p>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('petugasLoginForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const username = this.username.value;
            const password = this.password.value;
            const errorBox = document.getElementById('errorMessage');

            try {
                const response = await fetch('/api/petugas/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        username: username,
                        password: password
                    })
                });

                const result = await response.json();

                if (response.ok) {
                    localStorage.setItem('token', result.token);
                    localStorage.setItem('role', result.role);
                    localStorage.setItem('petugas_data', JSON.stringify(result.data));
                    alert('Login petugas berhasil!');
                    window.location.href = '{{ route("petugas.dashboard") }}';
                } else {
                    if (result.errors) {
                        const messages = Object.values(result.errors).flat().join('<br>');
                        errorBox.innerHTML = messages;
                    } else {
                        errorBox.innerText = result.message || 'Login gagal.';
                    }
                }
            } catch (error) {
                console.error(error);
                errorBox.innerText = 'Terjadi kesalahan saat menghubungi server.';
            }
        });
    </script>
</body>
</html>
