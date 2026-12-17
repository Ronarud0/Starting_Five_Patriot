<?php

namespace App\Http\Controllers;

use App\Models\ProfilBobot;
use App\Models\HasilSaw;
use App\Services\SawService;
use Illuminate\Http\Request;

class SawController extends Controller
{
    /**
     * Tampilkan form "Jalankan Perhitungan SAW".
     */
    public function create()
    {
        // Ambil profil bobot yang sedang aktif (terakhir disimpan di halaman bobot)
        $profilAktif = ProfilBobot::getActive();

        return view('pelatih.saw.create', compact('profilAktif'));
    }

    /**
     * Proses perhitungan SAW via SawService.
     */
    public function process(Request $request, SawService $sawService)
    {
        $request->validate([
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'tanggal_mulai.required'      => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date'          => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.required'    => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.date'        => 'Format tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        // Otomatis pakai profil bobot yang sedang aktif
        $profilAktif = ProfilBobot::getActive();

        // Jalankan service perhitungan SAW (Langkah a - h)
        $result = $sawService->calculate(
            $request->tanggal_mulai,
            $request->tanggal_selesai,
            (int) $profilAktif->id_profil,
            (int) session('id_user')
        );

        if ($result['status'] === 'error') {
            return back()->withInput()->withErrors(['saw_error' => $result['message']]);
        }

        // Simpan hasil kalkulasi di session untuk ditampilkan di halaman hasil
        session(['saw_latest_result' => $result]);

        return redirect()->route('pelatih.saw.hasil')
            ->with('success', 'Perhitungan SAW berhasil dijalankan & disimpan ke database.');
    }

    /**
     * Tampilkan Halaman Hasil Perhitungan & Rekomendasi Starting Five.
     */
    public function hasil()
    {
        $result = session('saw_latest_result');

        if (! $result) {
            // Jika tidak ada di session, ambil eksekusi terbaru dari database
            $latestCreated = HasilSaw::max('created_at');
            if ($latestCreated) {
                $latestRows = HasilSaw::with(['pemain', 'profilBobot'])
                    ->where('created_at', $latestCreated)
                    ->orderBy('peringkat')
                    ->get();

                if ($latestRows->isNotEmpty()) {
                    $first = $latestRows->first();
                    return view('pelatih.saw.hasil_db', [
                        'rows'           => $latestRows,
                        'profil'         => $first->profilBobot,
                        'tanggal_mulai'  => $first->tanggal_mulai->format('Y-m-d'),
                        'tanggal_selesai'=> $first->tanggal_selesai->format('Y-m-d'),
                        'created_at'     => $first->created_at,
                    ]);
                }
            }

            return redirect()->route('pelatih.saw.create')
                ->with('error', 'Belum ada hasil perhitungan SAW. Silakan jalankan perhitungan terlebih dahulu.');
        }

        return view('pelatih.saw.hasil', compact('result'));
    }

    /**
     * Tampilkan Riwayat Hasil Perhitungan SAW.
     */
    public function riwayat()
    {
        $riwayat = HasilSaw::with(['pemain', 'profilBobot', 'user'])
            ->select('created_at', 'id_profil', 'tanggal_mulai', 'tanggal_selesai', 'id_user')
            ->selectRaw('COUNT(*) as total_pemain')
            ->groupBy('created_at', 'id_profil', 'tanggal_mulai', 'tanggal_selesai', 'id_user')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('pelatih.saw.riwayat', compact('riwayat'));
    }
}
