<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Role;
use App\Models\RolePegawai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    /**
     * Tampilkan daftar pegawai dan akun login mereka.
     */
    public function index()
    {
        $pegawaiList = Pegawai::with(['user', 'rolePegawai.role'])
            ->orderBy('id', 'desc')
            ->get();

        $roles = Role::all();

        return view('pegawai.index', compact('pegawaiList', 'roles'));
    }

    /**
     * Simpan pegawai baru sekaligus buat akun login User dan assign role.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'id_role' => ['required', 'exists:role,id'],
        ], [
            'nama.required' => 'Nama lengkap pegawai wajib diisi.',
            'email.required' => 'Email akun login wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar sebagai akun lain.',
            'password.required' => 'Password akun wajib diisi.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'id_role.required' => 'Role pegawai wajib dipilih.',
            'id_role.exists' => 'Role yang dipilih tidak valid.',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Buat data pegawai
            $pegawai = Pegawai::create([
                'nama' => $request->nama,
            ]);

            // 2. Hubungkan pegawai dengan role
            RolePegawai::create([
                'id_pegawai' => $pegawai->id,
                'id_role' => $request->id_role,
            ]);

            // 3. Buat akun login untuk pegawai
            User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'id_pegawai' => $pegawai->id,
            ]);
        });

        return redirect()->route('pegawai.index')->with('success', 'Akun pegawai berhasil dibuat!');
    }

    /**
     * Perbarui data pegawai, akun login, dan role.
     */
    public function update(Request $request, int|string $id)
    {
        $pegawai = Pegawai::with('user', 'rolePegawai')->findOrFail($id);
        $user = $pegawai->user;

        $userId = $user ? $user->id : null;

        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $userId],
            'id_role' => ['required', 'exists:role,id'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'nama.required' => 'Nama pegawai wajib diisi.',
            'email.required' => 'Email login wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'id_role.required' => 'Role pegawai wajib dipilih.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        DB::transaction(function () use ($request, $pegawai, $user) {
            // Update nama pegawai
            $pegawai->update([
                'nama' => $request->nama,
            ]);

            // Update role
            RolePegawai::updateOrCreate(
                ['id_pegawai' => $pegawai->id],
                ['id_role' => $request->id_role]
            );

            // Update atau buat User jika belum ada
            if ($user) {
                $userData = [
                    'name' => $request->nama,
                    'email' => $request->email,
                ];

                if ($request->filled('password')) {
                    $userData['password'] = Hash::make($request->password);
                }

                $user->update($userData);
            } else {
                User::create([
                    'name' => $request->nama,
                    'email' => $request->email,
                    'password' => Hash::make($request->password ?: 'password123'),
                    'id_pegawai' => $pegawai->id,
                ]);
            }
        });

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai & akun berhasil diperbarui!');
    }

    /**
     * Hapus pegawai dan akun loginnya.
     */
    public function destroy(int|string $id)
    {
        $pegawai = Pegawai::with('user')->findOrFail($id);

        if ($pegawai->user && $pegawai->user->id === Auth::id()) {
            return redirect()->route('pegawai.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.');
        }

        DB::transaction(function () use ($pegawai) {
            if ($pegawai->user) {
                $pegawai->user->delete();
            }

            RolePegawai::where('id_pegawai', $pegawai->id)->delete();
            $pegawai->delete();
        });

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai dan akun login berhasil dihapus.');
    }
}
