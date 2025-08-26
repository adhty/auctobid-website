<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Bid;
use App\Models\Barang;

class BidController extends Controller
{
    /**
     * Buat penawaran baru - hanya masyarakat
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_barang' => 'required|exists:barangs,id',
            'penawaran_harga' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Cek apakah barang masih dibuka untuk lelang
            $barang = Barang::findOrFail($request->id_barang);
            
            if ($barang->status !== 'dibuka') {
                return response()->json([
                    'success' => false,
                    'message' => 'Lelang untuk barang ini sudah ditutup'
                ], 400);
            }

            // Cek apakah tanggal lelang masih berlaku
            if ($barang->tanggal_akhir < now()->toDateString()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lelang untuk barang ini sudah berakhir'
                ], 400);
            }

            // Cek apakah penawaran lebih tinggi dari harga awal
            if ($request->penawaran_harga <= $barang->harga_awal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Penawaran harus lebih tinggi dari harga awal'
                ], 400);
            }

            // Cek apakah penawaran lebih tinggi dari penawaran tertinggi saat ini
            $highestBid = Bid::where('id_barang', $request->id_barang)
                            ->max('penawaran_harga');
            
            if ($highestBid && $request->penawaran_harga <= $highestBid) {
                return response()->json([
                    'success' => false,
                    'message' => 'Penawaran harus lebih tinggi dari penawaran tertinggi saat ini (Rp ' . number_format($highestBid, 0, ',', '.') . ')'
                ], 400);
            }

            // Ambil user yang sedang login dari guard yang sesuai
            $user = null;
            $userId = null;

            if (Auth::guard('admin')->check()) {
                $user = Auth::guard('admin')->user();
                $userId = $user->id_admin;
            } elseif (Auth::guard('petugas')->check()) {
                $user = Auth::guard('petugas')->user();
                $userId = $user->id_petugas;
            } elseif (Auth::guard('masyarakat')->check()) {
                $user = Auth::guard('masyarakat')->user();
                $userId = $user->id_user;
            }

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }

            // Only masyarakat can bid
            if (!Auth::guard('masyarakat')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya masyarakat yang dapat melakukan penawaran'
                ], 403);
            }

            // Buat penawaran baru
            $bid = Bid::create([
                'id_barang' => $request->id_barang,
                'id_user' => $userId, // Gunakan userId yang sudah dideteksi
                'penawaran_harga' => $request->penawaran_harga
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Penawaran berhasil dibuat',
                'data' => [
                    'bid' => $bid,
                    'barang' => $barang->nama_barang,
                    'penawaran_harga' => $bid->penawaran_harga
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat penawaran',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Daftar penawaran user yang sedang login
     */
    public function myBids()
    {
        try {
            // Ambil user yang sedang login dari guard yang sesuai
            $user = null;
            $userId = null;

            if (Auth::guard('admin')->check()) {
                $user = Auth::guard('admin')->user();
                $userId = $user->id_admin;
            } elseif (Auth::guard('petugas')->check()) {
                $user = Auth::guard('petugas')->user();
                $userId = $user->id_petugas;
            } elseif (Auth::guard('masyarakat')->check()) {
                $user = Auth::guard('masyarakat')->user();
                $userId = $user->id_user;
            }

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak terautentikasi'
                ], 401);
            }

            // Only masyarakat can have bids
            if (!Auth::guard('masyarakat')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya masyarakat yang memiliki riwayat penawaran'
                ], 403);
            }

            $bids = Bid::with(['barang'])
                      ->where('id_user', $userId)
                      ->orderBy('created_at', 'desc')
                      ->get();

            return response()->json([
                'success' => true,
                'data' => $bids
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data penawaran',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Daftar penawaran untuk barang tertentu
     */
    public function bidsByBarang($id_barang)
    {
        try {
            $bids = Bid::with(['masyarakat'])
                      ->where('id_barang', $id_barang)
                      ->orderBy('penawaran_harga', 'desc')
                      ->get();

            return response()->json([
                'success' => true,
                'data' => $bids
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data penawaran',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
