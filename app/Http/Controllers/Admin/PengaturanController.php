<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Pengguna;
use App\Models\Komentar;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $stats = [
            'laporan' => Laporan::count(),
            'pengguna' => Pengguna::count(),
            'admin' => Pengguna::where('role', 'admin')->count(),
            'pelapor' => Pengguna::where('role', 'pelapor')->count(),
            'komentar' => Komentar::count(),
            'foto' => Foto::count(),
        ];

        // Get last backup info
        $lastBackup = null;
        $backupFiles = Storage::disk('local')->files('backups');
        if (!empty($backupFiles)) {
            $lastFile = end($backupFiles);
            $lastBackup = [
                'name' => basename($lastFile),
                'date' => date('d M Y H:i', Storage::disk('local')->lastModified($lastFile)),
                'size' => number_format(Storage::disk('local')->size($lastFile) / 1024, 1) . ' KB',
            ];
        }

        // Database info
        $dbInfo = [
            'driver' => config('database.default'),
            'database' => config('database.connections.' . config('database.default') . '.database'),
            'host' => config('database.connections.' . config('database.default') . '.host'),
        ];

        try {
            $dbInfo['status'] = DB::connection()->getPdo() ? 'Terhubung' : 'Gagal';
        } catch (\Exception $e) {
            $dbInfo['status'] = 'Error';
        }

        return view('admin.settings', compact('stats', 'lastBackup', 'dbInfo'));
    }

    public function backup()
    {
        try {
            $filename = 'backups/backup_' . date('Y-m-d_His') . '.sql';

            // Whitelist of allowed tables to prevent SQL injection
            $allowedTables = ['pengguna', 'kategori_fasum', 'laporan', 'foto', 'komentar'];
            $tables = $allowedTables;
            $sql = "-- SIFASUM Database Backup\n";
            $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";

            foreach ($tables as $table) {
                // Validate table name against whitelist (defense in depth)
                if (!in_array($table, $allowedTables)) {
                    continue;
                }
                
                $sql .= "-- Table: {$table}\n";

                // Get table structure using parameter binding
                $columns = DB::select("SHOW CREATE TABLE " . DB::raw("`{$table}`"));
                if (!empty($columns)) {
                    $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
                    $sql .= $columns[0]->{'Create Table'} . ";\n\n";
                }

                // Get table data
                $rows = DB::table($table)->get();
                foreach ($rows as $row) {
                    $values = [];
                    foreach ((array) $row as $value) {
                        if (is_null($value)) {
                            $values[] = 'NULL';
                        } else {
                            $values[] = "'" . addslashes($value) . "'";
                        }
                    }
                    $sql .= "INSERT INTO `{$table}` VALUES (" . implode(', ', $values) . ");\n";
                }
                $sql .= "\n";
            }

            Storage::disk('local')->put($filename, $sql);

            return response()->download(
                Storage::disk('local')->path($filename),
                basename($filename),
                ['Content-Type' => 'application/sql']
            )->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            return back()->with('error', 'Backup gagal: ' . $e->getMessage());
        }
    }
}
