<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $db = DB::getPdo();

        // helper to check if a constraint already exists
        $constraintExists = function($table, $column) {
            $res = DB::select("SELECT CONSTRAINT_NAME as fk FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?", [$table, $column]);
            return !empty($res);
        };

        // laporan.id_pengguna -> pengguna.id
        if (Schema::hasTable('laporan') && Schema::hasColumn('laporan','id_pengguna') && Schema::hasTable('pengguna')) {
            if (!$constraintExists('laporan','id_pengguna')) {
                DB::statement("ALTER TABLE `laporan` ADD CONSTRAINT `fk_laporan_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            }
        }

        // laporan.id_kategori -> kategori_fasum.id
        if (Schema::hasTable('laporan') && Schema::hasColumn('laporan','id_kategori') && Schema::hasTable('kategori_fasum')) {
            if (!$constraintExists('laporan','id_kategori')) {
                DB::statement("ALTER TABLE `laporan` ADD CONSTRAINT `fk_laporan_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_fasum` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE");
            }
        }

        // foto.id_laporan -> laporan.id
        if (Schema::hasTable('foto') && Schema::hasColumn('foto','id_laporan') && Schema::hasTable('laporan')) {
            if (!$constraintExists('foto','id_laporan')) {
                DB::statement("ALTER TABLE `foto` ADD CONSTRAINT `fk_foto_laporan` FOREIGN KEY (`id_laporan`) REFERENCES `laporan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            }
        }

        // komentar.id_laporan -> laporan.id
        if (Schema::hasTable('komentar') && Schema::hasColumn('komentar','id_laporan') && Schema::hasTable('laporan')) {
            if (!$constraintExists('komentar','id_laporan')) {
                DB::statement("ALTER TABLE `komentar` ADD CONSTRAINT `fk_komentar_laporan` FOREIGN KEY (`id_laporan`) REFERENCES `laporan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            }
        }

        // komentar.id_pengguna -> pengguna.id
        if (Schema::hasTable('komentar') && Schema::hasColumn('komentar','id_pengguna') && Schema::hasTable('pengguna')) {
            if (!$constraintExists('komentar','id_pengguna')) {
                DB::statement("ALTER TABLE `komentar` ADD CONSTRAINT `fk_komentar_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL ON UPDATE CASCADE");
            }
        }
    }

    public function down(): void
    {
        // drop constraints if exist
        try { if (Schema::hasTable('komentar')) DB::statement('ALTER TABLE `komentar` DROP FOREIGN KEY `fk_komentar_pengguna`'); } catch (\Exception $e) {}
        try { if (Schema::hasTable('komentar')) DB::statement('ALTER TABLE `komentar` DROP FOREIGN KEY `fk_komentar_laporan`'); } catch (\Exception $e) {}
        try { if (Schema::hasTable('foto')) DB::statement('ALTER TABLE `foto` DROP FOREIGN KEY `fk_foto_laporan`'); } catch (\Exception $e) {}
        try { if (Schema::hasTable('laporan')) DB::statement('ALTER TABLE `laporan` DROP FOREIGN KEY `fk_laporan_kategori`'); } catch (\Exception $e) {}
        try { if (Schema::hasTable('laporan')) DB::statement('ALTER TABLE `laporan` DROP FOREIGN KEY `fk_laporan_pengguna`'); } catch (\Exception $e) {}
    }
};
