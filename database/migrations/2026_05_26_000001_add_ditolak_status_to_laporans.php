<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            // Update status enum to include 'ditolak'
            DB::statement("ALTER TABLE `laporan` MODIFY `status` ENUM('menunggu','diproses','selesai','ditolak') NOT NULL DEFAULT 'menunggu'");
        } else {
            // For other databases, just add the column if needed
            // SQLite doesn't support ENUM, so this is handled at application level
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `laporan` MODIFY `status` ENUM('menunggu','diproses','selesai') NOT NULL DEFAULT 'menunggu'");
        }
    }
};
