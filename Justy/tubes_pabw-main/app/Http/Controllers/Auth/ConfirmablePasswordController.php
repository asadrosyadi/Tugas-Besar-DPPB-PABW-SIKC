<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     */
    /**
 * Menangani permintaan konfirmasi kata sandi (Password Confirmation).
 */
public function store(Request $request): RedirectResponse
{
    // guard 'web' untuk memvalidasi kredensial (email dan password)
    if (! Auth::guard('web')->validate([
        'email' => $request->user()->email, 
        'password' => $request->password, 
    ])) {
        // Pesan error diambil dari file bahasa 'auth.password'
        throw ValidationException::withMessages([
            'password' => __('auth.password'),
        ]);
    }

   
    $request->session()->put('auth.password_confirmed_at', time());

    // kembali ke halaman yang di tuju sebelumnya atau ke dashboard
    return redirect()->intended(route('dashboard', absolute: false));
}
}
