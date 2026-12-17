<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemain extends Model
{
    protected $table = 'pemain';
    protected $primaryKey = 'id_pemain';
    public $timestamps = true; // punya created_at & updated_at

    protected $fillable = [
        'nama',
        'posisi',
        'nomor_punggung',
        'status',
    ];

    // Relasi
    public function statistikPertandingan()
    {
        return $this->hasMany(StatistikPertandingan::class, 'id_pemain', 'id_pemain');
    }

    public function penilaianPemain()
    {
        return $this->hasMany(PenilaianPemain::class, 'id_pemain', 'id_pemain');
    }

    public function hasilSaw()
    {
        return $this->hasMany(HasilSaw::class, 'id_pemain', 'id_pemain');
    }
}
