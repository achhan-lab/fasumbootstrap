<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\KategoriFasum;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanAdminController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');
        $kategoriFilter = $request->query('kategori');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $sortFilter = $request->query('sort', 'terbaru');

        $laporans = Laporan::with(['pengguna', 'kategori', 'komentar'])
            ->when($statusFilter, function ($query, $statusFilter) {
                return $query->where('status', $statusFilter);
            })
            ->when($kategoriFilter, function ($query, $kategoriFilter) {
                return $query->where('id_kategori', $kategoriFilter);
            })
            ->when($dateFrom, function ($query, $dateFrom) {
                return $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query, $dateTo) {
                return $query->whereDate('created_at', '<=', $dateTo);
            });

        // Apply sorting
        switch ($sortFilter) {
            case 'terlama':
                $laporans->oldest();
                break;
            case 'status':
                $laporans->orderBy('status')->orderBy('created_at', 'desc');
                break;
            default:
                $laporans->latest();
        }

        $laporans = $laporans->paginate(15);
        $kategoris = KategoriFasum::all();

        return view('admin.laporan.index', compact('laporans', 'statusFilter', 'kategoriFilter', 'dateFrom', 'dateTo', 'sortFilter', 'kategoris'));
    }

    public function show(Laporan $laporan)
    {
        $laporan->load(['pengguna', 'kategori', 'fotos']);
        // Load only comments with valid users at query level
        $laporan->setRelation('komentar',
            $laporan->komentar()
                ->with('pengguna')
                ->whereHas('pengguna')
                ->oldest()
                ->get()
        );

        return view('admin.laporan.show', compact('laporan'));
    }

    public function maps(Request $request)
    {
        $statusFilter = $request->query('status');
        $laporans = Laporan::with(['pengguna', 'kategori'])
            ->when($statusFilter, function ($query, $statusFilter) {
                return $query->where('status', $statusFilter);
            })
            ->whereBetween('lokasi_lat', [-11, 6])
            ->whereBetween('lokasi_lng', [95, 141])
            ->latest()
            ->get();

        return view('admin.laporan.maps', compact('laporans', 'statusFilter'));
    }

    public function dashboard()
    {
        $stats = Laporan::getStatusStats();
        
        // Unpack stats for view compatibility
        extract($stats);

        $recentLaporans = Laporan::with(['pengguna', 'kategori', 'komentar'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('total', 'menunggu', 'diproses', 'selesai', 'ditolak', 'recentLaporans'));
    }

    public function charts(Request $request)
    {
        $kategoriFilter = $request->query('kategori');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $kategoris = KategoriFasum::all();

        $base = Laporan::query()
            ->when($kategoriFilter, function ($q, $kat) {
                return $q->where('id_kategori', $kat);
            })
            ->when($dateFrom, function ($q, $d) {
                return $q->whereDate('created_at', '>=', $d);
            })
            ->when($dateTo, function ($q, $d) {
                return $q->whereDate('created_at', '<=', $d);
            });

        // Use getStatusStats to eliminate duplicate queries
        $stats = Laporan::getStatusStats($base);
        $total = $stats['total'];
        $menunggu = $stats['menunggu'];
        $diproses = $stats['diproses'];
        $selesai = $stats['selesai'];
        $ditolak = $stats['ditolak'];

        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $monthlyLabels = [];
        $monthlyValues = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->startOfMonth()->subMonths($i);
            $monthlyLabels[] = $monthNames[(int) $date->format('n')] . ' ' . $date->format('Y');

            $count = (clone $base)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $monthlyValues[] = $count;
        }

        return view('admin.charts', compact(
            'total', 'menunggu', 'diproses', 'selesai', 'ditolak',
            'monthlyLabels', 'monthlyValues', 'kategoris', 'kategoriFilter', 'dateFrom', 'dateTo'
        ));
    }

    public function update(Request $request, Laporan $laporan)
    {
        // Authorization check - only admins can update laporan status
        $this->authorize('changeStatus', $laporan);

        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,selesai,ditolak'],
        ]);

        $laporan->update(['status' => $validated['status']]);

        return redirect()->route('admin.laporan.show', $laporan)->with('success', 'Status laporan berhasil diperbarui.');
    }
}
