<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilPelaporController extends Controller
{
    public function edit()
    {
        $pelapor = Auth::guard('pelapor')->user();

        return view('auth.pelapor.edit', compact('pelapor'));
    }

    public function update(Request $request)
    {
        $pelapor = Auth::guard('pelapor')->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:pengguna,username,' . $pelapor->id],
            'kontak' => ['nullable', 'string'],
            'password' => ['nullable', 'confirmed'],
        ]);

        $pelapor->nama = $validated['nama'];
        $pelapor->username = $validated['username'];
        $pelapor->kontak = $validated['kontak'] ?? $pelapor->kontak;
        if (!empty($validated['password'])) {
            $pelapor->password = Hash::make($validated['password']);
        }

        $pelapor->save();

        return redirect()->route('pelapor.profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
