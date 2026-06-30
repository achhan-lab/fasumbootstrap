<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pelapor') && Schema::hasColumn('pelapor', 'alamat')) {
            Schema::table('pelapor', function (Blueprint $table) {
                $table->dropColumn('alamat');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pelapor') && !Schema::hasColumn('pelapor', 'alamat')) {
            Schema::table('pelapor', function (Blueprint $table) {
                $table->text('alamat')->nullable();
            });
        }
    }
};
