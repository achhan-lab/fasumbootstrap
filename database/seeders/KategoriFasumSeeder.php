<?php

namespace Database\Seeders;

use App\Models\KategoriFasum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriFasumSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            [
                'nama' => 'Jalan Rusak',
                'deskripsi' => 'Jalan berlubang, retak, atau amblas',
            ],
            [
                'nama' => 'Taman & Hijauan',
                'deskripsi' => 'Taman, pohon, atau tanaman hias rusak/tidak terawat',
            ],
            [
                'nama' => 'Lampu Jalan Mati',
                'deskripsi' => 'Penerangan jalan umum yang tidak berfungsi',
            ],
            [
                'nama' => 'Saluran Air',
                'deskripsi' => 'Got/saluran air tersumbat, bocor, atau meluap',
            ],
            [
                'nama' => 'Fasilitas Umum',
                'deskripsi' => 'Gedung, halte, pos, atau bangunan publik rusak',
            ],
            [
                'nama' => 'Trotoar Rusak',
                'deskripsi' => 'Trotoar pecah, tidak rata, atau terhalang',
            ],
            [
                'nama' => 'Rambu Jalan',
                'deskripsi' => 'Rambu, marka jalan, atau traffic light rusak',
            ],
            [
                'nama' => 'Lainnya',
                'deskripsi' => 'Kerusakan fasilitas umum yang tidak tercantum di atas',
            ],
        ];

        foreach ($kategoris as $kategori) {
            KategoriFasum::updateOrCreate(
                ['nama' => $kategori['nama']],
                ['deskripsi' => $kategori['deskripsi']]
            );
        }
    }
}
