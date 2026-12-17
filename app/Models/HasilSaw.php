<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSaw extends Model
{
    protected $table = 'hasil_saw';
    protected $primaryKey = 'id_hasil';

    // Tidak punya updated_at
    public $timestamps = false;

    protected $fillable = [
        'id_pemain',
        'id_profil',
        'id_user',
        'tanggal_mulai',
        'tanggal_selesai',
        'skor_akhir',
        'peringkat',
        'created_at',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'skor_akhir'      => 'float',
        'created_at'      => 'datetime',
    ];

    // Relasi
    public function pemain()
    {
        return $this->belongsTo(Pemain::class, 'id_pemain', 'id_pemain');
    }

    public function profilBobot()
    {
        return $this->belongsTo(ProfilBobot::class, 'id_profil', 'id_profil');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
