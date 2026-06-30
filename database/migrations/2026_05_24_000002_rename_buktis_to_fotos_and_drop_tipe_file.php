<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('buktis') && !Schema::hasTable('fotos')) {
            Schema::rename('buktis', 'fotos');
        }

        if (Schema::hasTable('fotos') && Schema::hasColumn('fotos', 'tipe_file')) {
            Schema::table('fotos', function (Blueprint $table) {
                $table->dropColumn('tipe_file');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('fotos') && !Schema::hasColumn('fotos', 'tipe_file')) {
            Schema::table('fotos', function (Blueprint $table) {
                $table->string('tipe_file')->default('image/jpeg')->after('id_laporan');
            });
        }

        if (Schema::hasTable('fotos') && !Schema::hasTable('buktis')) {
            Schema::rename('fotos', 'buktis');
        }
    }
};
