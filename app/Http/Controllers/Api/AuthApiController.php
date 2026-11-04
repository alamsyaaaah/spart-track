<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    // LOGIN FLUTTER
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.',
            ], 401);
        }

        $user->load('pegawai.rolePegawai.role');

        $roles = $user->pegawai?->rolePegawai
            ->map(fn ($item) => $item->role?->nama_role)
            ->filter()
            ->values() ?? collect();

        $token = $user->createToken('flutter-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'id_pegawai' => $user->id_pegawai,
                    'roles' => $roles,
                    'primary_role' => $roles->first(),
                ],
                'token' => $token,
            ],
        ]);
    }

    // LOGOUT FLUTTER
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }

    // MENGAMBIL DATA USER YANG SEDANG LOGIN
    public function user(Request $request)
    {
        $user = $request->user();

        $user->load('pegawai.rolePegawai.role');

        $roles = $user->pegawai?->rolePegawai
            ->map(fn ($item) => $item->role?->nama_role)
            ->filter()
            ->values() ?? collect();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'id_pegawai' => $user->id_pegawai,
                'roles' => $roles,
                'primary_role' => $roles->first(),
            ],
        ]);
    }
}
