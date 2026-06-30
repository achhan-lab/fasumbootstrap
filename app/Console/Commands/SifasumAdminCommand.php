<?php

namespace App\Console\Commands;

use App\Models\Pengguna;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SifasumAdminCommand extends Command
{
    /**
     * Note: avoid passing password via --password in production because it can end up in shell history.
     */
    protected $signature = 'sifasum:admin
        {--wipe : Delete ALL existing admin accounts first}
        {--yes : Confirm destructive actions like --wipe}
        {--username= : Admin username (default: admin)}
        {--nama= : Admin display name (default: Administrator)}
        {--password= : Admin password (visible in shell history)}';

    protected $description = 'Create or reset a SIFASUM admin account';

    public function handle(): int
    {
        if ($this->option('wipe')) {
            if (!$this->option('yes')) {
                $this->error('Refusing to wipe admins without --yes.');
                $this->line('Run: php artisan sifasum:admin --wipe --yes [--username=...] [--nama=...] [--password=...]');
                return self::FAILURE;
            }

            Pengguna::where('role','admin')->delete();
        }

        $username = $this->option('username') ?: 'admin';
        $nama = $this->option('nama') ?: 'Administrator';

        $password = $this->option('password');
        if (!$password) {
            $password = Str::random(16);
            $this->warn('No --password provided. Generated a random password:');
            $this->line('  '.$password);
            $this->warn('Please change it after first login.');
        }

        $existing = Pengguna::query()
            ->where('role','admin')
            ->where('username', $username)
            ->first();

        if ($existing) {
            $existing->fill([
                'nama' => $nama,
                'username' => $username,
                'password' => Hash::make($password),
            ]);
            $existing->save();

            $this->info('Admin berhasil di-update.');
        } else {
            $new = Pengguna::create([
                'nama' => $nama,
                'username' => $username,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]);

            // Create admin mirror row if legacy admins table exists
            try {
                if (Schema::hasTable('admins') && !DB::table('admins')->where('id', $new->id)->exists()) {
                    DB::table('admins')->insert([
                        'id' => $new->id,
                        'nama' => $new->nama,
                        'username' => $new->username,
                        'password' => $new->password,
                        'created_at' => $new->created_at,
                        'updated_at' => $new->updated_at,
                    ]);
                }
            } catch (\Exception $e) {
                // ignore mirror failures
            }

            $this->info('Admin berhasil dibuat.');
        }

        $this->line('Login admin pakai:');
        $this->line('  Username: '.$username);

        return self::SUCCESS;
    }
}
