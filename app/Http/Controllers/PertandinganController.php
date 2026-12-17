<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use App\Models\Pemain;
use App\Models\StatistikPertandingan;
use Illuminate\Http\Request;

class PertandinganController extends Controller
{
    // ── PERTANDINGAN ─────────────────────────────────────────────────────────

    public function index()
    {
        $pertandingan = Pertandingan::withCount('statistikPertandingan')
            ->orderByDesc('tanggal')
            ->paginate(15);
        return view('manager.pertandingan.index', compact('pertandingan'));
    }

    public function create()
    {
        return view('manager.pertandingan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
            'lawan'   => ['required', 'string', 'max:100'],
            'jenis'   => ['required', 'string', 'in:sparring,resmi'],
        ], [
            'tanggal.required' => 'Tanggal pertandingan wajib diisi.',
            'tanggal.date'     => 'Format tanggal tidak valid.',
            'lawan.required'   => 'Nama tim lawan wajib diisi.',
            'jenis.required'   => 'Jenis pertandingan wajib dipilih.',
            'jenis.in'         => 'Jenis pertandingan harus "sparring" atau "resmi".',
        ]);

        $pertandingan = Pertandingan::create([
            'tanggal'    => $request->tanggal,
            'lawan'      => $request->lawan,
            'jenis'      => $request->jenis,
            'created_at' => now(),
        ]);

        return redirect()->route('manager.pertandingan.statistik', $pertandingan->id_pertandingan)
            ->with('success', 'Pertandingan berhasil ditambahkan. Silakan isi statistik pemain.');
    }

    public function edit(Pertandingan $pertandingan)
    {
        return view('manager.pertandingan.edit', compact('pertandingan'));
    }

    public function update(Request $request, Pertandingan $pertandingan)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
            'lawan'   => ['required', 'string', 'max:100'],
            'jenis'   => ['required', 'string', 'in:sparring,resmi'],
        ], [
            'tanggal.required' => 'Tanggal pertandingan wajib diisi.',
            'tanggal.date'     => 'Format tanggal tidak valid.',
            'lawan.required'   => 'Nama tim lawan wajib diisi.',
            'jenis.required'   => 'Jenis pertandingan wajib dipilih.',
            'jenis.in'         => 'Jenis pertandingan harus "sparring" atau "resmi".',
        ]);

        $pertandingan->update([
            'tanggal' => $request->tanggal,
            'lawan'   => $request->lawan,
            'jenis'   => $request->jenis,
        ]);

        return redirect()->route('manager.pertandingan.index')
            ->with('success', 'Data pertandingan berhasil diperbarui.');
    }

    public function destroy(Pertandingan $pertandingan)
    {
        try {
            $pertandingan->delete();
            return redirect()->route('manager.pertandingan.index')
                ->with('success', 'Pertandingan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('manager.pertandingan.index')
                ->with('error', 'Gagal menghapus. Pertandingan ini mungkin masih memiliki data statistik.');
        }
    }

    // ── STATISTIK ────────────────────────────────────────────────────────────

    public function statistik(Pertandingan $pertandingan)
    {
        $pemainList  = Pemain::where('status', 'aktif')->orderBy('nama')->get();
        $statistik   = StatistikPertandingan::with('pemain')
            ->where('id_pertandingan', $pertandingan->id_pertandingan)
            ->get()
            ->keyBy('id_pemain');

        return view('manager.pertandingan.statistik', compact('pertandingan', 'pemainList', 'statistik'));
    }

    public function storeStatistik(Request $request, Pertandingan $pertandingan)
    {
        $request->validate([
            'id_pemain'     => ['required', 'exists:pemain,id_pemain'],
            'poin'          => ['required', 'integer', 'min:0'],
            'rebound'       => ['required', 'integer', 'min:0'],
            'assist'        => ['required', 'integer', 'min:0'],
            'turnover'      => ['required', 'integer', 'min:0'],
            'menit_bermain' => ['required', 'numeric', 'min:0', 'max:48'],
        ], [
            'id_pemain.required'     => 'Pemain wajib dipilih.',
            'id_pemain.exists'       => 'Pemain tidak ditemukan.',
            'poin.required'          => 'Poin wajib diisi.',
            'poin.min'               => 'Poin tidak boleh negatif.',
            'rebound.required'       => 'Rebound wajib diisi.',
            'rebound.min'            => 'Rebound tidak boleh negatif.',
            'assist.required'        => 'Assist wajib diisi.',
            'assist.min'             => 'Assist tidak boleh negatif.',
            'turnover.required'      => 'Turnover wajib diisi.',
            'turnover.min'           => 'Turnover tidak boleh negatif.',
            'menit_bermain.required' => 'Menit bermain wajib diisi.',
            'menit_bermain.min'      => 'Menit bermain tidak boleh negatif.',
            'menit_bermain.max'      => 'Menit bermain maksimal 48 menit.',
        ]);

        // Upsert: update kalau sudah ada, insert kalau belum
        StatistikPertandingan::updateOrCreate(
            [
                'id_pertandingan' => $pertandingan->id_pertandingan,
                'id_pemain'       => $request->id_pemain,
            ],
            [
                'id_user'       => session('id_user'),
                'poin'          => $request->poin,
                'rebound'       => $request->rebound,
                'assist'        => $request->assist,
                'turnover'      => $request->turnover,
                'menit_bermain' => $request->menit_bermain,
                'created_at'    => now(),
            ]
        );

        return redirect()->route('manager.pertandingan.statistik', $pertandingan->id_pertandingan)
            ->with('success', 'Statistik pemain berhasil disimpan.');
    }

    public function destroyStatistik(Pertandingan $pertandingan, StatistikPertandingan $statistik)
    {
        $statistik->delete();
        return redirect()->route('manager.pertandingan.statistik', $pertandingan->id_pertandingan)
            ->with('success', 'Statistik pemain berhasil dihapus.');
    }
}
