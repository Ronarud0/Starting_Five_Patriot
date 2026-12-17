<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailBobot extends Model
{
    protected $table = 'detail_bobot';
    protected $primaryKey = 'id_detail';

    // Tidak ada timestamps
    public $timestamps = false;

    protected $fillable = [
        'id_profil',
        'id_kriteria',
        'nilai_bobot',
    ];

    protected $casts = [
        'nilai_bobot' => 'float',
    ];

    // Relasi
    public function profilBobot()
    {
        return $this->belongsTo(ProfilBobot::class, 'id_profil', 'id_profil');
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria', 'id_kriteria');
    }
}
