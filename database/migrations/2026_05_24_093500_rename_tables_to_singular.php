<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rename plural tables to singular if present
        if (Schema::hasTable('fotos') && !Schema::hasTable('foto')) {
            Schema::rename('fotos', 'foto');
        }

        if (Schema::hasTable('laporans') && !Schema::hasTable('laporan')) {
            Schema::rename('laporans', 'laporan');
        }

        if (Schema::hasTable('kategori_fasums') && !Schema::hasTable('kategori_fasum')) {
            Schema::rename('kategori_fasums', 'kategori_fasum');
        }

        if (Schema::hasTable('pelapors') && !Schema::hasTable('pelapor')) {
            Schema::rename('pelapors', 'pelapor');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('foto') && !Schema::hasTable('fotos')) {
            Schema::rename('foto', 'fotos');
        }

        if (Schema::hasTable('laporan') && !Schema::hasTable('laporans')) {
            Schema::rename('laporan', 'laporans');
        }

        if (Schema::hasTable('kategori_fasum') && !Schema::hasTable('kategori_fasums')) {
            Schema::rename('kategori_fasum', 'kategori_fasums');
        }

        if (Schema::hasTable('pelapor') && !Schema::hasTable('pelapors')) {
            Schema::rename('pelapor', 'pelapors');
        }
    }
};
