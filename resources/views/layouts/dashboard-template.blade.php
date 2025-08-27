<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - AuctoBid</title>

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }

        .nav-item {
            transition: all 0.2s ease-in-out;
        }

        .nav-item:hover {
            transform: translateX(4px);
        }

        .stats-card {
            transition: all 0.3s ease-in-out;
        }

        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Header -->
    <header class="bg-white shadow-sm border-b sticky top-0 z-50">
        <div class="flex justify-between items-center px-6 py-4">
            <!-- Logo and Title -->
            <div class="flex items-center space-x-4">
                <div class="text-2xl font-bold text-indigo-800">
                    <i class="fas fa-gavel mr-2"></i>
                    AuctoBid
                </div>
                <div class="text-sm text-gray-400">|</div>
                <div class="text-lg font-semibold text-gray-700">
                    @yield('dashboard-title', 'Dashboard')
                </div>
            </div>

            <!-- User Section -->
            <div class="flex items-center space-x-4">
                <!-- User Info -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-sm">
                        @yield('user-initial', strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)))
                    </div>
                    <div class="text-sm hidden md:block">
                        <div class="font-semibold text-gray-800">@yield('user-name', auth()->user()->name ?? 'User')</div>
                        <div class="text-gray-500">@yield('user-role', 'Role')</div>
                    </div>
                </div>

                <!-- Logout Button -->
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-all duration-200 flex items-center space-x-2 shadow-sm hover:shadow-md"
                            onclick="return confirm('Apakah Anda yakin ingin logout?')">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="hidden md:inline">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg sidebar-transition">
            <div class="p-6">
                <!-- Role Badge -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 role-badge">
                    <div class="flex items-center">
                        <div class="text-2xl mr-3">@yield('role-icon', '👤')</div>
                        <div>
                            <div class="font-semibold text-blue-800">@yield('role-name', 'User')</div>
                            <div class="text-xs text-blue-600">@yield('role-description', 'Description')</div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="space-y-1">
                    @yield('sidebar-menu')
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 bg-gray-50">
            <div class="p-6">
                <!-- Page Header -->
                <div class="mb-8">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                            <p class="text-gray-600 mt-2">@yield('page-description', 'Welcome to your dashboard')</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @yield('page-actions')
                        </div>
                    </div>
                </div>

                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6 flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6 flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('warning'))
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg mb-6 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        {{ session('warning') }}
                    </div>
                @endif

                <!-- Stats Cards -->
                @hasSection('stats-cards')
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        @yield('stats-cards')
                    </div>
                @endif

                <!-- Main Content Area -->
                <div class="space-y-6">
                    @yield('main-content')
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t shadow-sm">
        <div class="px-6 py-4">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-2 md:space-y-0">
                <div class="text-gray-500 text-sm">
                    © {{ date('Y') }} AuctoBid - Platform Lelang Online Terpercaya
                </div>
                <div class="text-gray-400 text-xs">
                    Version 1.0.0 | Built with Laravel
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Confirm logout
        function confirmLogout() {
            return confirm('Apakah Anda yakin ingin logout?');
        }

        // Auto hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('[class*="bg-green-50"], [class*="bg-red-50"], [class*="bg-yellow-50"]');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease-out';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            });
        });
    </script>

    @stack('scripts')
    @yield('scripts')

</body>
</html>
