<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengguna extends Authenticatable implements CanResetPassword
{
    use CanResetPasswordTrait, Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'nama_pengguna',
        'email',
        'password',
        'recovery_pin',
        'foto',
        'bio',
        
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'recovery_pin',
    ];

    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'pengguna_id');
    }

    public function mataKuliah(): HasMany
    {
        return $this->hasMany(MataKuliah::class, 'pengguna_id');
    }
}
