<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Barang;

class LelangController extends Controller
{
    /**
     * Membuka lelang - hanya petugas
     */
    public function bukaLelang(Request $request, $id)
    {
        try {
            $barang = Barang::findOrFail($id);
            
            if ($barang->status === 'dibuka') {
                return response()->json([
                    'success' => false,
                    'message' => 'Lelang sudah dalam status dibuka'
                ], 400);
            }

            $barang->status = 'dibuka';
            $barang->save();

            return response()->json([
                'success' => true,
                'message' => 'Lelang berhasil dibuka',
                'data' => $barang
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuka lelang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menutup lelang - hanya petugas
     */
    public function tutupLelang(Request $request, $id)
    {
        try {
            $barang = Barang::findOrFail($id);
            
            if ($barang->status === 'ditutup') {
                return response()->json([
                    'success' => false,
                    'message' => 'Lelang sudah dalam status ditutup'
                ], 400);
            }

            $barang->status = 'ditutup';
            $barang->save();

            return response()->json([
                'success' => true,
                'message' => 'Lelang berhasil ditutup',
                'data' => $barang
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menutup lelang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Daftar semua lelang - untuk admin dan petugas
     */
    public function index()
    {
        try {
            $barangs = Barang::with(['masyarakat', 'bids'])->get();

            return response()->json([
                'success' => true,
                'data' => $barangs
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data lelang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Detail lelang
     */
    public function show($id)
    {
        try {
            $barang = Barang::with(['masyarakat', 'bids.masyarakat'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $barang
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}
