<?php

namespace App\Services;

use App\Models\Pemain;
use App\Models\StatistikPertandingan;
use App\Models\PenilaianPemain;
use App\Models\Kriteria;
use App\Models\ProfilBobot;
use App\Models\DetailBobot;
use App\Models\HasilSaw;
use Illuminate\Support\Facades\DB;

class SawService
{
    /**
     * Jalankan Perhitungan SAW (Simple Additive Weighting) untuk rekomendasi Starting Five.
     *
     * @param string $tanggalMulai   Format YYYY-MM-DD
     * @param string $tanggalSelesai Format YYYY-MM-DD
     * @param int    $idProfil       ID Profil Bobot yang dipilih
     * @param int    $idUser         ID User yang sedang login
     * @return array
     */
    public function calculate(string $tanggalMulai, string $tanggalSelesai, int $idProfil, int $idUser): array
    {
        // -----------------------------------------------------------------------------------------
        // LANGKAH A: Filter Pemain yang Punya Data Statistik Pertandingan pada Rentang Tanggal
        // Pemain yang TIDAK punya data statistik pada rentang ini otomatis dikecualikan dari perhitungan.
        // -----------------------------------------------------------------------------------------
        $pemainIds = StatistikPertandingan::query()
            ->join('pertandingan', 'statistik_pertandingan.id_pertandingan', '=', 'pertandingan.id_pertandingan')
            ->whereBetween('pertandingan.tanggal', [$tanggalMulai, $tanggalSelesai])
            ->select('statistik_pertandingan.id_pemain')
            ->distinct()
            ->pluck('id_pemain')
            ->toArray();

        if (empty($pemainIds)) {
            return [
                'status'  => 'error',
                'message' => 'Tidak ditemukan data statistik pertandingan pada rentang tanggal ' .
                             date('d/m/Y', strtotime($tanggalMulai)) . ' s.d. ' . date('d/m/Y', strtotime($tanggalSelesai)) .
                             '. Silakan pilih rentang tanggal lain.',
                'data'    => [],
            ];
        }

        // Fetch objek pemain aktif
        $pemainList = Pemain::whereIn('id_pemain', $pemainIds)->get()->keyBy('id_pemain');

        // -----------------------------------------------------------------------------------------
        // LANGKAH B & C: Hitung Rata-rata Kriteria C1 - C4 & Ambil Skor C5 - C6 Per Pemain
        // C1 = Rata-rata Poin per pertandingan
        // C2 = Rata-rata Rebound per pertandingan
        // C3 = Rata-rata Assist per pertandingan
        // C4 = Rata-rata Turnover per pertandingan
        // C5 = Skor Kondisi Fisik (dari penilaian_pemain periode paling relevan dalam rentang)
        // C6 = Skor Kedisiplinan (dari penilaian_pemain periode paling relevan dalam rentang)
        // -----------------------------------------------------------------------------------------
        $matriksKeputusan = [];
        $periodeMulai   = date('Y-m', strtotime($tanggalMulai));
        $periodeSelesai = date('Y-m', strtotime($tanggalSelesai));

        foreach ($pemainIds as $idPemain) {
            // b. Rata-rata statistik pertandingan C1 - C4
            $statAvg = StatistikPertandingan::query()
                ->join('pertandingan', 'statistik_pertandingan.id_pertandingan', '=', 'pertandingan.id_pertandingan')
                ->where('statistik_pertandingan.id_pemain', $idPemain)
                ->whereBetween('pertandingan.tanggal', [$tanggalMulai, $tanggalSelesai])
                ->selectRaw('
                    AVG(poin) as c1_poin,
                    AVG(rebound) as c2_rebound,
                    AVG(assist) as c3_assist,
                    AVG(turnover) as c4_turnover
                ')
                ->first();

            // c. Nilai C5 & C6 dari penilaian_pemain (ambil periode terbaru yang <= tanggal_selesai)
            $penilaian = PenilaianPemain::where('id_pemain', $idPemain)
                ->where('periode', '<=', $periodeSelesai)
                ->orderByDesc('periode')
                ->first();

            $c5Fisik    = $penilaian ? floatval($penilaian->skor_kondisi_fisik) : 0.0;
            $c6Disiplin = $penilaian ? floatval($penilaian->skor_kedisiplinan)  : 0.0;

            $matriksKeputusan[$idPemain] = [
                'id_pemain'     => $idPemain,
                'nama'          => $pemainList[$idPemain]->nama ?? 'Pemain #' . $idPemain,
                'posisi'        => $pemainList[$idPemain]->posisi ?? '-',
                'nomor_punggung'=> $pemainList[$idPemain]->nomor_punggung ?? '-',
                'has_penilaian' => $penilaian ? true : false,
                'c1'            => floatval($statAvg->c1_poin ?? 0),
                'c2'            => floatval($statAvg->c2_rebound ?? 0),
                'c3'            => floatval($statAvg->c3_assist ?? 0),
                'c4'            => floatval($statAvg->c4_turnover ?? 0),
                'c5'            => $c5Fisik,
                'c6'            => $c6Disiplin,
            ];
        }

        // -----------------------------------------------------------------------------------------
        // LANGKAH D: Normalisasi Matriks (Normalization Matrix)
        // - Kriteria BENEFIT (C1, C2, C3, C5, C6): R_ij = X_ij / Max(X_j)
        //   Pengaman: jika Max = 0 maka R_ij = 0 (seluruh pemain bernilai 0).
        // - Kriteria COST (C4 - Turnover): R_ij = (Min(X_j) + 1) / (X_ij + 1)
        //   Alasan "+1": turnover 0 adalah kondisi TERBAIK dan harus menghasilkan R = 1.
        //   Dengan rumus lama Min/X, jika ada satu pemain ber-turnover 0 maka Min = 0
        //   sehingga SEMUA pemain mendapat R4 = 0, yang jelas salah secara semantik.
        //   Dengan "+1" pada pembilang dan penyebut: X_ij >= 0 => penyebut >= 1, sehingga
        //   tidak ada risiko pembagian nol dan pemain dengan turnover 0 selalu mendapat R = 1.
        // -----------------------------------------------------------------------------------------
        $maxC1 = max(array_column($matriksKeputusan, 'c1'));
        $maxC2 = max(array_column($matriksKeputusan, 'c2'));
        $maxC3 = max(array_column($matriksKeputusan, 'c3'));
        $minC4 = min(array_column($matriksKeputusan, 'c4')); // Cost criteria (nilai terkecil)
        $maxC5 = max(array_column($matriksKeputusan, 'c5'));
        $maxC6 = max(array_column($matriksKeputusan, 'c6'));

        $matriksNormalisasi = [];
        foreach ($matriksKeputusan as $idPemain => $val) {
            // Benefit: Val / Max  (pengaman: Max = 0 => R = 0)
            $r1 = ($maxC1 > 0) ? ($val['c1'] / $maxC1) : 0.0;
            $r2 = ($maxC2 > 0) ? ($val['c2'] / $maxC2) : 0.0;
            $r3 = ($maxC3 > 0) ? ($val['c3'] / $maxC3) : 0.0;

            // Cost (C4 Turnover): R_ij = (Min + 1) / (X_ij + 1)
            // Penyebut selalu >= 1 karena X_ij >= 0, sehingga tidak ada pembagian nol.
            // Pemain dengan turnover 0 mendapat: (Min+1)/(0+1) = Min+1 >= 1, yaitu nilai tertinggi.
            $r4 = ($minC4 + 1) / ($val['c4'] + 1);

            // Benefit
            $r5 = ($maxC5 > 0) ? ($val['c5'] / $maxC5) : 0.0;
            $r6 = ($maxC6 > 0) ? ($val['c6'] / $maxC6) : 0.0;

            $matriksNormalisasi[$idPemain] = [
                'r1' => $r1,
                'r2' => $r2,
                'r3' => $r3,
                'r4' => $r4,
                'r5' => $r5,
                'r6' => $r6,
            ];
        }

        // -----------------------------------------------------------------------------------------
        // LANGKAH E: Ambil nilai_bobot dari detail_bobot Sesuai id_profil yang Dipilih
        // -----------------------------------------------------------------------------------------
        $profil = ProfilBobot::findOrFail($idProfil);
        $detailBobot = DetailBobot::where('id_profil', $idProfil)
            ->get()
            ->pluck('nilai_bobot', 'id_kriteria')
            ->toArray();

        // Kriteria ID: 1 => C1, 2 => C2, 3 => C3, 4 => C4, 5 => C5, 6 => C6
        $w1 = floatval($detailBobot[1] ?? 0.1667);
        $w2 = floatval($detailBobot[2] ?? 0.1667);
        $w3 = floatval($detailBobot[3] ?? 0.1667);
        $w4 = floatval($detailBobot[4] ?? 0.1667);
        $w5 = floatval($detailBobot[5] ?? 0.1667);
        $w6 = floatval($detailBobot[6] ?? 0.1667);

        $bobotMap = [
            'w1' => $w1, 'w2' => $w2, 'w3' => $w3,
            'w4' => $w4, 'w5' => $w5, 'w6' => $w6,
        ];

        // -----------------------------------------------------------------------------------------
        // LANGKAH F: Perkalian Matriks Normalisasi dengan Bobot & Penjumlahan (Skor Akhir V_i)
        // V_i = (r1 * w1) + (r2 * w2) + (r3 * w3) + (r4 * w4) + (r5 * w5) + (r6 * w6)
        // -----------------------------------------------------------------------------------------
        $hasilPerhitungan = [];
        foreach ($matriksKeputusan as $idPemain => $val) {
            $r = $matriksNormalisasi[$idPemain];

            $skorAkhir = ($r['r1'] * $w1) +
                         ($r['r2'] * $w2) +
                         ($r['r3'] * $w3) +
                         ($r['r4'] * $w4) +
                         ($r['r5'] * $w5) +
                         ($r['r6'] * $w6);

            $hasilPerhitungan[$idPemain] = [
                'id_pemain'     => $idPemain,
                'nama'          => $val['nama'],
                'posisi'        => $val['posisi'],
                'nomor_punggung'=> $val['nomor_punggung'],
                'has_penilaian' => $val['has_penilaian'],
                'matriks_awal'  => $val,
                'normalisasi'   => $r,
                'skor_akhir'    => $skorAkhir,
            ];
        }

        // -----------------------------------------------------------------------------------------
        // LANGKAH G: Urutkan (Ranking) Semua Pemain dari Skor Akhir Tertinggi ke Terendah
        // -----------------------------------------------------------------------------------------
        uasort($hasilPerhitungan, function ($a, $b) {
            if ($a['skor_akhir'] == $b['skor_akhir']) {
                return 0;
            }
            return ($a['skor_akhir'] > $b['skor_akhir']) ? -1 : 1;
        });

        // Isi peringkat 1, 2, 3, dst.
        $rank = 1;
        foreach ($hasilPerhitungan as $idPemain => &$row) {
            $row['peringkat'] = $rank++;
        }
        unset($row);

        // -----------------------------------------------------------------------------------------
        // LANGKAH H: Simpan Semua Hasil ke Tabel hasil_saw dalam DB Transaction
        // -----------------------------------------------------------------------------------------
        $savedRecords = [];
        DB::transaction(function () use ($hasilPerhitungan, $idProfil, $idUser, $tanggalMulai, $tanggalSelesai, &$savedRecords) {
            $now = now();
            foreach ($hasilPerhitungan as $row) {
                $record = HasilSaw::create([
                    'id_pemain'       => $row['id_pemain'],
                    'id_profil'       => $idProfil,
                    'id_user'         => $idUser,
                    'tanggal_mulai'   => $tanggalMulai,
                    'tanggal_selesai' => $tanggalSelesai,
                    'skor_akhir'      => $row['skor_akhir'],
                    'peringkat'       => $row['peringkat'],
                    'created_at'      => $now,
                ]);
                $savedRecords[] = $record->id_hasil;
            }
        });

        return [
            'status'          => 'success',
            'profil'          => $profil,
            'tanggal_mulai'   => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'created_at'      => now(),
            'bobot'           => $bobotMap,
            'min_max'         => [
                'max_c1' => $maxC1, 'max_c2' => $maxC2, 'max_c3' => $maxC3,
                'min_c4' => $minC4, 'max_c5' => $maxC5, 'max_c6' => $maxC6,
            ],
            'hasil'           => array_values($hasilPerhitungan),
        ];
    }
}
