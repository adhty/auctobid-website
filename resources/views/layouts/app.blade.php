<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AuctoBid - Platform Lelang Online Terpercaya')</title>

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        .navbar-transition {
            transition: all 0.3s ease-in-out;
        }

        .nav-link {
            transition: all 0.2s ease-in-out;
        }

        .nav-link:hover {
            transform: translateY(-1px);
        }

        .mobile-menu {
            transition: all 0.3s ease-in-out;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-gradient-to-r from-yellow-600 to-yellow-500 text-white shadow-lg sticky top-0 z-50 navbar-transition">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="/" class="flex items-center space-x-2 text-2xl font-bold hover:text-yellow-200 transition-colors duration-200">
                    <i class="fas fa-gavel"></i>
                    <span>AuctoBid</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:block">
                <ul class="flex space-x-8 items-center">
                    <li>
                        <a href="/" class="nav-link hover:text-yellow-200 font-medium px-3 py-2 rounded-md hover:bg-yellow-600">
                            <i class="fas fa-home mr-1"></i>
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="/#contact" class="nav-link hover:text-yellow-200 font-medium px-3 py-2 rounded-md hover:bg-yellow-600">
                            <i class="fas fa-envelope mr-1"></i>
                            Contact
                        </a>
                    </li>
                    <li id="dashboardLink" class="hidden">
                        <a href="/dashboard" class="nav-link hover:text-yellow-200 font-medium px-3 py-2 rounded-md hover:bg-yellow-600">
                            <i class="fas fa-tachometer-alt mr-1"></i>
                            Dashboard
                        </a>
                    </li>
                    <li id="loginSection">
                        <a href="{{ route('login') }}" class="bg-white text-yellow-600 hover:bg-gray-100 font-semibold px-4 py-2 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                            <i class="fas fa-sign-in-alt mr-1"></i>
                            Login
                        </a>
                    </li>
                    <li id="logoutSection" class="hidden">
                        <button onclick="logout()" class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                            <i class="fas fa-sign-out-alt mr-1"></i>
                            Logout
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-white hover:text-yellow-200 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="md:hidden hidden mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 bg-yellow-600 rounded-b-lg">
                <a href="/" class="block px-3 py-2 text-white hover:bg-yellow-700 rounded-md font-medium">
                    <i class="fas fa-home mr-2"></i>Home
                </a>
                <a href="/#contact" class="block px-3 py-2 text-white hover:bg-yellow-700 rounded-md font-medium">
                    <i class="fas fa-envelope mr-2"></i>Contact
                </a>
                <a href="/dashboard" id="mobile-dashboard-link" class="hidden block px-3 py-2 text-white hover:bg-yellow-700 rounded-md font-medium">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                <a href="{{ route('login') }}" id="mobile-login-section" class="block px-3 py-2 text-white hover:bg-yellow-700 rounded-md font-medium">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
                <button onclick="logout()" id="mobile-logout-section" class="hidden w-full text-left px-3 py-2 text-white hover:bg-red-600 rounded-md font-medium">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<main class="min-h-screen">
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="bg-white border-t shadow-sm mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center space-x-2 mb-4">
                    <i class="fas fa-gavel text-yellow-600 text-2xl"></i>
                    <span class="text-2xl font-bold text-gray-800">AuctoBid</span>
                </div>
                <p class="text-gray-600 mb-4 max-w-md">
                    Platform lelang online terpercaya untuk berbagai kategori barang.
                    Temukan penawaran terbaik dan jual barang Anda dengan mudah.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-yellow-600 transition-colors duration-200">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-yellow-600 transition-colors duration-200">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-yellow-600 transition-colors duration-200">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-yellow-600 transition-colors duration-200">
                        <i class="fab fa-linkedin-in text-xl"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="/" class="text-gray-600 hover:text-yellow-600 transition-colors duration-200">Home</a></li>
                    <li><a href="/#categories" class="text-gray-600 hover:text-yellow-600 transition-colors duration-200">Kategori</a></li>
                    <li><a href="/#contact" class="text-gray-600 hover:text-yellow-600 transition-colors duration-200">Contact</a></li>
                    <li><a href="/terms" class="text-gray-600 hover:text-yellow-600 transition-colors duration-200">Syarat & Ketentuan</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Kontak</h3>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-center">
                        <i class="fas fa-map-marker-alt mr-2 text-yellow-600"></i>
                        Jakarta, Indonesia
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-phone mr-2 text-yellow-600"></i>
                        021-12345678
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope mr-2 text-yellow-600"></i>
                        support@auctobid.id
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-200 mt-8 pt-6 text-center">
            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} AuctoBid. All rights reserved. |
                <a href="/privacy" class="hover:text-yellow-600 transition-colors duration-200">Privacy Policy</a> |
                <a href="/terms" class="hover:text-yellow-600 transition-colors duration-200">Terms of Service</a>
            </p>
        </div>
    </div>
</footer>

<!-- SCRIPTS -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
            const icon = mobileMenuButton.querySelector('i');
            if (mobileMenu.classList.contains('hidden')) {
                icon.className = 'fas fa-bars text-xl';
            } else {
                icon.className = 'fas fa-times text-xl';
            }
        });
    }

    // Authentication state management
    const token = localStorage.getItem('token');
    const logoutSection = document.getElementById('logoutSection');
    const loginSection = document.getElementById('loginSection');
    const dashboardLink = document.getElementById('dashboardLink');
    const mobileLogoutSection = document.getElementById('mobile-logout-section');
    const mobileLoginSection = document.getElementById('mobile-login-section');
    const mobileDashboardLink = document.getElementById('mobile-dashboard-link');

    function updateAuthUI(isAuthenticated) {
        if (isAuthenticated) {
            // Show authenticated elements
            if (logoutSection) logoutSection.classList.remove('hidden');
            if (dashboardLink) dashboardLink.classList.remove('hidden');
            if (mobileLogoutSection) mobileLogoutSection.classList.remove('hidden');
            if (mobileDashboardLink) mobileDashboardLink.classList.remove('hidden');

            // Hide unauthenticated elements
            if (loginSection) loginSection.classList.add('hidden');
            if (mobileLoginSection) mobileLoginSection.classList.add('hidden');
        } else {
            // Show unauthenticated elements
            if (loginSection) loginSection.classList.remove('hidden');
            if (mobileLoginSection) mobileLoginSection.classList.remove('hidden');

            // Hide authenticated elements
            if (logoutSection) logoutSection.classList.add('hidden');
            if (dashboardLink) dashboardLink.classList.add('hidden');
            if (mobileLogoutSection) mobileLogoutSection.classList.add('hidden');
            if (mobileDashboardLink) mobileDashboardLink.classList.add('hidden');
        }
    }

    // Check authentication status
    updateAuthUI(!!token);

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

function logout() {
    if (confirm('Apakah Anda yakin ingin logout?')) {
        // Clear all stored data
        localStorage.removeItem('token');
        localStorage.removeItem('role');
        localStorage.removeItem('user');
        sessionStorage.clear();

        // Show success message
        const successMessage = document.createElement('div');
        successMessage.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300';
        successMessage.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Logout berhasil!';
        document.body.appendChild(successMessage);

        // Animate in
        setTimeout(() => {
            successMessage.style.transform = 'translateX(0)';
        }, 100);

        // Remove message after 3 seconds
        setTimeout(() => {
            successMessage.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (successMessage.parentNode) {
                    successMessage.remove();
                }
            }, 300);
        }, 3000);

        // Redirect after a short delay
        setTimeout(() => {
            window.location.href = '/';
        }, 1000);
    }
}

// Global error handler
window.addEventListener('error', function(e) {
    console.error('JavaScript Error:', e.error);
});

// Performance optimization: Lazy load images
if ('IntersectionObserver' in window) {
    document.addEventListener('DOMContentLoaded', function() {
        const images = document.querySelectorAll('img[data-src]');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    });
}
</script>

@stack('scripts')

</body>
</html>
