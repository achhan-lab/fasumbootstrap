<?php

namespace Database\Seeders;

use App\Models\KategoriFasum;
use App\Models\Laporan;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pelapors = Pengguna::where('role','pelapor')->orderBy('id')->get();
        $kategoris = KategoriFasum::orderBy('id')->get();

        if ($pelapors->isEmpty() || $kategoris->isEmpty()) {
            return;
        }

        $laporans = [
            [
                'judul' => 'Jalan berlubang di depan sekolah',
                'deskripsi' => 'Permukaan jalan berlubang cukup dalam di depan sekolah dasar dan membahayakan pengendara motor.',
                'kategori' => 'Jalan Rusak',
                'pelapor' => 'budi',
                'status' => 'menunggu',
                'lokasi_lat' => -6.20000000,
                'lokasi_lng' => 106.81666600,
            ],
            [
                'judul' => 'Lampu jalan mati di pertigaan',
                'deskripsi' => 'Lampu penerangan jalan padam total pada malam hari sehingga area menjadi gelap.',
                'kategori' => 'Lampu Jalan Mati',
                'pelapor' => 'siti',
                'status' => 'diproses',
                'lokasi_lat' => -6.20150000,
                'lokasi_lng' => 106.81820000,
            ],
            [
                'judul' => 'Saluran air tersumbat di pasar',
                'deskripsi' => 'Got di area pasar tersumbat sampah dan mulai meluap saat hujan deras.',
                'kategori' => 'Saluran Air Bocor',
                'pelapor' => 'rizky',
                'status' => 'selesai',
                'lokasi_lat' => -6.20310000,
                'lokasi_lng' => 106.81950000,
            ],
            [
                'judul' => 'Trotoar retak dekat terminal',
                'deskripsi' => 'Trotoar retak dan sebagian permukaannya terangkat, menyulitkan pejalan kaki.',
                'kategori' => 'Trotoar Rusak',
                'pelapor' => 'dewi',
                'status' => 'menunggu',
                'lokasi_lat' => -6.20500000,
                'lokasi_lng' => 106.82070000,
            ],
            [
                'judul' => 'Taman kota tidak terawat',
                'deskripsi' => 'Rumput tinggi, sampah berserakan, dan beberapa bangku taman rusak.',
                'kategori' => 'Taman Rusak',
                'pelapor' => 'andi',
                'status' => 'diproses',
                'lokasi_lat' => -6.20740000,
                'lokasi_lng' => 106.82190000,
            ],
            [
                'judul' => 'Rambu lalu lintas pudar',
                'deskripsi' => 'Tulisan dan warna pada rambu lalu lintas sudah pudar sehingga sulit dibaca.',
                'kategori' => 'Tanda Jalan Rusak',
                'pelapor' => 'budi',
                'status' => 'menunggu',
                'lokasi_lat' => -6.20890000,
                'lokasi_lng' => 106.82310000,
            ],
            [
                'judul' => 'Bangunan fasilitas umum retak',
                'deskripsi' => 'Dinding fasilitas umum mengalami retakan pada beberapa bagian dan perlu dicek segera.',
                'kategori' => 'Bangunan Rusak',
                'pelapor' => 'siti',
                'status' => 'selesai',
                'lokasi_lat' => -6.21020000,
                'lokasi_lng' => 106.82440000,
            ],
            [
                'judul' => 'Trotoar licin setelah hujan',
                'deskripsi' => 'Permukaan trotoar menjadi licin karena genangan dan lumut, rawan membuat orang terpeleset.',
                'kategori' => 'Trotoar Rusak',
                'pelapor' => 'rizky',
                'status' => 'diproses',
                'lokasi_lat' => -6.21160000,
                'lokasi_lng' => 106.82580000,
            ],
            [
                'judul' => 'Got bocor di gang perumahan',
                'deskripsi' => 'Air merembes dari got di pinggir gang dan merusak area sekitar.',
                'kategori' => 'Saluran Air Bocor',
                'pelapor' => 'dewi',
                'status' => 'menunggu',
                'lokasi_lat' => -6.21300000,
                'lokasi_lng' => 106.82720000,
            ],
            [
                'judul' => 'Jalan akses komplek berlubang',
                'deskripsi' => 'Banyak lubang kecil dan besar pada jalan akses komplek sehingga perlu perbaikan lapisan aspal.',
                'kategori' => 'Jalan Rusak',
                'pelapor' => 'andi',
                'status' => 'selesai',
                'lokasi_lat' => -6.21450000,
                'lokasi_lng' => 106.82850000,
            ],
        ];

        foreach ($laporans as $index => $laporanData) {
            $pelapor = $pelapors->firstWhere('username', $laporanData['pelapor']) ?? $pelapors->get($index % $pelapors->count());
            $kategori = $kategoris->firstWhere('nama', $laporanData['kategori']) ?? $kategoris->first();

            $laporan = Laporan::firstOrCreate(
                [
                    'id_pengguna' => $pelapor->id,
                    'id_kategori' => $kategori->id,
                    'deskripsi' => $laporanData['deskripsi'],
                ],
                [
                    'lokasi_lat' => $laporanData['lokasi_lat'],
                    'lokasi_lng' => $laporanData['lokasi_lng'],
                    'status' => $laporanData['status'],
                ]
            );

            // No status history created — `laporans.status` holds current status.
        }
    }
}