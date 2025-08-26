<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Bid;
use App\Models\Masyarakat;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Generate laporan lelang - hanya administrator dan petugas
     */
    public function laporanLelang(Request $request)
    {
        try {
            $query = Barang::with(['masyarakat', 'bids']);

            // Filter berdasarkan tanggal jika ada
            if ($request->has('tanggal_mulai') && $request->has('tanggal_akhir')) {
                $query->whereBetween('tanggal_daftar', [
                    $request->tanggal_mulai,
                    $request->tanggal_akhir
                ]);
            }

            // Filter berdasarkan status jika ada
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            $barangs = $query->get();

            $laporan = [
                'total_lelang' => $barangs->count(),
                'lelang_aktif' => $barangs->where('status', 'dibuka')->count(),
                'lelang_selesai' => $barangs->where('status', 'ditutup')->count(),
                'total_nilai_awal' => $barangs->sum('harga_awal'),
                'data_lelang' => $barangs->map(function ($barang) {
                    $highestBid = $barang->bids->max('penawaran_harga');
                    $totalBids = $barang->bids->count();
                    
                    return [
                        'id' => $barang->id,
                        'nama_barang' => $barang->nama_barang,
                        'harga_awal' => $barang->harga_awal,
                        'harga_tertinggi' => $highestBid ?? 0,
                        'total_penawaran' => $totalBids,
                        'status' => $barang->status,
                        'tanggal_daftar' => $barang->tanggal_daftar,
                        'tanggal_akhir' => $barang->tanggal_akhir,
                        'pemilik' => $barang->masyarakat->nama_lengkap ?? 'Unknown'
                    ];
                })
            ];

            return response()->json([
                'success' => true,
                'message' => 'Laporan lelang berhasil digenerate',
                'data' => $laporan
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate laporan lelang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate laporan penawaran - hanya administrator dan petugas
     */
    public function laporanPenawaran(Request $request)
    {
        try {
            $query = Bid::with(['barang', 'masyarakat']);

            // Filter berdasarkan tanggal jika ada
            if ($request->has('tanggal_mulai') && $request->has('tanggal_akhir')) {
                $query->whereBetween('created_at', [
                    $request->tanggal_mulai . ' 00:00:00',
                    $request->tanggal_akhir . ' 23:59:59'
                ]);
            }

            $bids = $query->orderBy('created_at', 'desc')->get();

            $laporan = [
                'total_penawaran' => $bids->count(),
                'total_nilai_penawaran' => $bids->sum('penawaran_harga'),
                'rata_rata_penawaran' => $bids->avg('penawaran_harga'),
                'penawaran_tertinggi' => $bids->max('penawaran_harga'),
                'data_penawaran' => $bids->map(function ($bid) {
                    return [
                        'id' => $bid->id,
                        'nama_barang' => $bid->barang->nama_barang ?? 'Unknown',
                        'penawaran_harga' => $bid->penawaran_harga,
                        'nama_penawar' => $bid->masyarakat->nama_lengkap ?? 'Unknown',
                        'tanggal_penawaran' => $bid->created_at->format('Y-m-d H:i:s')
                    ];
                })
            ];

            return response()->json([
                'success' => true,
                'message' => 'Laporan penawaran berhasil digenerate',
                'data' => $laporan
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate laporan penawaran',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate laporan user - hanya administrator dan petugas
     */
    public function laporanUser(Request $request)
    {
        try {
            $masyarakat = Masyarakat::withCount(['barangs', 'bids'])->get();

            $laporan = [
                'total_user' => $masyarakat->count(),
                'user_aktif_lelang' => $masyarakat->where('barangs_count', '>', 0)->count(),
                'user_aktif_penawaran' => $masyarakat->where('bids_count', '>', 0)->count(),
                'data_user' => $masyarakat->map(function ($user) {
                    return [
                        'id' => $user->id_user,
                        'nama_lengkap' => $user->nama_lengkap,
                        'username' => $user->username,
                        'email' => $user->email,
                        'total_barang_dilelang' => $user->barangs_count,
                        'total_penawaran' => $user->bids_count,
                        'tanggal_daftar' => $user->created_at->format('Y-m-d')
                    ];
                })
            ];

            return response()->json([
                'success' => true,
                'message' => 'Laporan user berhasil digenerate',
                'data' => $laporan
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate laporan user',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
