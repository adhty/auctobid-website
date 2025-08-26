<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MasyarakatController;
use App\Http\Controllers\Api\PetugasController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LelangController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\BidController;

// Public routes - Login untuk semua role
Route::post('/login', [AuthController::class, 'login']);

// Alias login per role
Route::post('/masyarakat/login', [AuthController::class, 'login']);
Route::post('/petugas/login', [AuthController::class, 'login']);
Route::post('/admin/login', [AdminController::class, 'login']);

// Registrasi - hanya administrator dan masyarakat
Route::post('/masyarakat/register', [MasyarakatController::class, 'register']);
Route::post('/admin/register', [AdminController::class, 'register'])->middleware('privilege:registrasi');
Route::post('/petugas/register', [PetugasController::class, 'register'])->middleware('privilege:registrasi');

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Logout - semua role
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('privilege:logout');

    // Profile - semua role
    Route::get('/me', [AuthController::class, 'me']);

    // Pendataan Barang - administrator dan petugas
    Route::middleware('privilege:pendataan_barang')->group(function () {
        Route::get('/lelang', [LelangController::class, 'index']);
        Route::get('/lelang/{id}', [LelangController::class, 'show']);
    });

    // Penawaran - masyarakat
    Route::middleware('privilege:penawaran')->group(function () {
        Route::post('/bid', [BidController::class, 'store']);
        Route::get('/my-bids', [BidController::class, 'myBids']);
        Route::get('/barang/{id}/bids', [BidController::class, 'bidsByBarang']);
    });

    // Membuka/Menutup Lelang - petugas
    Route::middleware('privilege:membuka_menutup_lelang')->group(function () {
        Route::post('/lelang/{id}/buka', [LelangController::class, 'bukaLelang']);
        Route::post('/lelang/{id}/tutup', [LelangController::class, 'tutupLelang']);
    });

    // Generate Laporan - administrator dan petugas
    Route::middleware('privilege:generate_laporan')->group(function () {
        Route::get('/laporan/lelang', [LaporanController::class, 'laporanLelang']);
        Route::get('/laporan/penawaran', [LaporanController::class, 'laporanPenawaran']);
        Route::get('/laporan/user', [LaporanController::class, 'laporanUser']);
    });
});
