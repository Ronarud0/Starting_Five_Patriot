<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria';
    protected $primaryKey = 'id_kriteria';

    // Tidak ada timestamps sama sekali
    public $timestamps = false;

    protected $fillable = [
        'kode',
        'nama_kriteria',
        'jenis_atribut',
    ];

    // Relasi
    public function detailBobot()
    {
        return $this->hasMany(DetailBobot::class, 'id_kriteria', 'id_kriteria');
    }
}
