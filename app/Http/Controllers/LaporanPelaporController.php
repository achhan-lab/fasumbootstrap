<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\KategoriFasum;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanPelaporController extends Controller
{
    /**
     * Show the form to create a new report
     */
    public function create()
    {
        $kategoris = KategoriFasum::all();
        return view('lapor.create', compact('kategoris'));
    }

    /**
     * Store a newly created report in database
     */
    public function store(Request $request)
    {
        // Enforce coordinates to be inside Indonesia bounding box to avoid fake/outsider reports
        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori_fasum,id'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            // Indonesia approx bounds: lat -11 .. 6, lng 95 .. 141
            'lokasi_lat' => ['required', 'numeric', 'between:-11,6'],
            'lokasi_lng' => ['required', 'numeric', 'between:95,141'],
            'foto' => ['nullable', 'array', 'max:5'],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png', 'max:1024'],
        ], [
            'lokasi_lat.between' => 'Koordinat latitude harus berada di wilayah Indonesia.',
            'lokasi_lng.between' => 'Koordinat longitude harus berada di wilayah Indonesia.',
        ]);

        // Create the report
        $data = [
            'id_pengguna' => Auth::guard('pelapor')->id(),
            'id_kategori' => $validated['id_kategori'],
            'deskripsi' => $validated['deskripsi'],
            'lokasi_lat' => $validated['lokasi_lat'],
            'lokasi_lng' => $validated['lokasi_lng'],
            'status' => 'menunggu',
        ];

        $laporan = Laporan::create($data);


        // Handle file upload if provided
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $index => $file) {
                try {
                    // Validate file is actually uploaded and not corrupted
                    if (!$file->isValid()) {
                        \Log::warning('Invalid file upload: ' . $file->getClientOriginalName());
                        continue;
                    }

                    $filename = sprintf('laporan_%d_%s_%d.%s', $laporan->id, now()->format('YmdHis'), $index + 1, $file->getClientOriginalExtension());
                    $path = $file->storeAs('laporan', $filename, 'public');

                    // Verify file actually exists before saving to DB
                    if (!Storage::disk('public')->exists($path)) {
                        \Log::error('File storage failed for: ' . $filename);
                        continue;
                    }

                    // Set proper file permissions (readable by all)
                    $fullPath = Storage::disk('public')->path($path);
                    @chmod($fullPath, 0644);

                    Foto::create([
                        'id_laporan' => $laporan->id,
                        'path' => $path,
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Foto upload error in store: ' . $e->getMessage());
                    continue;
                }
            }
        }

        return redirect()->route('home')->with('success', 'Laporan berhasil dibuat! ID: ' . $laporan->id);
    }

    /**
     * Show all reports for map view
     */
    public function maps()
    {
        $userId = Auth::guard('pelapor')->id();

        $laporans = Laporan::with('kategori', 'pengguna')
            ->whereBetween('lokasi_lat', [-11, 6])
            ->whereBetween('lokasi_lng', [95, 141])
            ->where(function ($q) use ($userId) {
                // Show all non-rejected reports to everyone
                $q->where('status', '!=', 'ditolak')
                  // Also show rejected reports only if owned by the current user
                  ->orWhere(function ($q2) use ($userId) {
                      $q2->where('status', 'ditolak')
                          ->where('id_pengguna', $userId);
                  });
            })
            ->get();

        $excludedCount = Laporan::where(function ($q) {
            $q->where('lokasi_lat', '<', -11)
                ->orWhere('lokasi_lat', '>', 6)
                ->orWhere('lokasi_lng', '<', 95)
                ->orWhere('lokasi_lng', '>', 141);
        })->count();

        return view('lapor.maps', compact('laporans', 'excludedCount'));
    }

    /**
     * Show a single report detail for the authenticated pelapor.
     */
    public function show(Laporan $laporan)
    {
        $laporan->load(['kategori', 'pengguna', 'fotos']);

        return view('lapor.show', compact('laporan'));
    }

    /**
     * Delete a photo from the report
     */
    public function deleteFoto(Laporan $laporan, Foto $foto)
    {
        // Check if photo belongs to this report
        if ($foto->id_laporan !== $laporan->id) {
            abort(403, 'Unauthorized');
        }

        // Check if user is the report owner
        if (Auth::guard('pelapor')->id() !== $laporan->id_pengguna) {
            abort(403, 'Unauthorized');
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($foto->path)) {
            Storage::disk('public')->delete($foto->path);
        }

        // Delete photo record
        $foto->delete();

        return redirect()->route('lapor.show', $laporan)->with('success', 'Foto berhasil dihapus.');
    }

    /**
     * Upload photos to an existing report
     */
    public function uploadFoto(Request $request, Laporan $laporan)
    {
        // Check if user is the report owner
        if (Auth::guard('pelapor')->id() !== $laporan->id_pengguna) {
            abort(403, 'Unauthorized');
        }

        $photoCount = $laporan->fotos->count();

        // Check if already at max
        if ($photoCount >= 5) {
            return redirect()->route('lapor.show', $laporan)->with('error', 'Laporan sudah memiliki 5 foto.');
        }

        $validated = $request->validate([
            'foto' => ['required', 'array'],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png', 'max:1024'],
        ]);

        $uploadedCount = 0;
        $failedCount = 0;

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $index => $file) {
                // Check limit before each upload
                if ($laporan->fotos()->count() >= 5) {
                    $failedCount++;
                    continue;
                }

                try {
                    // Validate file is actually uploaded and not corrupted
                    if (!$file->isValid()) {
                        \Log::warning('Invalid file upload: ' . $file->getClientOriginalName());
                        $failedCount++;
                        continue;
                    }

                    $filename = sprintf(
                        'laporan_%d_%s_%d.%s',
                        $laporan->id,
                        now()->format('YmdHis'),
                        $photoCount + $uploadedCount + 1,
                        $file->getClientOriginalExtension()
                    );

                    // Store file
                    $path = $file->storeAs('laporan', $filename, 'public');

                    // Verify file actually exists before saving to DB
                    if (!Storage::disk('public')->exists($path)) {
                        \Log::error('File storage failed for: ' . $filename);
                        $failedCount++;
                        continue;
                    }

                    // Set proper file permissions (readable by all)
                    $fullPath = Storage::disk('public')->path($path);
                    @chmod($fullPath, 0644);

                    // Create foto record only if file exists
                    Foto::create([
                        'id_laporan' => $laporan->id,
                        'path' => $path,
                    ]);

                    $uploadedCount++;
                } catch (\Exception $e) {
                    \Log::error('Foto upload error: ' . $e->getMessage());
                    $failedCount++;
                }
            }
        }

        $message = "$uploadedCount foto berhasil diunggah.";
        if ($failedCount > 0) {
            $message .= " ($failedCount foto gagal atau melebihi limit)";
        }

        return redirect()->route('lapor.show', $laporan)->with('success', $message);
    }

    /**
     * Delete a report (owner only)
     */
    public function destroy(Laporan $laporan)
    {
        // Only the report owner can delete
        if (Auth::guard('pelapor')->id() !== $laporan->id_pengguna) {
            abort(403, 'Unauthorized');
        }

        // Delete all associated photos from storage
        foreach ($laporan->fotos as $foto) {
            if (Storage::disk('public')->exists($foto->path)) {
                Storage::disk('public')->delete($foto->path);
            }
        }

        // Delete report
        $laporan->delete();

        return redirect()->route('home')->with('success', 'Laporan berhasil dihapus.');
    }

    /**
     * Get all reports as JSON for public map API
     */
    public function getReports()
    {
        $laporans = Laporan::with('kategori')
            ->whereBetween('lokasi_lat', [-11, 6])
            ->whereBetween('lokasi_lng', [95, 141])
            ->where('status', '!=', 'ditolak')
            ->get()
            ->map(function ($laporan) {
                return [
                    'id' => $laporan->id,
                    'lat' => (float) $laporan->lokasi_lat,
                    'lng' => (float) $laporan->lokasi_lng,
                    'kategori' => $laporan->kategori->nama,
                    'status' => $laporan->status,
                    'tanggal' => $laporan->created_at->format('d/m/Y'),
                ];
            });

        return response()->json($laporans);
    }
}
