<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

class PelaporSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pelapors = [
            [
                'nama' => 'Budi Santoso',
                'username' => 'budi',
                'password' => Hash::make('password123'),
                'kontak' => '081234567801',
            ],
            [
                'nama' => 'Siti Aminah',
                'username' => 'siti',
                'password' => Hash::make('password123'),
                'kontak' => '081234567802',
            ],
            [
                'nama' => 'Rizky Pratama',
                'username' => 'rizky',
                'password' => Hash::make('password123'),
                'kontak' => '081234567803',
            ],
            [
                'nama' => 'Dewi Lestari',
                'username' => 'dewi',
                'password' => Hash::make('password123'),
                'kontak' => '081234567804',
            ],
            [
                'nama' => 'Andi Wijaya',
                'username' => 'andi',
                'password' => Hash::make('password123'),
                'kontak' => '081234567805',
            ],
        ];

        foreach ($pelapors as $pelapor) {
            $peng = Pengguna::firstOrCreate(['username' => $pelapor['username']], array_merge($pelapor, ['role' => 'pelapor']));
            // create legacy pelapor mirror if table exists
            try {
                if (Schema::hasTable('pelapor') && !DB::table('pelapor')->where('id', $peng->id)->exists()) {
                    DB::table('pelapor')->insert([
                        'id' => $peng->id,
                        'nama' => $peng->nama,
                        'username' => $peng->username,
                        'password' => $peng->password,
                        'kontak' => $peng->kontak ?? null,
                        'created_at' => $peng->created_at ?? now(),
                        'updated_at' => $peng->updated_at ?? now(),
                    ]);
                }
            } catch (\Exception $e) {
                // ignore
            }
        }
    }
}