<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('buktis')) {
            return;
        }

        Schema::create('buktis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan')->constrained('laporans')->onDelete('cascade');
            $table->string('tipe_file');
            $table->string('path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buktis');
    }
};
