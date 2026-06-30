<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class OtentifikasiPelaporController extends Controller
{
    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9_\-.]+$/', 'unique:pengguna'],
            'kontak' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'username.regex' => 'Username hanya boleh berisi huruf, angka, underscore (_), tanda minus (-), dan titik (.).',
            'username.max' => 'Username maksimal 50 karakter.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $pengguna = Pengguna::create(array_merge($validated, ['role' => 'pelapor']));

        event(new Registered($pengguna));

        Auth::guard('pelapor')->login($pengguna);

        return redirect('/home');
    }

    /**
     * Show login form
     */
    public function showLogin()
    {
        return view('auth.pelapor.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('pelapor')->attempt($credentials)) {
            // Verify the user has pelapor role
            if (Auth::guard('pelapor')->user()->role !== 'pelapor') {
                Auth::guard('pelapor')->logout();
                return back()->withErrors([
                    'username' => 'Akun ini bukan pelapor.',
                ])->onlyInput('username');
            }

            $request->session()->regenerate();
            return redirect()->intended('/home');
        }

        return back()->withErrors([
            'username' => 'Username atau password tidak sesuai',
        ])->onlyInput('username');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::guard('pelapor')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
