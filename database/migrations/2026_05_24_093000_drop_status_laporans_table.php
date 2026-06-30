<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('status_laporans')) {
            Schema::dropIfExists('status_laporans');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('status_laporans')) {
            Schema::create('status_laporans', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_laporan');
                $table->string('status');
                $table->text('catatan_admin')->nullable();
                $table->timestamps();
            });
        }
    }
};
