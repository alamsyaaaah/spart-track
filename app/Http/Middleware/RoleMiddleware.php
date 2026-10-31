<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        // Pastikan pengguna sudah login.
        if (!$user) {
            return redirect()->route('login');
        }

        // Ambil role pengguna melalui relasi database.
        $pegawai = $user->pegawai;

        if (!$pegawai) {
            abort(403, 'Akun ini belum terhubung dengan data pegawai.');
        }

        $memilikiRole = $pegawai->rolePegawai()
            ->whereHas('role', function ($query) use ($roles) {
                $query->whereIn('nama_role', $roles);
            })
            ->exists();

        // Tolak akses jika role tidak sesuai.
        if (!$memilikiRole) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
