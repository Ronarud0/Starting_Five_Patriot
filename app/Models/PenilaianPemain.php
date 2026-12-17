<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianPemain extends Model
{
    protected $table = 'penilaian_pemain';
    protected $primaryKey = 'id_penilaian';

    // Tidak punya updated_at
    public $timestamps = false;

    protected $fillable = [
        'id_pemain',
        'id_user',
        'periode',
        'skor_kondisi_fisik',
        'skor_kedisiplinan',
        'created_at',
    ];

    protected $casts = [
        'created_at'        => 'datetime',
        'skor_kondisi_fisik' => 'float',
        'skor_kedisiplinan'  => 'float',
    ];

    // Relasi
    public function pemain()
    {
        return $this->belongsTo(Pemain::class, 'id_pemain', 'id_pemain');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
