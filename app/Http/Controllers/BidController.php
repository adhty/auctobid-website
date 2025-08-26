<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bid;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;

class BidController extends Controller
{
    public function store(Request $request, $barangId)
    {
        $request->validate([
            'penawaran_harga' => 'required|numeric|min:0'
        ]);
        
        $barang = Barang::findOrFail($barangId);
        
        // Check if the auction is still open
        if ($barang->status !== 'dibuka') {
            return redirect()->back()->with('error', 'Lelang sudah ditutup!');
        }
        
        // Check if the bid is higher than the current highest bid or the initial price
        $highestBid = $barang->bids()->max('penawaran_harga');
        $minBid = $highestBid ? $highestBid + 1 : $barang->harga_awal + 1;

        if ($request->penawaran_harga < $minBid) {
            $currentPrice = $highestBid ? number_format($highestBid, 0, ',', '.') : number_format($barang->harga_awal, 0, ',', '.');
            return redirect()->back()->with('error', 'Penawaran harus lebih tinggi dari harga saat ini (Rp ' . $currentPrice . ')!');
        }
        
        // Get authenticated user from any guard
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
            return redirect()->back()->with('error', 'Anda harus login terlebih dahulu!');
        }

        // Only masyarakat can bid
        if (!Auth::guard('masyarakat')->check()) {
            return redirect()->back()->with('error', 'Hanya masyarakat yang dapat melakukan penawaran!');
        }

        // Create the bid
        Bid::create([
            'id_barang' => $barangId,
            'id_user' => $userId, // Gunakan userId yang sudah dideteksi
            'penawaran_harga' => $request->penawaran_harga
        ]);
        
        return redirect()->back()->with('success', 'Penawaran berhasil diajukan!');
    }
}
