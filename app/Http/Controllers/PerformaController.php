<?php

namespace App\Http\Controllers;

use App\Models\Pemain;
use App\Models\StatistikPertandingan;
use App\Models\PenilaianPemain;
use Illuminate\Http\Request;

class PerformaController extends Controller
{
    /**
     * Tampilkan halaman grafik performa multi-line pemain.
     */
    public function index(Request $request)
    {
        // 1. Ambil seluruh daftar pemain
        $pemainList = Pemain::orderBy('nama')->get();

        if ($pemainList->isEmpty()) {
            return view('performa.index', [
                'pemainList'       => collect(),
                'selectedPemain'   => null,
                'chartData'        => null,
                'summary'          => null,
                'trendAnalysis'    => null,
                'riwayatStats'     => collect(),
            ]);
        }

        // 2. Tentukan pemain terpilih (berdasarkan query string atau default pemain pertama)
        $selectedId = $request->query('pemain', $pemainList->first()->id_pemain);
        $selectedPemain = $pemainList->firstWhere('id_pemain', $selectedId) ?? $pemainList->first();

        // 3. Ambil riwayat statistik pertandingan pemain ini diurutkan berdasarkan tanggal pertandingan
        $riwayatStats = StatistikPertandingan::query()
            ->join('pertandingan', 'statistik_pertandingan.id_pertandingan', '=', 'pertandingan.id_pertandingan')
            ->where('statistik_pertandingan.id_pemain', $selectedPemain->id_pemain)
            ->orderBy('pertandingan.tanggal', 'asc')
            ->select([
                'statistik_pertandingan.*',
                'pertandingan.tanggal',
                'pertandingan.lawan',
                'pertandingan.jenis',
            ])
            ->get();

        // 4. Ambil penilaian fisik & kedisiplinan pemain
        $penilaianList = PenilaianPemain::where('id_pemain', $selectedPemain->id_pemain)
            ->orderBy('periode', 'asc')
            ->get();

        // 5. Susun data series untuk Chart.js
        $labels = [];
        $poinSeries = [];
        $reboundSeries = [];
        $assistSeries = [];
        $turnoverSeries = [];
        $fisikSeries = [];
        $disiplinSeries = [];

        foreach ($riwayatStats as $stat) {
            $tgl = date('d M Y', strtotime($stat->tanggal));
            $labels[] = "{$tgl} (vs {$stat->lawan})";
            $poinSeries[] = (int) $stat->poin;
            $reboundSeries[] = (int) $stat->rebound;
            $assistSeries[] = (int) $stat->assist;
            $turnoverSeries[] = (int) $stat->turnover;

            // Cari skor fisik & disiplin untuk periode bulan pertandingan ini
            $periodePertandingan = date('Y-m', strtotime($stat->tanggal));
            $p = $penilaianList->firstWhere('periode', $periodePertandingan) 
                ?? $penilaianList->sortByDesc('periode')->first();

            $fisikSeries[] = $p ? (int) $p->skor_kondisi_fisik : null;
            $disiplinSeries[] = $p ? (int) $p->skor_kedisiplinan : null;
        }

        // 6. Analisis Lonjakan / Momentum (Bandingkan 2 Laga Terakhir)
        $trendAnalysis = null;
        $totalLaga = $riwayatStats->count();

        if ($totalLaga >= 2) {
            $latest = $riwayatStats[$totalLaga - 1];
            $prev   = $riwayatStats[$totalLaga - 2];

            // Formula Efisiensi Kontribusi: Poin + 1.2*Assist + 1.2*Rebound - 1.5*Turnover
            $latestEff = $latest->poin + (1.2 * $latest->assist) + (1.2 * $latest->rebound) - (1.5 * $latest->turnover);
            $prevEff   = $prev->poin + (1.2 * $prev->assist) + (1.2 * $prev->rebound) - (1.5 * $prev->turnover);
            $deltaEff  = round($latestEff - $prevEff, 1);

            $deltaPoin = $latest->poin - $prev->poin;
            $deltaReb  = $latest->rebound - $prev->rebound;
            $deltaAst  = $latest->assist - $prev->assist;
            $deltaTO   = $latest->turnover - $prev->turnover;

            if ($deltaEff >= 4) {
                $status = 'LONJAKAN_NAIK';
                $badgeText = 'Lonjakan Naik Signifikan 🚀';
                $badgeClass = 'bg-emerald-100 text-emerald-800 border-emerald-300';
                $pesan = "Performa pemain mengalami lonjakan positif drastis sebesar +{$deltaEff} poin efisiensi pada laga terakhir!";
            } elseif ($deltaEff <= -4) {
                $status = 'LONJAKAN_TURUN';
                $badgeText = 'Peringatan: Lonjakan Turun ⚠️';
                $badgeClass = 'bg-red-100 text-red-800 border-red-300';
                $pesan = "Performa pemain anjlok sebesar {$deltaEff} poin efisiensi pada laga terakhir. Pelatih disarankan segera memberi evaluasi & arahan khusus.";
            } elseif ($deltaEff > 0) {
                $status = 'NAIK_STABIL';
                $badgeText = 'Tren Positif ↗️';
                $badgeClass = 'bg-blue-100 text-blue-800 border-blue-300';
                $pesan = "Performa pemain menunjukkan tren peningkatan yang stabil (+{$deltaEff} poin efisiensi).";
            } elseif ($deltaEff < 0) {
                $status = 'TURUN_RINGAN';
                $badgeText = 'Tren Menurun ↘️';
                $badgeClass = 'bg-amber-100 text-amber-800 border-amber-300';
                $pesan = "Terdapat sedikit penurunan performa ({$deltaEff} poin efisiensi). Tetap pantau konsistensi bermainnya.";
            } else {
                $status = 'KONSISTEN';
                $badgeText = 'Performa Konsisten ➡️';
                $badgeClass = 'bg-gray-100 text-gray-800 border-gray-300';
                $pesan = "Performa pemain relatif stabil dan konsisten pada 2 laga terakhir.";
            }

            $trendAnalysis = [
                'status'     => $status,
                'badgeText'  => $badgeText,
                'badgeClass' => $badgeClass,
                'pesan'      => $pesan,
                'deltaEff'   => $deltaEff,
                'deltaPoin'  => $deltaPoin,
                'deltaReb'   => $deltaReb,
                'deltaAst'   => $deltaAst,
                'deltaTO'    => $deltaTO,
                'latestMatch'=> $latest,
                'prevMatch'  => $prev,
            ];
        } elseif ($totalLaga === 1) {
            $trendAnalysis = [
                'status'     => 'BARU_SATU_LAGA',
                'badgeText'  => 'Baru 1 Pertandingan ℹ️',
                'badgeClass' => 'bg-purple-100 text-purple-800 border-purple-200',
                'pesan'      => 'Pemain baru memiliki catatan 1 pertandingan. Tren lonjakan akan otomatis terbentuk setelah ada pertandingan berikutnya.',
                'deltaEff'   => 0,
            ];
        } else {
            $trendAnalysis = [
                'status'     => 'BELUM_ADA_LAGA',
                'badgeText'  => 'Belum Ada Data ⚠️',
                'badgeClass' => 'bg-gray-100 text-gray-600 border-gray-200',
                'pesan'      => 'Pemain belum memiliki catatan pertandingan.',
                'deltaEff'   => 0,
            ];
        }

        // 7. Ringkasan Rata-rata
        $summary = [
            'total_pertandingan' => $totalLaga,
            'avg_poin'     => $totalLaga > 0 ? round($riwayatStats->avg('poin'), 1) : 0,
            'avg_rebound'  => $totalLaga > 0 ? round($riwayatStats->avg('rebound'), 1) : 0,
            'avg_assist'   => $totalLaga > 0 ? round($riwayatStats->avg('assist'), 1) : 0,
            'avg_turnover' => $totalLaga > 0 ? round($riwayatStats->avg('turnover'), 1) : 0,
            'skor_fisik'   => $penilaianList->sortByDesc('periode')->first()->skor_kondisi_fisik ?? '-',
            'skor_disiplin'=> $penilaianList->sortByDesc('periode')->first()->skor_kedisiplinan ?? '-',
        ];

        $chartData = [
            'labels'   => $labels,
            'poin'     => $poinSeries,
            'rebound'  => $reboundSeries,
            'assist'   => $assistSeries,
            'turnover' => $turnoverSeries,
            'fisik'    => $fisikSeries,
            'disiplin' => $disiplinSeries,
        ];

        return view('performa.index', compact(
            'pemainList',
            'selectedPemain',
            'chartData',
            'summary',
            'trendAnalysis',
            'riwayatStats'
        ));
    }
}
