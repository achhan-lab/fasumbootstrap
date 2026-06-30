<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengguna extends Authenticatable
{
    use HasFactory;

    protected $table = 'pengguna';

    protected $fillable = ['nama', 'username', 'password', 'role', 'kontak'];
    protected $hidden = ['password'];

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_pengguna');
    }

    public function komentar(): HasMany
    {
        return $this->hasMany(Komentar::class, 'id_pengguna');
    }
}
