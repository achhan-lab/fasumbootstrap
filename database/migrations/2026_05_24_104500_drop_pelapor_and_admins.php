<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop foreign key constraint and column id_pelapor on laporan if present
        if (Schema::hasTable('laporan') && Schema::hasColumn('laporan', 'id_pelapor')) {
            // Try to find the FK name in information_schema (handles non-standard FK names)
            try {
                $fk = \Illuminate\Support\Facades\DB::select("SELECT CONSTRAINT_NAME as fk FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='laporan' AND COLUMN_NAME='id_pelapor'");
                if (!empty($fk) && !empty($fk[0]->fk)) {
                    $fkName = $fk[0]->fk;
                    \Illuminate\Support\Facades\DB::statement("ALTER TABLE `laporan` DROP FOREIGN KEY `".$fkName."`");
                }
            } catch (\Exception $e) {
                // ignore
            }

            Schema::table('laporan', function (Blueprint $table) {
                try {
                    $table->dropColumn('id_pelapor');
                } catch (\Exception $e) {
                    // ignore
                }
            });
        }

        // Drop legacy pelapor and admins tables if they exist
        if (Schema::hasTable('pelapor')) {
            Schema::dropIfExists('pelapor');
        }

        if (Schema::hasTable('admins')) {
            Schema::dropIfExists('admins');
        }
    }

    public function down(): void
    {
        // We do not attempt to fully restore dropped tables here.
        // If needed, recreate tables manually.
    }
};
