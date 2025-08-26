<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::where('status', 'dibuka')->get();
        return view('lelang.index', compact('barangs'));
    }
    
    public function create()
    {
        return view('lelang.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga_awal' => 'required|numeric|min:0',
            'tanggal_akhir' => 'required|date|after:today',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        $barang = new Barang();
        $barang->nama_barang = $request->nama_barang;
        $barang->deskripsi = $request->deskripsi;
        $barang->harga_awal = $request->harga_awal;
        $barang->tanggal_daftar = now();
        $barang->tanggal_akhir = $request->tanggal_akhir;
        $barang->status = 'dibuka';
        $barang->id_user = Auth::guard('masyarakat')->id();
        
        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('images'), $filename);
            $barang->foto = $filename;
        }
        
        $barang->save();
        
        return redirect()->route('lelang.index')->with('success', 'Barang berhasil ditambahkan untuk dilelang!');
    }
    
    public function show($id)
    {
        $barang = Barang::findOrFail($id);
        return view('lelang.show', compact('barang'));
    }
}
