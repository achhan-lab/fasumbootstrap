<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove unused "prioritas" column
        if (Schema::hasTable('laporans') && Schema::hasColumn('laporans', 'prioritas')) {
            Schema::table('laporans', function (Blueprint $table) {
                $table->dropColumn('prioritas');
            });
        }

        $driver = DB::connection()->getDriverName();

        // Update enum values: baru -> menunggu
        if ($driver === 'mysql') {
            // Temporarily allow both values to avoid constraint violations during update.
            DB::statement("ALTER TABLE `laporans` MODIFY `status` ENUM('baru','menunggu','diproses','selesai') NOT NULL DEFAULT 'menunggu'");
            DB::statement("UPDATE `laporans` SET `status` = 'menunggu' WHERE `status` = 'baru'");
            DB::statement("ALTER TABLE `laporans` MODIFY `status` ENUM('menunggu','diproses','selesai') NOT NULL DEFAULT 'menunggu'");

            if (Schema::hasTable('status_laporans') && Schema::hasColumn('status_laporans', 'status')) {
                DB::statement("ALTER TABLE `status_laporans` MODIFY `status` ENUM('baru','menunggu','diproses','selesai') NOT NULL");
                DB::statement("UPDATE `status_laporans` SET `status` = 'menunggu' WHERE `status` = 'baru'");
                DB::statement("ALTER TABLE `status_laporans` MODIFY `status` ENUM('menunggu','diproses','selesai') NOT NULL");
            }

            return;
        }

        // Fallback for other drivers: store as string and update values.
        if (Schema::hasTable('laporans') && Schema::hasColumn('laporans', 'status')) {
            DB::table('laporans')->where('status', 'baru')->update(['status' => 'menunggu']);
        }

        if (Schema::hasTable('status_laporans') && Schema::hasColumn('status_laporans', 'status')) {
            DB::table('status_laporans')->where('status', 'baru')->update(['status' => 'menunggu']);
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        // Restore prioritas (best-effort)
        if (Schema::hasTable('laporans') && !Schema::hasColumn('laporans', 'prioritas')) {
            Schema::table('laporans', function (Blueprint $table) {
                $table->enum('prioritas', ['rendah', 'sedang', 'tinggi'])->default('sedang')->after('lokasi_lng');
            });
        }

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `laporans` MODIFY `status` ENUM('baru','diproses','selesai') NOT NULL DEFAULT 'baru'");
            DB::statement("UPDATE `laporans` SET `status` = 'baru' WHERE `status` = 'menunggu'");

            if (Schema::hasTable('status_laporans') && Schema::hasColumn('status_laporans', 'status')) {
                DB::statement("ALTER TABLE `status_laporans` MODIFY `status` ENUM('baru','diproses','selesai') NOT NULL");
                DB::statement("UPDATE `status_laporans` SET `status` = 'baru' WHERE `status` = 'menunggu'");
            }

            return;
        }

        if (Schema::hasTable('laporans') && Schema::hasColumn('laporans', 'status')) {
            DB::table('laporans')->where('status', 'menunggu')->update(['status' => 'baru']);
        }

        if (Schema::hasTable('status_laporans') && Schema::hasColumn('status_laporans', 'status')) {
            DB::table('status_laporans')->where('status', 'menunggu')->update(['status' => 'baru']);
        }
    }
};
