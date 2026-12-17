<?php

namespace App\Http\Controllers;

use App\Models\Pemain;
use App\Models\Pertandingan;
use App\Models\StatistikPertandingan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPemain = Pemain::count();
        $totalPertandingan = Pertandingan::count();

        // Ambil data seluruh pemain dan analisis lonjakan performa
        $players = Pemain::all();
        $playerMomentum = [];
        $singlePlayers = [];

        foreach ($players as $p) {
            $stats = StatistikPertandingan::query()
                ->join('pertandingan', 'statistik_pertandingan.id_pertandingan', '=', 'pertandingan.id_pertandingan')
                ->where('statistik_pertandingan.id_pemain', $p->id_pemain)
                ->orderBy('pertandingan.tanggal', 'asc')
                ->select([
                    'statistik_pertandingan.*',
                    'pertandingan.tanggal',
                    'pertandingan.lawan',
                ])
                ->get();

            $count = $stats->count();
            if ($count >= 2) {
                $latest = $stats[$count - 1];
                $prev   = $stats[$count - 2];

                $latestEff = $latest->poin + (1.2 * $latest->assist) + (1.2 * $latest->rebound) - (1.5 * $latest->turnover);
                $prevEff   = $prev->poin + (1.2 * $prev->assist) + (1.2 * $prev->rebound) - (1.5 * $prev->turnover);
                $deltaEff  = round($latestEff - $prevEff, 1);

                $playerMomentum[] = [
                    'pemain'     => $p,
                    'delta'      => $deltaEff,
                    'delta_poin' => $latest->poin - $prev->poin,
                    'delta_reb'  => $latest->rebound - $prev->rebound,
                    'delta_ast'  => $latest->assist - $prev->assist,
                    'delta_to'   => $latest->turnover - $prev->turnover,
                    'latest'     => $latest,
                    'prev'       => $prev,
                ];
            } elseif ($count === 1) {
                $single = $stats->first();
                $eff = $single->poin + (1.2 * $single->assist) + (1.2 * $single->rebound) - (1.5 * $single->turnover);
                $singlePlayers[] = [
                    'pemain' => $p,
                    'eff'    => round($eff, 1),
                    'stat'   => $single,
                ];
            }
        }

        // Tentukan Pemain Lonjakan Naik (Top Surge) & Lonjakan Turun (Top Drop)
        $topSurge = null;
        $topDrop = null;

        if (!empty($playerMomentum)) {
            // Urutkan berdasarkan delta tertinggi
            usort($playerMomentum, fn($a, $b) => $b['delta'] <=> $a['delta']);

            // Jika delta tertinggi positif, jadikan topSurge
            if ($playerMomentum[0]['delta'] > 0) {
                $topSurge = $playerMomentum[0];
            }

            // Cari yang delta terendah (negatif) untuk peringatan evaluasi
            $worst = end($playerMomentum);
            if ($worst['delta'] < 0) {
                $topDrop = $worst;
            }
        }

        // Jika belum ada yang punya >= 2 laga untuk surge, fallback ke pemain laga tunggal dengan efisiensi tertinggi
        if (!$topSurge && !empty($singlePlayers)) {
            usort($singlePlayers, fn($a, $b) => $b['eff'] <=> $a['eff']);
            $bestSingle = $singlePlayers[0];
            $topSurge = [
                'pemain'     => $bestSingle['pemain'],
                'delta'      => $bestSingle['eff'],
                'delta_poin' => $bestSingle['stat']->poin,
                'delta_reb'  => $bestSingle['stat']->rebound,
                'delta_ast'  => $bestSingle['stat']->assist,
                'delta_to'   => $bestSingle['stat']->turnover,
                'latest'     => $bestSingle['stat'],
                'prev'       => null,
                'is_single'  => true,
            ];
        }

        return view('dashboard', [
            'nama'              => session('nama'),
            'role'              => session('role'),
            'totalPemain'       => $totalPemain,
            'totalPertandingan' => $totalPertandingan,
            'topSurge'          => $topSurge,
            'topDrop'           => $topDrop,
        ]);
    }
}
