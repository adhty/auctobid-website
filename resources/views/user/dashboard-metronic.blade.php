{{-- Metronic User Dashboard --}}
@extends('layouts.metronic-dashboard')

@section('title', 'User Dashboard')
@section('user-initial', 'M')
@section('user-name', 'Masyarakat')
@section('user-role', 'Bidder')
@section('page-title', 'Dashboard Lelang')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">Dashboard</li>
    <li class="breadcrumb-item">
        <span class="bullet bg-gray-400 w-5px h-2px"></span>
    </li>
    <li class="breadcrumb-item text-muted">Masyarakat</li>
@endsection

@section('sidebar-menu')
    <!-- Dashboard -->
    <div class="menu-item">
        <a class="menu-link active" href="{{ route('user.dashboard') }}">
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

    <!-- Jelajahi Lelang -->
    <div class="menu-item">
        <a class="menu-link" href="{{ route('lelang.index') }}">
            <span class="menu-icon">
                <i class="ki-duotone ki-handcart fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </span>
            <span class="menu-title">Jelajahi Lelang</span>
        </a>
    </div>

    <!-- Penawaran Saya -->
    <div class="menu-item">
        <a class="menu-link" href="{{ route('user.my-bids') }}">
            <span class="menu-icon">
                <i class="ki-duotone ki-dollar fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                </i>
            </span>
            <span class="menu-title">Penawaran Saya</span>
        </a>
    </div>

    <!-- Registrasi User -->
    <div class="menu-item">
        <a class="menu-link" href="{{ route('register') }}">
            <span class="menu-icon">
                <i class="ki-duotone ki-user-tick fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                </i>
            </span>
            <span class="menu-title">Registrasi User</span>
        </a>
    </div>

    <!-- Privilege -->
    <div class="menu-item">
        <a class="menu-link" href="{{ route('user.privilege') }}">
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
    <a href="{{ route('lelang.index') }}" class="btn btn-sm fw-bold btn-success">
        <i class="ki-duotone ki-handcart fs-2">
            <span class="path1"></span>
            <span class="path2"></span>
        </i>
        Jelajahi Lelang
    </a>
@endsection

@section('content')
    <!-- Stats Row -->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <!-- Available Auctions -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #17C653;background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">25</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Available Auctions</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>5 New Today</span>
                            <span>+20%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 78%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Bids -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #009EF7;background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">12</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">My Active Bids</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>3 Leading</span>
                            <span>+25%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 65%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Won Auctions -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #FFC700;background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">3</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Won Auctions</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>1 This Month</span>
                            <span>+33%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 45%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Spent -->
        <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10">
            <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #7239EA;background-image:url('https://preview.keenthemes.com/metronic8/demo1/assets/media/patterns/vector-1.png')">
                <div class="card-header pt-5">
                    <div class="card-title d-flex flex-column">
                        <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">850K</span>
                        <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Total Spent</span>
                    </div>
                </div>
                <div class="card-body d-flex align-items-end pt-0">
                    <div class="d-flex align-items-center flex-column mt-3 w-100">
                        <div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                            <span>Rp 250K This Month</span>
                            <span>+15%</span>
                        </div>
                        <div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
                            <div class="bg-white rounded h-8px" role="progressbar" style="width: 72%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Auctions -->
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <div class="col-xl-8">
            <div class="card card-flush h-xl-100">
                <div class="card-header pt-7">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">Featured Auctions</span>
                        <span class="text-gray-400 mt-1 fw-semibold fs-6">Hot auctions ending soon</span>
                    </h3>
                    <div class="card-toolbar">
                        <a href="{{ route('lelang.index') }}" class="btn btn-sm btn-light">View All</a>
                    </div>
                </div>
                <div class="card-body pt-5">
                    <div class="row g-5">
                        <!-- Auction Item 1 -->
                        <div class="col-md-6">
                            <div class="card card-flush border">
                                <div class="card-body p-5">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="symbol symbol-50px me-3">
                                            <div class="symbol-label bg-light-primary">
                                                <i class="ki-duotone ki-car fs-2x text-primary">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">Toyota Avanza 2020</a>
                                            <span class="text-gray-400 fw-semibold d-block fs-7">Mobil</span>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="text-gray-400 fw-semibold fs-7">Current Bid</span>
                                            <div class="text-gray-800 fw-bold fs-6">Rp 125,000,000</div>
                                        </div>
                                        <div class="text-end">
                                            <span class="text-gray-400 fw-semibold fs-7">Ends in</span>
                                            <div class="text-danger fw-bold fs-6">2h 15m</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Auction Item 2 -->
                        <div class="col-md-6">
                            <div class="card card-flush border">
                                <div class="card-body p-5">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="symbol symbol-50px me-3">
                                            <div class="symbol-label bg-light-success">
                                                <i class="ki-duotone ki-home fs-2x text-success">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">Rumah Minimalis Jakarta</a>
                                            <span class="text-gray-400 fw-semibold d-block fs-7">Rumah</span>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="text-gray-400 fw-semibold fs-7">Current Bid</span>
                                            <div class="text-gray-800 fw-bold fs-6">Rp 850,000,000</div>
                                        </div>
                                        <div class="text-end">
                                            <span class="text-gray-400 fw-semibold fs-7">Ends in</span>
                                            <div class="text-warning fw-bold fs-6">1d 5h</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Auction Item 3 -->
                        <div class="col-md-6">
                            <div class="card card-flush border">
                                <div class="card-body p-5">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="symbol symbol-50px me-3">
                                            <div class="symbol-label bg-light-warning">
                                                <i class="ki-duotone ki-motorcycle fs-2x text-warning">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">Yamaha R15 2021</a>
                                            <span class="text-gray-400 fw-semibold d-block fs-7">Motor</span>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="text-gray-400 fw-semibold fs-7">Current Bid</span>
                                            <div class="text-gray-800 fw-bold fs-6">Rp 28,500,000</div>
                                        </div>
                                        <div class="text-end">
                                            <span class="text-gray-400 fw-semibold fs-7">Ends in</span>
                                            <div class="text-success fw-bold fs-6">3d 12h</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Auction Item 4 -->
                        <div class="col-md-6">
                            <div class="card card-flush border">
                                <div class="card-body p-5">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="symbol symbol-50px me-3">
                                            <div class="symbol-label bg-light-info">
                                                <i class="ki-duotone ki-shop fs-2x text-info">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                    <span class="path5"></span>
                                                </i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">Ruko Strategis Bandung</a>
                                            <span class="text-gray-400 fw-semibold d-block fs-7">Ruko</span>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="text-gray-400 fw-semibold fs-7">Current Bid</span>
                                            <div class="text-gray-800 fw-bold fs-6">Rp 1,250,000,000</div>
                                        </div>
                                        <div class="text-end">
                                            <span class="text-gray-400 fw-semibold fs-7">Ends in</span>
                                            <div class="text-primary fw-bold fs-6">5d 8h</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Recent Bids -->
        <div class="col-xl-4">
            <div class="card card-flush h-xl-100">
                <div class="card-header pt-7">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-dark">My Recent Bids</span>
                        <span class="text-gray-400 mt-1 fw-semibold fs-6">Latest bidding activity</span>
                    </h3>
                </div>
                <div class="card-body pt-5">
                    <div class="timeline-label">
                        <div class="timeline-item">
                            <div class="timeline-label fw-bold text-gray-800 fs-6">5 min</div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-success fs-1"></i>
                            </div>
                            <div class="timeline-content d-flex">
                                <span class="fw-bold text-gray-800 ps-3">Bid placed: Rp 125M on Toyota Avanza</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-label fw-bold text-gray-800 fs-6">1 hour</div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-warning fs-1"></i>
                            </div>
                            <div class="timeline-content d-flex">
                                <span class="fw-bold text-gray-800 ps-3">Outbid on Honda Civic 2019</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-label fw-bold text-gray-800 fs-6">3 hours</div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-primary fs-1"></i>
                            </div>
                            <div class="timeline-content d-flex">
                                <span class="fw-bold text-gray-800 ps-3">Won auction: Yamaha Mio 2020</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-label fw-bold text-gray-800 fs-6">1 day</div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-info fs-1"></i>
                            </div>
                            <div class="timeline-content d-flex">
                                <span class="fw-bold text-gray-800 ps-3">Bid placed: Rp 850M on Rumah Jakarta</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
