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
        if (Schema::hasTable('status_laporans')) {
            return;
        }

        Schema::create('status_laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan')->constrained('laporans')->onDelete('cascade');
            $table->enum('status', ['baru', 'diproses', 'selesai']);
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_laporans');
    }
};
