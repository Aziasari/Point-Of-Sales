<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserAuthVerifyRequest;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth/login');
    }

   public function authenticate(UserAuthVerifyRequest $request): RedirectResponse
{
    $credentials = $request->validated();

    if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
        $request->session()->regenerate();

        // Cek role setelah login berhasil
        $user = Auth::user();
        if ($user->role === 'admin' || $user->role === 'pimpinan') {
            return redirect()->intended('dashboard');
        } else {
            Auth::logout(); // jika bukan role yang diizinkan
            return redirect()
                ->route('login')
                ->withErrors(['username' => 'Role tidak diizinkan.']);
        }
    }

    return redirect()
        ->route('login')
        ->withErrors([
            'username' => 'Username atau password salah.',
        ]);
}


    public function logout(): RedirectResponse
    {
        Auth::logout(); // akan logout dari guard default

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect(route('login'));
    }
}
