<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin;
use App\Models\Petugas;
use App\Models\Masyarakat;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $username = $request->username;
        $password = $request->password;

        // Coba login sebagai admin
        $admin = Admin::where('username', $username)->first();
        if ($admin && Hash::check($password, $admin->password)) {
            Auth::guard('admin')->login($admin);
            $token = $admin->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => [
                        'id' => $admin->id_admin,
                        'nama' => $admin->nama_admin,
                        'username' => $admin->username,
                        'email' => $admin->email,
                        'role' => $admin->getRole(),
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'role' => $admin->getRole()
                ]
            ], 200);
        }

        // Coba login sebagai petugas
        $petugas = Petugas::where('username', $username)->first();
        if ($petugas && Hash::check($password, $petugas->password)) {
            Auth::guard('petugas')->login($petugas);
            $token = $petugas->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => [
                        'id' => $petugas->id_petugas,
                        'nama' => $petugas->nama_petugas,
                        'username' => $petugas->username,
                        'role' => $petugas->getRole(),
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'role' => $petugas->getRole()
                ]
            ], 200);
        }

        // Coba login sebagai masyarakat
        $masyarakat = Masyarakat::where('username', $username)->first();
        if ($masyarakat && Hash::check($password, $masyarakat->password)) {
            Auth::guard('masyarakat')->login($masyarakat);
            $token = $masyarakat->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => [
                        'id' => $masyarakat->id_user,
                        'nama' => $masyarakat->nama_lengkap,
                        'username' => $masyarakat->username,
                        'email' => $masyarakat->email,
                        'role' => 'masyarakat',
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'role' => 'masyarakat'
                ]
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials'
        ], 401);
    }

    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
        }

        // Logout dari semua guard
        Auth::guard('admin')->logout();
        Auth::guard('petugas')->logout();
        Auth::guard('masyarakat')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ], 200);
    }

    public function me(Request $request)
    {
        $user = null;
        $role = null;

        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            $role = $user->getRole();
        } elseif (Auth::guard('petugas')->check()) {
            $user = Auth::guard('petugas')->user();
            $role = $user->getRole();
        } elseif (Auth::guard('masyarakat')->check()) {
            $user = Auth::guard('masyarakat')->user();
            $role = 'masyarakat';
        }

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'role' => $role
            ]
        ], 200);
    }
}
