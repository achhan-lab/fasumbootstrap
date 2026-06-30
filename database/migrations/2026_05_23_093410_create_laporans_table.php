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
        if (Schema::hasTable('laporans')) {
            return;
        }

        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pelapor')->constrained('pelapors')->onDelete('cascade');
            $table->foreignId('id_kategori')->constrained('kategori_fasums')->onDelete('restrict');
            $table->text('deskripsi');
            $table->decimal('lokasi_lat', 10, 8);
            $table->decimal('lokasi_lng', 11, 8);
            $table->enum('prioritas', ['rendah', 'sedang', 'tinggi'])->default('sedang');
            $table->enum('status', ['baru', 'diproses', 'selesai'])->default('baru');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
