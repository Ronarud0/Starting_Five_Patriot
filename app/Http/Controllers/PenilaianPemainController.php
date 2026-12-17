<?php

namespace App\Http\Controllers;

use App\Models\PenilaianPemain;
use App\Models\Pemain;
use Illuminate\Http\Request;
use Illuminate\Database\UniqueConstraintViolationException;

class PenilaianPemainController extends Controller
{
    public function index()
    {
        $penilaian = PenilaianPemain::with('pemain')
            ->orderByDesc('periode')
            ->orderBy('id_pemain')
            ->paginate(20);

        $pemainList = Pemain::where('status', 'aktif')->orderBy('nama')->get();

        return view('pelatih.penilaian.index', compact('penilaian', 'pemainList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pemain'          => ['required', 'exists:pemain,id_pemain'],
            'periode'            => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'skor_kondisi_fisik' => ['required', 'integer', 'min:1', 'max:5'],
            'skor_kedisiplinan'  => ['required', 'integer', 'min:1', 'max:5'],
        ], [
            'id_pemain.required'          => 'Pemain wajib dipilih.',
            'id_pemain.exists'            => 'Pemain tidak ditemukan.',
            'periode.required'            => 'Periode wajib diisi.',
            'periode.regex'               => 'Format periode harus YYYY-MM (contoh: 2025-01).',
            'skor_kondisi_fisik.required' => 'Skor kondisi fisik wajib diisi.',
            'skor_kondisi_fisik.min'      => 'Skor kondisi fisik minimal 1.',
            'skor_kondisi_fisik.max'      => 'Skor kondisi fisik maksimal 5.',
            'skor_kedisiplinan.required'  => 'Skor kedisiplinan wajib diisi.',
            'skor_kedisiplinan.min'       => 'Skor kedisiplinan minimal 1.',
            'skor_kedisiplinan.max'       => 'Skor kedisiplinan maksimal 5.',
        ]);

        // Cek duplikasi pemain + periode (UNIQUE constraint di database)
        $sudahAda = PenilaianPemain::where('id_pemain', $request->id_pemain)
            ->where('periode', $request->periode)
            ->exists();

        if ($sudahAda) {
            $pemain = Pemain::find($request->id_pemain);
            return back()->withInput()->withErrors([
                'duplikat' => "Penilaian untuk {$pemain->nama} pada periode {$request->periode} sudah ada. "
                            . "Satu pemain hanya boleh dinilai satu kali per periode.",
            ]);
        }

        try {
            PenilaianPemain::create([
                'id_pemain'          => $request->id_pemain,
                'id_user'            => session('id_user'),
                'periode'            => $request->periode,
                'skor_kondisi_fisik' => $request->skor_kondisi_fisik,
                'skor_kedisiplinan'  => $request->skor_kedisiplinan,
                'created_at'         => now(),
            ]);

            return redirect()->route('pelatih.penilaian.index')
                ->with('success', 'Penilaian pemain berhasil disimpan.');

        } catch (UniqueConstraintViolationException $e) {
            // Fallback jika ada race condition (dua request hampir bersamaan)
            return back()->withInput()->withErrors([
                'duplikat' => 'Penilaian untuk pemain dan periode ini sudah ada (UNIQUE constraint).',
            ]);
        }
    }

    public function destroy(PenilaianPemain $penilaian)
    {
        $penilaian->delete();
        return redirect()->route('pelatih.penilaian.index')
            ->with('success', 'Data penilaian berhasil dihapus.');
    }
}
