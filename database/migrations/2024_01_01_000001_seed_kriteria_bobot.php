<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ── Kriteria (6 kriteria SAW) ────────────────────────────────────────
        DB::table('kriteria')->insert([
            ['id_kriteria' => 1, 'kode' => 'C1', 'nama_kriteria' => 'Rata-rata Poin',       'jenis_atribut' => 'benefit'],
            ['id_kriteria' => 2, 'kode' => 'C2', 'nama_kriteria' => 'Rata-rata Rebound',    'jenis_atribut' => 'benefit'],
            ['id_kriteria' => 3, 'kode' => 'C3', 'nama_kriteria' => 'Rata-rata Assist',     'jenis_atribut' => 'benefit'],
            ['id_kriteria' => 4, 'kode' => 'C4', 'nama_kriteria' => 'Rata-rata Turnover',   'jenis_atribut' => 'cost'],
            ['id_kriteria' => 5, 'kode' => 'C5', 'nama_kriteria' => 'Kondisi Fisik',        'jenis_atribut' => 'benefit'],
            ['id_kriteria' => 6, 'kode' => 'C6', 'nama_kriteria' => 'Kedisiplinan',         'jenis_atribut' => 'benefit'],
        ]);

        // ── Profil Bobot (4 profil) ──────────────────────────────────────────
        DB::table('profil_bobot')->insert([
            ['id_profil' => 1, 'nama_profil' => 'Profil Seimbang',   'keterangan' => 'Bobot merata untuk semua kriteria.'],
            ['id_profil' => 2, 'nama_profil' => 'Profil Offense',    'keterangan' => 'Prioritas pada poin, assist, dan rebound.'],
            ['id_profil' => 3, 'nama_profil' => 'Profil Defense',    'keterangan' => 'Prioritas pada rebound dan turnover minimal.'],
            ['id_profil' => 4, 'nama_profil' => 'Profil Fisik',      'keterangan' => 'Prioritas pada kondisi fisik dan kedisiplinan.'],
        ]);

        // ── Detail Bobot Profil 1 (Seimbang) ──────────────────────────────
        DB::table('detail_bobot')->insert([
            ['id_profil' => 1, 'id_kriteria' => 1, 'nilai_bobot' => 0.1667],
            ['id_profil' => 1, 'id_kriteria' => 2, 'nilai_bobot' => 0.1667],
            ['id_profil' => 1, 'id_kriteria' => 3, 'nilai_bobot' => 0.1667],
            ['id_profil' => 1, 'id_kriteria' => 4, 'nilai_bobot' => 0.1667],
            ['id_profil' => 1, 'id_kriteria' => 5, 'nilai_bobot' => 0.1667],
            ['id_profil' => 1, 'id_kriteria' => 6, 'nilai_bobot' => 0.1665],
        ]);

        // ── Detail Bobot Profil 2 (Offense) ───────────────────────────────
        DB::table('detail_bobot')->insert([
            ['id_profil' => 2, 'id_kriteria' => 1, 'nilai_bobot' => 0.30],
            ['id_profil' => 2, 'id_kriteria' => 2, 'nilai_bobot' => 0.20],
            ['id_profil' => 2, 'id_kriteria' => 3, 'nilai_bobot' => 0.25],
            ['id_profil' => 2, 'id_kriteria' => 4, 'nilai_bobot' => 0.10],
            ['id_profil' => 2, 'id_kriteria' => 5, 'nilai_bobot' => 0.10],
            ['id_profil' => 2, 'id_kriteria' => 6, 'nilai_bobot' => 0.05],
        ]);

        // ── Detail Bobot Profil 3 (Defense) ───────────────────────────────
        DB::table('detail_bobot')->insert([
            ['id_profil' => 3, 'id_kriteria' => 1, 'nilai_bobot' => 0.10],
            ['id_profil' => 3, 'id_kriteria' => 2, 'nilai_bobot' => 0.30],
            ['id_profil' => 3, 'id_kriteria' => 3, 'nilai_bobot' => 0.10],
            ['id_profil' => 3, 'id_kriteria' => 4, 'nilai_bobot' => 0.30],
            ['id_profil' => 3, 'id_kriteria' => 5, 'nilai_bobot' => 0.10],
            ['id_profil' => 3, 'id_kriteria' => 6, 'nilai_bobot' => 0.10],
        ]);

        // ── Detail Bobot Profil 4 (Fisik) ─────────────────────────────────
        DB::table('detail_bobot')->insert([
            ['id_profil' => 4, 'id_kriteria' => 1, 'nilai_bobot' => 0.10],
            ['id_profil' => 4, 'id_kriteria' => 2, 'nilai_bobot' => 0.10],
            ['id_profil' => 4, 'id_kriteria' => 3, 'nilai_bobot' => 0.10],
            ['id_profil' => 4, 'id_kriteria' => 4, 'nilai_bobot' => 0.10],
            ['id_profil' => 4, 'id_kriteria' => 5, 'nilai_bobot' => 0.30],
            ['id_profil' => 4, 'id_kriteria' => 6, 'nilai_bobot' => 0.30],
        ]);
    }

    public function down(): void {}
};