<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilBobot extends Model
{
    protected $table = 'profil_bobot';
    protected $primaryKey = 'id_profil';

    // Tidak ada timestamps
    public $timestamps = false;

    protected $fillable = [
        'nama_profil',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Ambil profil bobot yang sedang aktif.
     * Jika tidak ada yang aktif, default ke id_profil = 1 (Seimbang).
     */
    public static function getActive(): self
    {
        return static::where('is_active', true)->first()
            ?? static::findOrFail(1);
    }

    /**
     * Set profil ini sebagai aktif, dan nonaktifkan semua profil lain.
     */
    public function setAsActive(): void
    {
        static::where('is_active', true)->update(['is_active' => false]);
        $this->update(['is_active' => true]);
    }

    // Relasi
    public function detailBobot()
    {
        return $this->hasMany(DetailBobot::class, 'id_profil', 'id_profil');
    }

    public function hasilSaw()
    {
        return $this->hasMany(HasilSaw::class, 'id_profil', 'id_profil');
    }
}
