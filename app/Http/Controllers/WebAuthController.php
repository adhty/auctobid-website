<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Petugas;
use App\Models\Masyarakat;

class WebAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->username;
        $password = $request->password;

        // Coba login sebagai admin
        $admin = Admin::where('username', $username)->first();
        if ($admin && Hash::check($password, $admin->password)) {
            Auth::guard('admin')->login($admin);
            return redirect()->route('admin.dashboard');
        }

        // Coba login sebagai petugas
        $petugas = Petugas::where('username', $username)->first();
        if ($petugas && Hash::check($password, $petugas->password)) {
            Auth::guard('petugas')->login($petugas);
            return redirect()->route('petugas.dashboard');
        }

        // Coba login sebagai masyarakat
        $masyarakat = Masyarakat::where('username', $username)->first();
        if ($masyarakat && Hash::check($password, $masyarakat->password)) {
            Auth::guard('masyarakat')->login($masyarakat);
            return redirect()->route('user.dashboard');
        }

        return redirect()->back()->with('error', 'Username atau password salah!');
    }

    public function logout(Request $request)
    {
        // Logout dari semua guard
        Auth::guard('admin')->logout();
        Auth::guard('petugas')->logout();
        Auth::guard('masyarakat')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('landing');
    }
}
