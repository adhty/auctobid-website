<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - AUCTOBID</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex h-screen bg-gray-100">
    <div class="w-1/2 bg-[#1a237e] flex flex-col justify-between p-12">
        <div>
            <img src="{{ asset('logo.png') }}" class="w-20 mb-5 rounded-full">
            <h1 class="text-white text-3xl font-bold">Admin Login</h1>
            <p class="text-blue-200 mt-2">Panel Administrator AUCTOBID</p>
        </div>
        <div class="text-white text-sm space-y-2">
            <p>Bukan admin?</p>
            <a href="{{ route('login') }}" class="underline block">Login sebagai User</a>
            <a href="{{ route('landing') }}" class="underline block">← Kembali ke Landing Page</a>
        </div>
    </div>

    <div class="w-1/2 flex items-center justify-center">
        <form id="adminLoginForm" class="w-[80%] max-w-md space-y-6">
            <h2 class="text-3xl font-bold text-[#1a237e]">Admin Login</h2>
            
            <div>
                <label class="block text-sm font-semibold text-[#1a237e]">Username</label>
                <input type="text" name="username" required placeholder="admin"
                    class="w-full px-4 py-2 mt-1 border rounded-md bg-blue-50 focus:outline-none focus:ring-2 focus:ring-[#1a237e]">
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#1a237e]">Password</label>
                <input type="password" name="password" placeholder="••••••••"
                    class="w-full px-4 py-2 mt-1 border rounded-md bg-blue-50 focus:outline-none focus:ring-2 focus:ring-[#1a237e]" required>
            </div>

            <div id="errorMessage" class="text-red-600 text-sm"></div>

            <button type="submit"
                class="w-full bg-[#1a237e] text-white font-semibold py-2 rounded-md shadow hover:bg-[#0a136e] transition-colors">
                Login sebagai Admin
            </button>

            <!-- Info Login Default -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-4">
                <h3 class="font-semibold text-blue-800 mb-2">Login Default:</h3>
                <p class="text-sm text-blue-700">Username: <strong>admin</strong></p>
                <p class="text-sm text-blue-700">Password: <strong>admin123</strong></p>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('adminLoginForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const username = this.username.value;
            const password = this.password.value;
            const errorBox = document.getElementById('errorMessage');

            try {
                const response = await fetch('/api/admin/login', {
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
                    localStorage.setItem('token', result.data.token);
                    localStorage.setItem('role', result.data.role);
                    localStorage.setItem('admin_data', JSON.stringify(result.data.admin));
                    alert('Login admin berhasil!');
                    window.location.href = '{{ route("admin.dashboard") }}';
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
