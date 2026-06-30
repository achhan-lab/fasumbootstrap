<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Laporan;

class DashboardPelaporController extends Controller
{
    public function index()
    {
        $user = Auth::guard('pelapor')->user();
        $q = $user->laporans();

        $stats = Laporan::getStatusStats($q);

        $recentLaporans = $user->laporans()
            ->with('kategori', 'komentar')
            ->latest()
            ->take(5)
            ->get();

        return view('home', compact('stats', 'recentLaporans'));
    }
}
