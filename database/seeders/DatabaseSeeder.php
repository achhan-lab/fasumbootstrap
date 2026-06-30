<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed categories and dummy users/reports
        $this->call(KategoriFasumSeeder::class);
        $this->call(PelaporSeeder::class);
        $this->call(LaporanSeeder::class);

        // Seed default admin account into Pengguna
        Pengguna::firstOrCreate([
            'username' => 'admin',
        ], [
            'nama' => 'Administrator',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
        // ensure legacy admins table has a mirror for FK/compatibility
        try {
            if (Schema::hasTable('admins')) {
                $admin = Pengguna::where('username','admin')->first();
                if ($admin && !DB::table('admins')->where('id',$admin->id)->exists()) {
                    DB::table('admins')->insert(['id'=>$admin->id,'nama'=>$admin->nama,'username'=>$admin->username,'password'=>$admin->password,'created_at'=>$admin->created_at,'updated_at'=>$admin->updated_at]);
                }
            }
        } catch (\Exception $e) {
            // ignore
        }
    }
}
