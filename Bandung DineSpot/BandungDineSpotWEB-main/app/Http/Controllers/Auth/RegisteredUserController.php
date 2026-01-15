<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function createUser()
    {
        return view('auth.register-user');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => 'user',
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect('/dashboard/user');
    }

    public function createRestoran()
{
    return view('auth.register-restoran');
}

    public function storeRestoran(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'address'  => 'required|string|max:255',
        'phone'    => 'required|string|max:20',
        'email'    => 'required|email|unique:users,email',
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    // BUAT USER (AKUN LOGIN)
    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'role'     => 'restoran',
        'password' => Hash::make($request->password),
    ]);

    // BUAT DATA RESTORAN (LENGKAP, LANGSUNG PENDING VERIFIKASI)
    $user->restaurant()->create([
        'name'        => $request->name,
        'address'     => $request->address,
        'phone'       => $request->phone,
        'deskripsi'   => null,
        'gambar'      => null,
        'is_verified' => false,
    ]);

    event(new Registered($user));
    Auth::login($user);

    return redirect()->route('dashboard.restoran')
        ->with('success', 'Pendaftaran berhasil. Menunggu verifikasi admin.');
}


}
