<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriFasum extends Model
{
    use HasFactory;

    protected $table = 'kategori_fasum';

    protected $fillable = ['nama', 'deskripsi'];

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_kategori');
    }
}
