<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', 'Dashboard') - AuctoBid</title>
    <meta charset="utf-8" />
    <meta name="description" content="AuctoBid - Platform Lelang Online Terpercaya" />
    <meta name="keywords" content="lelang, auction, online, terpercaya" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="AuctoBid Dashboard" />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:site_name" content="AuctoBid" />
    <link rel="canonical" href="{{ url('/') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />

    <!-- Metronic CSS - Using CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Metronic Theme CSS -->
    <style>
        :root {
            --kt-primary: #009ef7;
            --kt-success: #50cd89;
            --kt-info: #7239ea;
            --kt-warning: #ffc700;
            --kt-danger: #f1416c;
            --kt-dark: #181c32;
            --kt-gray-100: #f5f8fa;
            --kt-gray-200: #eff2f5;
            --kt-gray-300: #e4e6ea;
            --kt-gray-400: #b5b5c3;
            --kt-gray-500: #a1a5b7;
            --kt-gray-600: #7e8299;
            --kt-gray-700: #5e6278;
            --kt-gray-800: #3f4254;
            --kt-gray-900: #181c32;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--kt-gray-100);
        }

        .app-header {
            background: #fff;
            border-bottom: 1px solid var(--kt-gray-200);
            height: 70px;
        }

        .app-sidebar {
            background: var(--kt-dark);
            width: 250px;
            min-height: 100vh;
        }

        .app-sidebar-logo {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .menu {
            padding: 1rem;
        }

        .menu-item {
            margin-bottom: 0.25rem;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }

        .menu-link:hover, .menu-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        .menu-icon {
            margin-right: 0.75rem;
            width: 20px;
        }

        .card-flush {
            border: none;
            box-shadow: 0 0.1rem 1rem 0.25rem rgba(0,0,0,0.05);
        }

        .symbol {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .symbol-35px {
            width: 35px;
            height: 35px;
        }

        .symbol-50px {
            width: 50px;
            height: 50px;
        }

        .symbol-label {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .bg-primary { background-color: var(--kt-primary) !important; }
        .bg-success { background-color: var(--kt-success) !important; }
        .bg-info { background-color: var(--kt-info) !important; }
        .bg-warning { background-color: var(--kt-warning) !important; }
        .bg-danger { background-color: var(--kt-danger) !important; }

        .text-inverse-primary { color: #fff !important; }

        .timeline-label .timeline-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .timeline-label .timeline-label {
            min-width: 60px;
            font-size: 0.75rem;
        }

        .timeline-badge {
            margin: 0 1rem;
        }

        .app-main {
            flex: 1;
            padding: 0;
        }

        .app-toolbar {
            background: #fff;
            border-bottom: 1px solid var(--kt-gray-200);
            padding: 1.5rem 0;
        }

        .app-content {
            padding: 2rem 0;
        }

        .app-footer {
            background: #fff;
            border-top: 1px solid var(--kt-gray-200);
            padding: 1rem 0;
        }

        .breadcrumb {
            background: none;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-item {
            color: var(--kt-gray-500);
        }

        .bullet {
            display: inline-block;
            border-radius: 50%;
        }

        .fs-2hx { font-size: 2.5rem !important; }
        .fs-2x { font-size: 1.75rem !important; }
        .fs-6 { font-size: 1rem !important; }
        .fs-7 { font-size: 0.875rem !important; }
        .fs-8 { font-size: 0.75rem !important; }

        .fw-bold { font-weight: 600 !important; }
        .fw-semibold { font-weight: 500 !important; }

        .h-md-50 { height: 200px; }

        @media (min-width: 992px) {
            .d-lg-none { display: none !important; }
            .d-lg-block { display: block !important; }
        }
    </style>
    
    @yield('styles')
</head>

<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">
    
    <!-- App -->
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <!-- Page -->
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            
            <!-- Header -->
            <div id="kt_app_header" class="app-header">
                <!-- Header container -->
                <div class="app-container container-fluid d-flex align-items-stretch justify-content-between" id="kt_app_header_container">
                    
                    <!-- Sidebar mobile toggle -->
                    <div class="d-flex align-items-center d-lg-none ms-n3 me-1 me-md-2" title="Show sidebar menu">
                        <div class="btn btn-icon btn-active-color-primary w-35px h-35px" id="kt_app_sidebar_mobile_toggle">
                            <i class="fas fa-bars"></i>
                        </div>
                    </div>
                    
                    <!-- Mobile logo -->
                    <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
                        <a href="{{ route('dashboard') }}" class="d-lg-none">
                            <img alt="Logo" src="{{ asset('logo.png') }}" class="h-30px" />
                        </a>
                    </div>
                    
                    <!-- Header wrapper -->
                    <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1" id="kt_app_header_wrapper">
                        
                        <!-- Menu wrapper -->
                        <div class="app-header-menu app-header-mobile-drawer align-items-stretch" data-kt-drawer="true" data-kt-drawer-name="app-header-menu" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="end" data-kt-drawer-toggle="#kt_app_header_menu_toggle" data-kt-swapper="true" data-kt-swapper-mode="{default: 'append', lg: 'prepend'}" data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_wrapper'}">
                            <!-- Menu -->
                            <div class="menu menu-rounded menu-column menu-lg-row my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0" id="kt_app_header_menu" data-kt-menu="true">
                                @yield('header-menu')
                            </div>
                        </div>
                        
                        <!-- Navbar -->
                        <div class="app-navbar flex-shrink-0">
                            
                            <!-- User menu -->
                            <div class="app-navbar-item ms-1 ms-md-4" id="kt_header_user_menu_toggle">
                                <!-- Menu toggle -->
                                <div class="cursor-pointer symbol symbol-35px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
                                    <div class="symbol-label bg-primary text-inverse-primary fw-bold">
                                        @yield('user-initial', 'U')
                                    </div>
                                </div>
                                
                                <!-- User account menu -->
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
                                    <!-- Menu item -->
                                    <div class="menu-item px-3">
                                        <div class="menu-content d-flex align-items-center px-3">
                                            <!-- Avatar -->
                                            <div class="symbol symbol-50px me-5">
                                                <div class="symbol-label bg-primary text-inverse-primary fw-bold">
                                                    @yield('user-initial', 'U')
                                                </div>
                                            </div>
                                            <!-- Username -->
                                            <div class="d-flex flex-column">
                                                <div class="fw-bold d-flex align-items-center fs-5">
                                                    @yield('user-name', 'User')
                                                </div>
                                                <a href="#" class="fw-semibold text-muted text-hover-primary fs-7">
                                                    @yield('user-role', 'Role')
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Menu separator -->
                                    <div class="separator my-2"></div>
                                    
                                    <!-- Menu item -->
                                    <div class="menu-item px-5">
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger w-100">
                                                <i class="fas fa-sign-out-alt me-2"></i>
                                                Sign Out
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Wrapper -->
            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                
                <!-- Sidebar -->
                <div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
                    
                    <!-- Logo -->
                    <div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
                        <a href="{{ route('dashboard') }}">
                            <img alt="Logo" src="{{ asset('logo.png') }}" class="h-25px app-sidebar-logo-default" />
                            <img alt="Logo" src="{{ asset('logo.png') }}" class="h-20px app-sidebar-logo-minimize" />
                        </a>
                        
                        <div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary h-30px w-30px position-absolute top-50 start-100 translate-middle rotate" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
                            <i class="fas fa-chevron-left"></i>
                        </div>
                    </div>
                    
                    <!-- Sidebar menu -->
                    <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
                        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
                            <div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
                                <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
                                    @yield('sidebar-menu')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Main -->
                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                    
                    <!-- Content wrapper -->
                    <div class="d-flex flex-column flex-column-fluid">
                        
                        <!-- Toolbar -->
                        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                                <!-- Page title -->
                                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                                        @yield('page-title', 'Dashboard')
                                    </h1>
                                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                                        @yield('breadcrumb')
                                    </ul>
                                </div>
                                
                                <!-- Actions -->
                                <div class="d-flex align-items-center gap-2 gap-lg-3">
                                    @yield('page-actions')
                                </div>
                            </div>
                        </div>
                        
                        <!-- Content -->
                        <div id="kt_app_content" class="app-content flex-column-fluid">
                            <div id="kt_app_content_container" class="app-container container-xxl">
                                @yield('content')
                            </div>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div id="kt_app_footer" class="app-footer">
                        <div class="app-container container-fluid d-flex flex-column flex-md-row flex-center flex-md-stack py-3">
                            <div class="text-dark order-2 order-md-1">
                                <span class="text-muted fw-semibold me-1">2025©</span>
                                <a href="{{ url('/') }}" target="_blank" class="text-gray-800 text-hover-primary">AuctoBid</a>
                                <span class="text-muted fw-semibold me-1"> - Platform Lelang Online Terpercaya</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap & jQuery JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- Custom Metronic-style JS -->
    <script>
        // Sidebar toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('kt_app_sidebar_mobile_toggle');
            const sidebar = document.getElementById('kt_app_sidebar');

            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('d-none');
                });
            }

            // User menu dropdown
            const userMenuToggle = document.getElementById('kt_header_user_menu_toggle');
            if (userMenuToggle) {
                userMenuToggle.addEventListener('click', function() {
                    const dropdown = this.querySelector('[data-kt-menu="true"]');
                    if (dropdown) {
                        dropdown.classList.toggle('show');
                    }
                });
            }

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                const userMenu = document.getElementById('kt_header_user_menu_toggle');
                if (userMenu && !userMenu.contains(e.target)) {
                    const dropdown = userMenu.querySelector('[data-kt-menu="true"]');
                    if (dropdown) {
                        dropdown.classList.remove('show');
                    }
                }
            });
        });
    </script>
    
    @yield('scripts')
    
</body>
</html>
