<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatistikPertandingan extends Model
{
    protected $table = 'statistik_pertandingan';
    protected $primaryKey = 'id_statistik';

    // Tidak punya updated_at
    public $timestamps = false;

    protected $fillable = [
        'id_pemain',
        'id_pertandingan',
        'id_user',
        'poin',
        'rebound',
        'assist',
        'turnover',
        'menit_bermain',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Relasi
    public function pemain()
    {
        return $this->belongsTo(Pemain::class, 'id_pemain', 'id_pemain');
    }

    public function pertandingan()
    {
        return $this->belongsTo(Pertandingan::class, 'id_pertandingan', 'id_pertandingan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
