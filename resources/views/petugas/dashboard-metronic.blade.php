{{-- Metronic Petugas Dashboard --}}
@extends('layouts.metronic-dashboard')

@section('title', 'Petugas Dashboard')
@section('user-initial', 'P')
@section('user-name', 'Petugas')
@section('user-role', 'Auction Officer')
@section('page-title', 'Dashboard Petugas')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">Dashboard</li>
    <li class="breadcrumb-item">
        <span class="bullet bg-gray-400 w-5px h-2px"></span>
    </li>
    <li class="breadcrumb-item text-muted">Petugas</li>
@endsection

@section('sidebar-menu')
    <!-- Dashboard -->
    <div class="menu-item">
        <a class="menu-link active" href="{{ route('petugas.dashboard') }}">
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

    <!-- Kelola Lelang -->
    <div class="menu-item">
        <a class="menu-link" href="{{ route('petugas.kelola-lelang') }}">
            <span class="menu-icon">
                <i class="ki-duotone ki-handcart fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </span>
            <span class="menu-title">Kelola Lelang</span>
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

    <!-- Generate Laporan -->
    <div class="menu-item">
        <a class="menu-link" href="{{ route('petugas.laporan') }}">
            <span class="menu-icon">
                <i class="ki-duotone ki-chart-simple fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                </i>
            </span>
            <span class="menu-title">Generate Laporan</span>
        </a>
    </div>

    <!-- Privilege -->
    <div class="menu-item">
        <a class="menu-link" href="{{ route('petugas.privilege') }}">
            <span class="menu-icon">
                <i class="ki-duotone ki-shield-tick fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </span>
            <span class="menu-title">Privilege</span>
        </a>
    </div>
@endsection

@section('page-actions')
    <a href="{{ route('petugas.kelola-lelang') }}" class="btn btn-sm fw-bold btn-primary">
        <i class="ki-duotone ki-handcart fs-2">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>
        Kelola Lelang
    </a>
@endsection

@section('content')
    <!-- Stats Row -->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <!-- Active Auctions -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #009EF7;background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">15</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Active Auctions</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>3 Today</span>
                            <span>+15%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 72%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Items -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #FFC700;background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">8</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Pending Items</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>2 New</span>
                            <span>+25%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 45%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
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
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">342</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Total Bids</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>23 Today</span>
                            <span>+18%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 68%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Completed Auctions -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #7239EA;background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">45</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Completed</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>5 This Week</span>
                            <span>+12%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 82%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Row -->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <!-- Kelola Lelang -->
        <div class="col-xl-6">
            <div class="card card-flush h-xl-100">
                <div class="card-header rounded bgi-no-repeat bgi-size-cover bgi-position-y-top bgi-position-x-center align-items-start h-250px" style="background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/svg/shapes/top-blue.png')" data-bs-theme="light">
                    <h3 class="card-title align-items-start flex-column text-white pt-15">
                        <span class="fw-bold fs-2x mb-3">Kelola Lelang</span>
                        <div class="fs-4 text-white">
                            <span class="opacity-75">Manage auction items and bidding process</span>
                        </div>
                    </h3>
                </div>
                <div class="card-body d-flex justify-content-between flex-column px-0 pb-0">
                    <div class="mb-7 px-9">
                        <div class="d-flex align-items-center mb-6">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">Active</span>
                            <div class="progress h-6px w-100 bg-light-primary">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">15</span>
                        </div>
                        <div class="d-flex align-items-center mb-6">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">Pending</span>
                            <div class="progress h-6px w-100 bg-light-warning">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">8</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">Completed</span>
                            <div class="progress h-6px w-100 bg-light-success">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 90%" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">45</span>
                        </div>
                    </div>
                    <div class="m-0">
                        <a href="{{ route('petugas.kelola-lelang') }}" class="btn btn-primary w-100 py-3">Kelola Lelang</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Generate Laporan -->
        <div class="col-xl-6">
            <div class="card card-flush h-xl-100">
                <div class="card-header rounded bgi-no-repeat bgi-size-cover bgi-position-y-top bgi-position-x-center align-items-start h-250px" style="background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/svg/shapes/top-purple.png')" data-bs-theme="light">
                    <h3 class="card-title align-items-start flex-column text-white pt-15">
                        <span class="fw-bold fs-2x mb-3">Generate Laporan</span>
                        <div class="fs-4 text-white">
                            <span class="opacity-75">Create detailed auction reports and analytics</span>
                        </div>
                    </h3>
                </div>
                <div class="card-body d-flex justify-content-between flex-column px-0 pb-0">
                    <div class="mb-7 px-9">
                        <div class="d-flex align-items-center mb-6">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">Daily</span>
                            <div class="progress h-6px w-100 bg-light-success">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">Ready</span>
                        </div>
                        <div class="d-flex align-items-center mb-6">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">Weekly</span>
                            <div class="progress h-6px w-100 bg-light-success">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">Ready</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="fs-8 text-gray-700 flex-shrink-0 me-4 fw-semibold">Monthly</span>
                            <div class="progress h-6px w-100 bg-light-warning">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="fs-8 text-gray-700 flex-shrink-0 ms-4 fw-semibold">Processing</span>
                        </div>
                    </div>
                    <div class="m-0">
                        <a href="{{ route('petugas.laporan') }}" class="btn btn-primary w-100 py-3">Generate Laporan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row g-5 g-xl-10">
        <div class="col-xl-12">
            <div class="card card-flush h-xl-100">
                <div class="card-header pt-7">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">Recent Activities</span>
                        <span class="text-gray-400 mt-1 fw-semibold fs-6">Latest auction activities</span>
                    </h3>
                </div>
                <div class="card-body pt-5">
                    <div class="timeline-label">
                        <div class="timeline-item">
                            <div class="timeline-label fw-bold text-gray-800 fs-6">10 min</div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-success fs-1"></i>
                            </div>
                            <div class="timeline-content d-flex">
                                <span class="fw-bold text-gray-800 ps-3">New bid placed on Toyota Avanza 2020</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-label fw-bold text-gray-800 fs-6">25 min</div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-warning fs-1"></i>
                            </div>
                            <div class="timeline-content d-flex">
                                <span class="fw-bold text-gray-800 ps-3">Auction item approved: Honda Civic 2019</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-label fw-bold text-gray-800 fs-6">1 hour</div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-primary fs-1"></i>
                            </div>
                            <div class="timeline-content d-flex">
                                <span class="fw-bold text-gray-800 ps-3">New auction created: Rumah Minimalis Jakarta</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-label fw-bold text-gray-800 fs-6">2 hours</div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-danger fs-1"></i>
                            </div>
                            <div class="timeline-content d-flex">
                                <span class="fw-bold text-gray-800 ps-3">Auction ended: Yamaha R15 2021</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
