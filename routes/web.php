<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::post('/logout', [App\Http\Controllers\WebAuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('home.landing');
})->name('landing');


Route::get('/login', function () {
    return view('auth.web-login');
})->name('login');

Route::get('/login-api', function () {
    return view('auth.login');
})->name('login.api');

// Web-based authentication routes
Route::post('/web-login', [App\Http\Controllers\WebAuthController::class, 'login'])->name('web.login');
Route::post('/web-logout', [App\Http\Controllers\WebAuthController::class, 'logout'])->name('web.logout');

Route::get('/login/info', function () {
    return view('auth.info');
})->name('login.info');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/dashboard', function () {
    // Jika user sudah login, redirect ke dashboard yang sesuai
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    } elseif (Auth::guard('petugas')->check()) {
        return redirect()->route('petugas.dashboard');
    } elseif (Auth::guard('masyarakat')->check()) {
        return redirect()->route('user.dashboard');
    } else {
        // Jika belum login, tampilkan dashboard selector
        return view('dashboard.selector');
    }
})->name('dashboard');

// Admin routes

Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');
Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/privilege', [App\Http\Controllers\AdminController::class, 'privilege'])->name('admin.privilege');
Route::get('/admin/features', [App\Http\Controllers\AdminController::class, 'features'])->name('admin.features');
Route::get('/admin/setup', [App\Http\Controllers\AdminController::class, 'setup'])->name('admin.setup');

// Petugas routes

Route::get('/petugas', [App\Http\Controllers\PetugasController::class, 'index'])->name('petugas.index');
Route::get('/petugas/dashboard', [App\Http\Controllers\PetugasController::class, 'dashboard'])->name('petugas.dashboard');
Route::get('/petugas/privilege', [App\Http\Controllers\PetugasController::class, 'privilege'])->name('petugas.privilege');
Route::get('/petugas/kelola-lelang', [App\Http\Controllers\PetugasController::class, 'kelolaLelang'])->name('petugas.kelola-lelang');
Route::post('/petugas/buka-lelang/{id}', [App\Http\Controllers\PetugasController::class, 'bukaLelang'])->name('petugas.buka-lelang');
Route::post('/petugas/tutup-lelang/{id}', [App\Http\Controllers\PetugasController::class, 'tutupLelang'])->name('petugas.tutup-lelang');
Route::get('/petugas/laporan', [App\Http\Controllers\PetugasController::class, 'laporan'])->name('petugas.laporan');

// User/Masyarakat routes
Route::get('/user/dashboard', [App\Http\Controllers\UserController::class, 'dashboard'])->name('user.dashboard');
Route::get('/user/privilege', [App\Http\Controllers\UserController::class, 'privilege'])->name('user.privilege');
Route::get('/user/my-bids', [App\Http\Controllers\UserController::class, 'myBids'])->name('user.my-bids');

// Privilege comparison
Route::get('/privilege/comparison', function () {
    return view('privilege.comparison');
})->name('privilege.comparison');

Route::view('/lelang/tanah', 'lelang.tanah');
Route::view('/lelang/rumah', 'lelang.rumah');
Route::view('/lelang/mobil', 'lelang.mobil');
Route::view('/lelang/motor', 'lelang.motor');
Route::view('/lelang/ruko', 'lelang.ruko');

// Auction routes
Route::prefix('lelang')->group(function () {
    Route::get('/', [App\Http\Controllers\BarangController::class, 'index'])->name('lelang.index');
    Route::get('/create', [App\Http\Controllers\BarangController::class, 'create'])
        ->name('lelang.create')
        ->middleware('auth:admin,petugas'); // Hanya admin dan petugas yang bisa input barang
    Route::post('/', [App\Http\Controllers\BarangController::class, 'store'])
        ->name('lelang.store')
        ->middleware('auth:admin,petugas'); // Hanya admin dan petugas yang bisa input barang
    Route::get('/{id}', [App\Http\Controllers\BarangController::class, 'show'])->name('lelang.show');
});



// Bid routes - require authentication
Route::post('/bid/{barangId}', [App\Http\Controllers\BidController::class, 'store'])
    ->name('bid.store');
