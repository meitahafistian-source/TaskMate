<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = [
        'pengguna_id',
        'mata_kuliah_id',
        'nama_tugas',
        'deskripsi',
        'deadline',
        'status',
        'progress',
    ];

    protected $casts = [
        'deadline' => 'date',
        'progress' => 'integer',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    public function revisi(): HasMany
    {
        return $this->hasMany(RevisiTugas::class, 'tugas_id')
            ->orderBy('nomor_revisi');
    }
}
