<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     *
     * Mengembalikan view untuk form login.
     *
     * @return View
     */
    public function create(): View
    {
        // Tampilkan form login kepada pengguna
        return view('auth.login');
    }

    /**
     * Tangani permintaan autentikasi (proses login).
     *
     * - Memvalidasi kredensial lewat LoginRequest
     * - Membuat ulang session untuk mencegah session fixation
     * - Mengarahkan berdasarkan peran (admin/user)
     *
     * @param LoginRequest $request
     * @return RedirectResponse
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Jalankan proses autentikasi (cek email/password)
        $request->authenticate();

        // Buat ulang session agar aman setelah login
        $request->session()->regenerate();

        // Jika user adalah admin, arahkan ke dashboard admin
        if (Auth::user() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Default: arahkan user biasa ke dashboard user
        return redirect()->route('user.dashboard');
    }

    /**
     * Hapus sesi autentikasi (logout).
     *
     * - Logout user
     * - Batalkan session saat ini
     * - Regenerate CSRF token untuk keamanan
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Logout user dari guard web
        Auth::guard('web')->logout();

        // Invalidasi session agar data lama tidak bisa digunakan lagi
        $request->session()->invalidate();

        // Buat token CSRF baru
        $request->session()->regenerateToken();

        // Kembali ke halaman utama
        return redirect('/');
    }
}
