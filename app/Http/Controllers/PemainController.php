<?php

namespace App\Http\Controllers;

use App\Models\Pemain;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PemainController extends Controller
{
    public function index()
    {
        $pemain = Pemain::orderBy('nama')->paginate(15);
        return view('manager.pemain.index', compact('pemain'));
    }

    public function create()
    {
        return view('manager.pemain.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'           => ['required', 'string', 'max:100'],
            'posisi'         => ['required', 'string', 'in:Point Guard,Shooting Guard,Small Forward,Power Forward,Center'],
            'nomor_punggung' => [
                'required',
                'integer',
                'min:0',
                'max:99',
                Rule::unique('pemain', 'nomor_punggung')->where(function ($query) {
                    return $query->where('status', '!=', 'nonaktif');
                }),
            ],
            'status'         => ['required', 'string', 'in:aktif,cedera,nonaktif'],
        ], [
            'nama.required'           => 'Nama pemain wajib diisi.',
            'posisi.required'         => 'Posisi wajib dipilih.',
            'posisi.in'               => 'Posisi tidak valid.',
            'nomor_punggung.required' => 'Nomor punggung wajib diisi.',
            'nomor_punggung.integer'  => 'Nomor punggung harus berupa angka.',
            'nomor_punggung.min'      => 'Nomor punggung tidak boleh negatif.',
            'nomor_punggung.max'      => 'Nomor punggung maksimal 99.',
            'nomor_punggung.unique'   => 'Nomor punggung :input sudah digunakan oleh pemain lain yang aktif atau cedera.',
            'status.required'         => 'Status wajib dipilih.',
            'status.in'               => 'Status harus "aktif", "cedera", atau "nonaktif".',
        ]);

        Pemain::create($request->only('nama', 'posisi', 'nomor_punggung', 'status'));

        return redirect()->route('manager.pemain.index')
            ->with('success', 'Pemain berhasil ditambahkan.');
    }

    public function edit(Pemain $pemain)
    {
        return view('manager.pemain.edit', compact('pemain'));
    }

    public function update(Request $request, Pemain $pemain)
    {
        $request->validate([
            'nama'           => ['required', 'string', 'max:100'],
            'posisi'         => ['required', 'string', 'in:Point Guard,Shooting Guard,Small Forward,Power Forward,Center'],
            'nomor_punggung' => [
                'required',
                'integer',
                'min:0',
                'max:99',
                Rule::unique('pemain', 'nomor_punggung')
                    ->where(function ($query) {
                        return $query->where('status', '!=', 'nonaktif');
                    })
                    ->ignore($pemain->id_pemain, 'id_pemain'),
            ],
            'status'         => ['required', 'string', 'in:aktif,cedera,nonaktif'],
        ], [
            'nama.required'           => 'Nama pemain wajib diisi.',
            'posisi.required'         => 'Posisi wajib dipilih.',
            'posisi.in'               => 'Posisi tidak valid.',
            'nomor_punggung.required' => 'Nomor punggung wajib diisi.',
            'nomor_punggung.integer'  => 'Nomor punggung harus berupa angka.',
            'nomor_punggung.min'      => 'Nomor punggung tidak boleh negatif.',
            'nomor_punggung.max'      => 'Nomor punggung maksimal 99.',
            'nomor_punggung.unique'   => 'Nomor punggung :input sudah digunakan oleh pemain lain yang aktif atau cedera.',
            'status.required'         => 'Status wajib dipilih.',
            'status.in'               => 'Status harus "aktif", "cedera", atau "nonaktif".',
        ]);

        $pemain->update($request->only('nama', 'posisi', 'nomor_punggung', 'status'));

        return redirect()->route('manager.pemain.index')
            ->with('success', 'Data pemain berhasil diperbarui.');
    }

    public function destroy(Pemain $pemain)
    {
        try {
            $pemain->delete();
            return redirect()->route('manager.pemain.index')
                ->with('success', 'Pemain berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('manager.pemain.index')
                ->with('error', 'Gagal menghapus pemain. Pastikan tidak ada data terkait (statistik/penilaian).');
        }
    }
}
