<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('komentar')) {
            Schema::create('komentar', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_laporan');
                $table->unsignedBigInteger('id_pengguna')->nullable();
                $table->text('komentar');
                $table->timestamps();

                $table->foreign('id_laporan')->references('id')->on('laporan')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('komentar');
    }
};
