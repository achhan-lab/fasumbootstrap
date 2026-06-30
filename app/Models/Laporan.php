<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';

    protected $fillable = ['id_pengguna', 'id_kategori', 'deskripsi', 'lokasi_lat', 'lokasi_lng', 'status'];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriFasum::class, 'id_kategori');
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(Foto::class, 'id_laporan');
    }

    public function komentar(): HasMany
    {
        return $this->hasMany(Komentar::class, 'id_laporan');
    }

    /**
     * Get status statistics for a given query
     * Eliminates duplicate queries by counting all statuses in one method
     */
    public static function getStatusStats($query = null)
    {
        $q = $query ?? self::query();
        
        return [
            'total' => (clone $q)->count(),
            'menunggu' => (clone $q)->where('status', 'menunggu')->count(),
            'diproses' => (clone $q)->where('status', 'diproses')->count(),
            'selesai' => (clone $q)->where('status', 'selesai')->count(),
            'ditolak' => (clone $q)->where('status', 'ditolak')->count(),
        ];
    }
}
