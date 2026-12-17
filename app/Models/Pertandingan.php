<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertandingan extends Model
{
    protected $table = 'pertandingan';
    protected $primaryKey = 'id_pertandingan';

    // Tidak punya updated_at — nonaktifkan auto timestamps,
    // created_at diisi otomatis oleh database default.
    public $timestamps = false;

    protected $fillable = [
        'tanggal',
        'lawan',
        'jenis',
        'hash_file',
        'created_at',
    ];

    protected $casts = [
        'tanggal'    => 'date',
        'created_at' => 'datetime',
    ];

    // Relasi
    public function statistikPertandingan()
    {
        return $this->hasMany(StatistikPertandingan::class, 'id_pertandingan', 'id_pertandingan');
    }
}
