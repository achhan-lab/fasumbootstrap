<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    public function store(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'komentar' => ['required', 'string', 'max:1000'],
        ]);

        // Determine authenticated user id (pelapor or admin)
        $userId = Auth::guard('pelapor')->id() ?? Auth::guard('admin')->id() ?? null;

        Komentar::create([
            'id_laporan' => $laporan->id,
            'id_pengguna' => $userId,
            'komentar' => $validated['komentar'],
        ]);

        // Redirect based on which route was used (not which guards are active)
        $routeName = $request->route()->getName();
        if (str_starts_with($routeName, 'admin.')) {
            return redirect()->route('admin.laporan.show', $laporan)->with('success', 'Komentar berhasil ditambahkan.');
        }

        return redirect()->route('lapor.show', $laporan)->with('success', 'Komentar berhasil ditambahkan.');
    }
}
