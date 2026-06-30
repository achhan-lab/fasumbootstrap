<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Komentar extends Model
{
    use HasFactory;

    protected $table = 'komentar';

    protected $fillable = ['id_laporan', 'id_pengguna', 'komentar'];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'id_laporan');
    }

    public function pengguna(): BelongsTo
    {
        // Unified pengguna relation
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }
}
