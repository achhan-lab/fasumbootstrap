<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pengguna')) {
            Schema::create('pengguna', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('username')->unique();
                $table->string('password');
                $table->enum('role', ['pelapor', 'admin'])->default('pelapor');
                $table->string('kontak')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });
        }

        // Copy pelapor -> pengguna (preserve id when possible)
        if (Schema::hasTable('pelapor')) {
            $pelapors = DB::table('pelapor')->get();
            foreach ($pelapors as $p) {
                // Skip if username already exists in pengguna
                $exists = DB::table('pengguna')->where('username', $p->username)->orWhere('id', $p->id)->first();
                if ($exists) {
                    continue;
                }
                DB::table('pengguna')->insert([
                    'id' => $p->id,
                    'nama' => $p->nama,
                    'username' => $p->username,
                    'password' => $p->password,
                    'role' => 'pelapor',
                    'kontak' => $p->kontak ?? null,
                    'created_at' => $p->created_at ?? now(),
                    'updated_at' => $p->updated_at ?? now(),
                ]);
            }
        }

        // Copy admins -> pengguna (preserve id if not colliding, otherwise insert and record mapping)
        $adminIdMap = []; // old_admin_id => new_pengguna_id
        if (Schema::hasTable('admins')) {
            $admins = DB::table('admins')->get();
            foreach ($admins as $a) {
                $collision = DB::table('pengguna')->where('id', $a->id)->first();
                $usernameExists = DB::table('pengguna')->where('username', $a->username)->first();
                if (!$collision && !$usernameExists) {
                    DB::table('pengguna')->insert([
                        'id' => $a->id,
                        'nama' => $a->nama,
                        'username' => $a->username,
                        'password' => $a->password,
                        'role' => 'admin',
                        'created_at' => $a->created_at ?? now(),
                        'updated_at' => $a->updated_at ?? now(),
                    ]);
                    $adminIdMap[$a->id] = $a->id;
                } else {
                    // Insert and get new id
                    $newId = DB::table('pengguna')->insertGetId([
                        'nama' => $a->nama,
                        'username' => $a->username . '_migrated_' . uniqid(),
                        'password' => $a->password,
                        'role' => 'admin',
                        'created_at' => $a->created_at ?? now(),
                        'updated_at' => $a->updated_at ?? now(),
                    ]);
                    $adminIdMap[$a->id] = $newId;
                }
            }
        }

        // Update laporan references: id_pelapor -> id_pengguna when necessary
        if (Schema::hasTable('laporan')) {
            if (Schema::hasColumn('laporan', 'id_pelapor') && !Schema::hasColumn('laporan', 'id_pengguna')) {
                Schema::table('laporan', function (Blueprint $table) {
                    $table->unsignedBigInteger('id_pengguna')->nullable()->after('id');
                });
                DB::table('laporan')->update(['id_pengguna' => DB::raw('id_pelapor')]);
                // Note: do not drop id_pelapor here to allow verification; user can drop later.
            }

            // Update ditangani_oleh admin ids if mapping exists and column present
            if (!empty($adminIdMap) && Schema::hasColumn('laporan', 'ditangani_oleh')) {
                foreach ($adminIdMap as $old => $new) {
                    DB::table('laporan')->where('ditangani_oleh', $old)->update(['ditangani_oleh' => $new]);
                }
            }
        }

        // Update komentar id_pengguna mapping if needed (admins moved)
        if (Schema::hasTable('komentar') && !empty($adminIdMap)) {
            foreach ($adminIdMap as $old => $new) {
                DB::table('komentar')->where('id_pengguna', $old)->update(['id_pengguna' => $new]);
            }
        }
    }

    public function down(): void
    {
        // We won't attempt to revert complex data migration automatically
        if (Schema::hasTable('pengguna')) {
            Schema::dropIfExists('pengguna');
        }
    }
};
