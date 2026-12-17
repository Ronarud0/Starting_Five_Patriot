<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\ProfilBobot;
use App\Models\DetailBobot;
use Illuminate\Http\Request;

class KriteriaBobotController extends Controller
{
    public function index()
    {
        // 1. Ambil seluruh data 6 kriteria (read-only)
        $kriteria = Kriteria::orderBy('id_kriteria')->get();

        // 2. Ambil semua profil bobot (untuk dropdown)
        $profilBobot = ProfilBobot::orderBy('id_profil')->get();

        // 3. Profil aktif saat ini (default tampilan)
        $profilAktif = ProfilBobot::getActive();

        // 4. Detail bobot profil aktif
        $existingBobot = DetailBobot::where('id_profil', $profilAktif->id_profil)
            ->pluck('nilai_bobot', 'id_kriteria')
            ->toArray();

        return view('pelatih.bobot.index', compact('kriteria', 'profilBobot', 'profilAktif', 'existingBobot'));
    }

    /**
     * AJAX: Return data bobot profil tertentu dalam format JSON.
     */
    public function getProfilBobot(ProfilBobot $profil)
    {
        $detailBobot = DetailBobot::where('id_profil', $profil->id_profil)
            ->pluck('nilai_bobot', 'id_kriteria')
            ->toArray();

        return response()->json([
            'id_profil'   => $profil->id_profil,
            'nama_profil' => $profil->nama_profil,
            'keterangan'  => $profil->keterangan,
            'is_active'   => $profil->is_active,
            'bobot'       => $detailBobot,
        ]);
    }

    public function update(Request $request, ProfilBobot $profil)
    {
        $kriteriaList = Kriteria::all();

        // Rules validasi dinamis per kriteria
        $rules = [];
        $messages = [];

        foreach ($kriteriaList as $k) {
            $rules["bobot.{$k->id_kriteria}"] = ['required', 'numeric', 'gt:0', 'lte:1'];
            $messages["bobot.{$k->id_kriteria}.required"] = "Bobot untuk {$k->kode} ({$k->nama_kriteria}) wajib diisi.";
            $messages["bobot.{$k->id_kriteria}.numeric"]  = "Bobot untuk {$k->kode} harus berupa angka.";
            $messages["bobot.{$k->id_kriteria}.gt"]       = "Bobot untuk {$k->kode} harus lebih besar dari 0.";
            $messages["bobot.{$k->id_kriteria}.lte"]      = "Bobot untuk {$k->kode} maksimal 1.";
        }

        $request->validate($rules, $messages);

        $bobotInput = $request->input('bobot', []);

        // Hitung total nilai bobot
        $total = array_sum(array_map('floatval', $bobotInput));

        // Validasi: Total bobot HARUS = 1 (toleransi 0.001)
        if (abs($total - 1.0) > 0.001) {
            return back()->withInput()->withErrors([
                'total_bobot' => "Gagal menyimpan: Total nilai bobot untuk profil \"{$profil->nama_profil}\" harus bernilai 1.00. (Total saat ini: " . number_format($total, 3) . ").",
            ]);
        }

        // Simpan / Update ke tabel detail_bobot (UPSERT logic agar tidak duplikat)
        foreach ($bobotInput as $idKriteria => $nilai) {
            DetailBobot::updateOrCreate(
                [
                    'id_profil'   => $profil->id_profil,
                    'id_kriteria' => $idKriteria,
                ],
                [
                    'nilai_bobot' => floatval($nilai),
                ]
            );
        }

        // Set profil ini sebagai aktif
        $profil->setAsActive();

        return redirect()->route('pelatih.bobot.index')
            ->with('success', "Bobot kriteria untuk profil \"{$profil->nama_profil}\" berhasil disimpan & diaktifkan sebagai profil perhitungan SAW.");
    }
}
