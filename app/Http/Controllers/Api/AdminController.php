<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin;
use App\Models\Level;

class AdminController extends Controller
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

        try {
            // Cari admin berdasarkan username
            $admin = Admin::where('username', $request->username)->first();

            if (!$admin || !Hash::check($request->password, $admin->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            // Buat token
            $token = $admin->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'admin' => [
                        'id_admin' => $admin->id_admin,
                        'nama_admin' => $admin->nama_admin,
                        'username' => $admin->username,
                        'email' => $admin->email,
                        'level' => $admin->getRole(),
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'role' => $admin->getRole()
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_admin' => 'required|string|max:25',
            'username' => 'required|string|max:25|unique:tb_admin,username',
            'email' => 'required|string|email|max:50|unique:tb_admin,email',
            'password' => 'required|string|min:6|confirmed',
            'level' => 'required|in:administrator,petugas'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Cek level ada atau tidak
            $level = Level::where('level', $request->level)->first();
            if (!$level) {
                return response()->json([
                    'success' => false,
                    'message' => 'Level tidak ditemukan'
                ], 404);
            }

            // Buat admin baru
            $admin = Admin::create([
                'nama_admin' => $request->nama_admin,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'id_level' => $level->id_level
            ]);

            // Buat token (jika pakai Sanctum)
            $token = $admin->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Admin registered successfully',
                'data' => [
                    'admin' => [
                        'id_admin' => $admin->id_admin,
                        'nama_admin' => $admin->nama_admin,
                        'username' => $admin->username,
                        'email' => $admin->email,
                        'level' => $admin->getRole(),
                        'created_at' => $admin->created_at,
                        'updated_at' => $admin->updated_at,
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer'
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
