<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = true; // punya created_at & updated_at

    protected $fillable = [
        'nama',
        'username',
        'password_hash',
        'role',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Relasi
    public function statistikPertandingan()
    {
        return $this->hasMany(StatistikPertandingan::class, 'id_user', 'id_user');
    }

    public function penilaianPemain()
    {
        return $this->hasMany(PenilaianPemain::class, 'id_user', 'id_user');
    }

    public function hasilSaw()
    {
        return $this->hasMany(HasilSaw::class, 'id_user', 'id_user');
    }
}
