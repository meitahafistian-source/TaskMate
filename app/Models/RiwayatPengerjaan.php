<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPengerjaan extends Model
{
    protected $table = 'riwayat_pengerjaan';

    protected $fillable = [
        'pengguna_id',
        'tugas_id',
        'nama_tugas',
        'status',
        'tanggal_pengerjaan',
    ];

    protected $casts = [
        'tanggal_pengerjaan' => 'datetime',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function tugas(): BelongsTo
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }
}
