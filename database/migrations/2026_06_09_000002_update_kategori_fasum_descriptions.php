<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update kategori descriptions to be more general (remove 'rusak' focus)
        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Jalan Rusak'],
            ['deskripsi' => 'Laporan kondisi jalan umum (berlubang, penumpukan tanah, atau permasalahan lainnya)']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Taman Rusak'],
            ['deskripsi' => 'Laporan kondisi fasilitas taman dan ruang hijau publik']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Lampu Jalan Mati'],
            ['deskripsi' => 'Laporan lampu penerangan jalan yang tidak berfungsi atau bermasalah']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Saluran Air Bocor'],
            ['deskripsi' => 'Laporan saluran air yang bocor, tersumbat, atau tidak berfungsi optimal']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Bangunan Rusak'],
            ['deskripsi' => 'Laporan kondisi bangunan fasilitas umum atau gedung publik']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Trotoar Rusak'],
            ['deskripsi' => 'Laporan kondisi trotoar atau jalur pejalan kaki di area umum']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Fasilitas Umum Rusak'],
            ['deskripsi' => 'Laporan berbagai fasilitas umum lainnya (bangku, tempat sampah, dll)']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Lainnya'],
            ['deskripsi' => 'Laporan masalah fasilitas umum lainnya yang tidak masuk kategori di atas']
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original descriptions
        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Jalan Rusak'],
            ['deskripsi' => 'Jalan umum yang berlubang atau rusak']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Taman Rusak'],
            ['deskripsi' => 'Fasilitas taman yang rusak/tidak terawat']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Lampu Jalan Mati'],
            ['deskripsi' => 'Lampu penerangan jalan yang liyum kembang']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Saluran Air Bocor'],
            ['deskripsi' => 'Saluran air yang bocor atau macet total']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Bangunan Rusak'],
            ['deskripsi' => 'Bangunan fasilitas umum yang mengalami kerusakan']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Trotoar Rusak'],
            ['deskripsi' => 'Trotoir yang perlu diperbaiki dan tidak aman untuk pejalan kaki']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Fasilitas Umum Rusak'],
            ['deskripsi' => 'Fasilitas umum lainnya yang rusak']
        );

        DB::table('kategori_fasum')->updateOrInsert(
            ['nama' => 'Lainnya'],
            ['deskripsi' => 'Kerusakan fasilitas umum lainnya']
        );
    }
};
