<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class PetugasController extends Controller
{
    /**
     * Display the petugas index page.
     */
    public function index()
    {
        return view('petugas.index');
    }

    /**
     * Display the petugas privilege page.
     */
    public function privilege()
    {
        return view('petugas.privilege');
    }

    /**
     * Display the petugas dashboard.
     */
    public function dashboard()
    {
        return view('petugas.dashboard');
    }

    /**
     * Display the kelola lelang page.
     */
    public function kelolaLelang()
    {
        $barangs = Barang::with(['bids'])->orderBy('created_at', 'desc')->get();

        $lelangDibuka = $barangs->where('status', 'dibuka')->count();
        $lelangDitutup = $barangs->where('status', 'ditutup')->count();
        $totalLelang = $barangs->count();

        return view('petugas.kelola-lelang', compact('barangs', 'lelangDibuka', 'lelangDitutup', 'totalLelang'));
    }

    /**
     * Buka lelang (web interface).
     */
    public function bukaLelang($id)
    {
        try {
            $barang = Barang::findOrFail($id);

            if ($barang->status === 'dibuka') {
                return redirect()->back()->with('error', 'Lelang sudah dalam status dibuka');
            }

            $barang->status = 'dibuka';
            $barang->save();

            return redirect()->back()->with('success', 'Lelang berhasil dibuka');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuka lelang: ' . $e->getMessage());
        }
    }

    /**
     * Tutup lelang (web interface).
     */
    public function tutupLelang($id)
    {
        try {
            $barang = Barang::findOrFail($id);

            if ($barang->status === 'ditutup') {
                return redirect()->back()->with('error', 'Lelang sudah dalam status ditutup');
            }

            $barang->status = 'ditutup';
            $barang->save();

            return redirect()->back()->with('success', 'Lelang berhasil ditutup');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menutup lelang: ' . $e->getMessage());
        }
    }

    /**
     * Display the laporan page.
     */
    public function laporan()
    {
        $totalLelang = Barang::count();
        $lelangAktif = Barang::where('status', 'dibuka')->count();
        $lelangSelesai = Barang::where('status', 'ditutup')->count();

        $barangs = Barang::with(['bids'])
                         ->orderBy('created_at', 'desc')
                         ->get();

        return view('petugas.laporan', compact('totalLelang', 'lelangAktif', 'lelangSelesai', 'barangs'));
    }
}
