{{-- Metronic Admin Dashboard --}}
@extends('layouts.metronic-dashboard')

@section('title', 'Admin Dashboard')
@section('user-initial', 'A')
@section('user-name', 'Administrator')
@section('user-role', 'System Admin')
@section('page-title', 'Dashboard Administrator')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">Dashboard</li>
    <li class="breadcrumb-item">
        <span class="bullet bg-gray-400 w-5px h-2px"></span>
    </li>
    <li class="breadcrumb-item text-muted">Administrator</li>
@endsection

@section('sidebar-menu')
    <!-- Dashboard -->
    <div class="menu-item">
        <a class="menu-link active" href="{{ route('admin.dashboard') }}">
            <span class="menu-icon">
                <i class="ki-duotone ki-element-11 fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                </i>
            </span>
            <span class="menu-title">Dashboard</span>
        </a>
    </div>

    <!-- Fitur Sistem -->
    <div class="menu-item">
        <a class="menu-link" href="{{ route('admin.features') }}">
            <span class="menu-icon">
                <i class="ki-duotone ki-setting-2 fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </span>
            <span class="menu-title">Fitur Sistem</span>
        </a>
    </div>

    <!-- Setup Sistem -->
    <div class="menu-item">
        <a class="menu-link" href="{{ route('admin.setup') }}">
            <span class="menu-icon">
                <i class="ki-duotone ki-wrench fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </span>
            <span class="menu-title">Setup Sistem</span>
        </a>
    </div>

    <!-- Privilege -->
    <div class="menu-item">
        <a class="menu-link" href="{{ route('admin.privilege') }}">
            <span class="menu-icon">
                <i class="ki-duotone ki-shield-tick fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </span>
            <span class="menu-title">Privilege</span>
        </a>
    </div>

    <!-- Input Barang -->
    <div class="menu-item">
        <a class="menu-link" href="{{ route('lelang.create') }}">
            <span class="menu-icon">
                <i class="ki-duotone ki-plus fs-2"></i>
            </span>
            <span class="menu-title">Input Barang</span>
        </a>
    </div>
@endsection

@section('page-actions')
    <a href="{{ route('admin.setup') }}" class="btn btn-sm fw-bold btn-primary">
        <i class="ki-duotone ki-wrench fs-2">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>
        Setup
    </a>
@endsection

@section('content')
    <!-- Stats Row -->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <!-- Total Users -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #F1416C;background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">150</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Total Users</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>43 Today</span>
                            <span>+18%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 76%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Auctions -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #7239EA;background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">25</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Active Auctions</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>5 New</span>
                            <span>+12%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 65%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Bids -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #17C653;background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">1,250</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Total Bids</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>89 Today</span>
                            <span>+24%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 84%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #FFC700;background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">2.5M</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Total Revenue</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>Rp 125K Today</span>
                            <span>+8%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 58%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Row -->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <!-- Privilege Management -->
        <div class="col-xl-4">
            <div class="card card-flush h-xl-100">
                <div class="card-header rounded bgi-no-repeat bgi-size-cover bgi-position-y-top bgi-position-x-center align-items-start h-250px" style="background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/svg/shapes/top-green.png')" data-bs-theme="light">
                    <h3 class="card-title align-items-start flex-column text-white pt-15">
                        <span class="fw-bold fs-2x mb-3">Privilege Management</span>
                        <div class="fs-4 text-white">
                            <span class="opacity-75">Kelola hak akses dan privilege untuk setiap role dalam sistem</span>
                        </div>
                    </h3>
                </div>
                <div class="card-body d-flex justify-content-between flex-column px-0 pb-0">
                    <div class="mb-7 px-9">
                        <div class="d-flex align-items-center mb-6">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">Administrator</span>
                            <div class="progress h-6px w-100 bg-light-success">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">100%</span>
                        </div>
                        <div class="d-flex align-items-center mb-6">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">Petugas</span>
                            <div class="progress h-6px w-100 bg-light-warning">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">75%</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">User</span>
                            <div class="progress h-6px w-100 bg-light-primary">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">50%</span>
                        </div>
                    </div>
                    <div class="m-0">
                        <a href="{{ route('admin.privilege') }}" class="btn btn-primary w-100 py-3">Lihat Privilege</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Setup -->
        <div class="col-xl-4">
            <div class="card card-flush h-xl-100">
                <div class="card-header rounded bgi-no-repeat bgi-size-cover bgi-position-y-top bgi-position-x-center align-items-start h-250px" style="background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/svg/shapes/top-red.png')" data-bs-theme="light">
                    <h3 class="card-title align-items-start flex-column text-white pt-15">
                        <span class="fw-bold fs-2x mb-3">System Setup</span>
                        <div class="fs-4 text-white">
                            <span class="opacity-75">Konfigurasi dan setup sistem AUCTOBID</span>
                        </div>
                    </h3>
                </div>
                <div class="card-body d-flex justify-content-between flex-column px-0 pb-0">
                    <div class="mb-7 px-9">
                        <div class="d-flex align-items-center mb-6">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">Database</span>
                            <div class="progress h-6px w-100 bg-light-success">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">OK</span>
                        </div>
                        <div class="d-flex align-items-center mb-6">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">Storage</span>
                            <div class="progress h-6px w-100 bg-light-warning">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">85%</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">Cache</span>
                            <div class="progress h-6px w-100 bg-light-success">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 95%" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">95%</span>
                        </div>
                    </div>
                    <div class="m-0">
                        <a href="{{ route('admin.setup') }}" class="btn btn-danger w-100 py-3">Setup Sistem</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-xl-4">
            <div class="card card-flush h-xl-100">
                <div class="card-header pt-7">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">Recent Activity</span>
                        <span class="text-gray-400 mt-1 fw-semibold fs-6">Latest system activities</span>
                    </h3>
                </div>
                <div class="card-body pt-5">
                    <div class="timeline-label">
                        <div class="timeline-item">
                            <div class="timeline-label fw-bold text-gray-800 fs-6">2 min</div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-success fs-1"></i>
                            </div>
                            <div class="timeline-content d-flex">
                                <span class="fw-bold text-gray-800 ps-3">New user registered</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-label fw-bold text-gray-800 fs-6">5 min</div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-warning fs-1"></i>
                            </div>
                            <div class="timeline-content d-flex">
                                <span class="fw-bold text-gray-800 ps-3">Auction created</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-label fw-bold text-gray-800 fs-6">1 hour</div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-primary fs-1"></i>
                            </div>
                            <div class="timeline-content d-flex">
                                <span class="fw-bold text-gray-800 ps-3">System backup completed</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
