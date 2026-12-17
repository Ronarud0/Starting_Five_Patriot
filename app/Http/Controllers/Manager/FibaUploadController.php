<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Pemain;
use App\Models\Pertandingan;
use App\Models\StatistikPertandingan;
use App\Services\FibaPdfParserService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FibaUploadController extends Controller
{
    /**
     * Tampilkan form upload PDF Box Score FIBA.
     */
    public function create()
    {
        return view('manager.upload_fiba.create');
    }

    /**
     * Parse temporary file PDF, cocokkan nomor punggung, dan tampilkan halaman preview.
     * Mendukung GET (dari redirect/refresh) dan POST (dari upload form).
     */
    public function preview(Request $request, FibaPdfParserService $parser)
    {
        if ($request->isMethod('get')) {
            $parsedData = session('fiba_preview_data');
            if (!$parsedData || empty($parsedData['pemain'])) {
                return redirect()->route('manager.upload_fiba.create')
                    ->with('info', 'Sesi pratinjau belum ada atau telah berakhir. Silakan unggah file PDF.');
            }

            $matchExistsWarning = null;
            if (Pertandingan::where('tanggal', $parsedData['tanggal'])->where('lawan', $parsedData['lawan'])->exists()) {
                $matchExistsWarning = "Peringatan: Pertandingan melawan {$parsedData['lawan']} pada tanggal {$parsedData['tanggal']} sudah ada di database. Pastikan file ini bukan ekspor ulang dari pertandingan yang sama.";
            }

            return view('manager.upload_fiba.preview', [
                'data'               => $parsedData,
                'matchExistsWarning' => $matchExistsWarning,
            ]);
        }

        $request->validate([
            'file_pdf' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'file_pdf.required' => 'File PDF box score FIBA wajib diunggah.',
            'file_pdf.file'     => 'Unggahan harus berupa file yang valid.',
            'file_pdf.mimes'    => 'File harus berformat PDF (.pdf).',
            'file_pdf.max'      => 'Ukuran file PDF maksimal 5 MB.',
        ]);

        $uploadedFile = $request->file('file_pdf');

        try {
            // Parse langsung dari temporary path, tidak disimpan permanen ke storage
            $parsedData = $parser->parse($uploadedFile->getRealPath());
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan saat membaca file PDF: ' . $e->getMessage());
        }

        // Anti Duplikat: Cek sha1 hash file
        if (Pertandingan::where('hash_file', $parsedData['hash_file'])->exists()) {
            return back()->withInput()->with('error', 'File PDF ini sudah pernah diupload sebelumnya. Upload ditolak untuk mencegah duplikasi data.');
        }

        // Peringatan jika tanggal & lawan yang sama sudah ada di database
        $matchExistsWarning = null;
        if (Pertandingan::where('tanggal', $parsedData['tanggal'])->where('lawan', $parsedData['lawan'])->exists()) {
            $matchExistsWarning = "Peringatan: Pertandingan melawan {$parsedData['lawan']} pada tanggal {$parsedData['tanggal']} sudah ada di database. Pastikan file ini bukan ekspor ulang dari pertandingan yang sama.";
        }

        // Pencocokan Pemain: HANYA berdasarkan nomor_punggung pada pemain yang statusnya bukan 'nonaktif'
        $dbPlayers = Pemain::where('status', '!=', 'nonaktif')
            ->get()
            ->keyBy('nomor_punggung');

        $matchedPemain = [];
        $unmatchedCount = 0;

        foreach ($parsedData['pemain'] as $p) {
            $isDnp = !empty($p['is_dnp']);
            $no = (int)$p['nomor_punggung'];
            if (isset($dbPlayers[$no])) {
                $matchedPemain[] = array_merge($p, [
                    'matched'   => true,
                    'id_pemain' => $dbPlayers[$no]->id_pemain,
                    'db_nama'   => $dbPlayers[$no]->nama,
                    'db_posisi' => $dbPlayers[$no]->posisi,
                ]);
            } else {
                if (!$isDnp) {
                    $unmatchedCount++;
                }
                $matchedPemain[] = array_merge($p, [
                    'matched'   => false,
                    'id_pemain' => null,
                    'db_nama'   => null,
                    'db_posisi' => null,
                ]);
            }
        }

        $parsedData['pemain'] = $matchedPemain;
        $parsedData['unmatched_count'] = $unmatchedCount;

        // Simpan HANYA hasil parse tim sendiri ke session (bukan file PDF-nya)
        session(['fiba_preview_data' => $parsedData]);

        return view('manager.upload_fiba.preview', [
            'data'               => $parsedData,
            'matchExistsWarning' => $matchExistsWarning,
        ]);
    }

    /**
     * Konfirmasi penyimpanan hasil parse ke database dalam satu DB transaction.
     */
    public function confirm(Request $request)
    {
        $previewData = session('fiba_preview_data');

        if (!$previewData || empty($previewData['pemain'])) {
            return redirect()->route('manager.upload_fiba.create')
                ->with('error', 'Sesi pratinjau telah berakhir atau tidak valid. Silakan unggah ulang file PDF.');
        }

        $rules = [
            'jenis' => ['required', 'string', 'in:sparring,resmi'],
        ];
        $messages = [
            'jenis.required' => 'Jenis pertandingan wajib dipilih.',
            'jenis.in'       => 'Jenis pertandingan harus "sparring" atau "resmi".',
        ];

        // Jika totals mismatch, wajib ada konfirmasi persetujuan dari Manager
        if (!empty($previewData['totals_mismatch'])) {
            $rules['konfirmasi_mismatch'] = ['accepted'];
            $messages['konfirmasi_mismatch.accepted'] = 'Anda harus menyetujui konfirmasi selisih poin sebelum menyimpan.';
        }

        $request->validate($rules, $messages);

        // Anti Duplikat Sekunder (Cegah double click/submit form)
        if (Pertandingan::where('hash_file', $previewData['hash_file'])->exists()) {
            session()->forget('fiba_preview_data');
            return redirect()->route('manager.pertandingan.index')
                ->with('error', 'Pertandingan dengan file PDF ini sudah tersimpan di sistem.');
        }

        // Ambil id_user yang sedang login dari mekanisme session aplikasi
        $idUser = (int) session('id_user');

        try {
            $pertandingan = DB::transaction(function () use ($previewData, $request, $idUser) {
                // 1. Simpan pertandingan (nama tim lawan disimpan di kolom lawan, tanpa statistik lawan)
                $pertandingan = Pertandingan::create([
                    'tanggal'    => $previewData['tanggal'],
                    'lawan'      => $previewData['lawan'],
                    'jenis'      => $request->jenis,
                    'hash_file'  => $previewData['hash_file'],
                    'created_at' => now(),
                ]);

                // 2. Simpan statistik pemain yang benar-benar bermain (bukan DNP) dan nomor punggungnya cocok di database
                foreach ($previewData['pemain'] as $p) {
                    if (empty($p['is_dnp']) && !empty($p['matched']) && !empty($p['id_pemain'])) {
                        StatistikPertandingan::create([
                            'id_pertandingan' => $pertandingan->id_pertandingan,
                            'id_pemain'       => $p['id_pemain'],
                            'id_user'         => $idUser,
                            'poin'            => (int) $p['poin'],
                            'rebound'         => (int) $p['rebound'],
                            'assist'          => (int) $p['assist'],
                            'turnover'        => (int) $p['turnover'],
                            'menit_bermain'   => (float) $p['menit_bermain'],
                            'created_at'      => now(),
                        ]);
                    }
                }

                return $pertandingan;
            });

            // Hapus data sesi setelah berhasil disimpan
            session()->forget('fiba_preview_data');

            return redirect()->route('manager.pertandingan.statistik', $pertandingan->id_pertandingan)
                ->with('success', "Statistik pertandingan vs {$previewData['lawan']} berhasil diimpor dari PDF FIBA.");
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menyimpan ke database: ' . $e->getMessage());
        }
    }

    /**
     * Ganti pemain yang tidak terdeteksi dengan pemain yang dipilih dari database.
     * Data disimpan di session, kemudian redirect ke preview (PRG pattern).
     */
    public function replacePlayer(Request $request)
    {
        $previewData = session('fiba_preview_data');

        if (!$previewData) {
            return redirect()->route('manager.upload_fiba.create')
                ->with('error', 'Sesi pratinjau telah berakhir. Silakan unggah ulang file PDF.');
        }

        $request->validate([
            'nomor_punggung_pdf' => ['required'],
            'id_pemain_pengganti' => ['required', 'integer'],
        ], [
            'nomor_punggung_pdf.required' => 'Nomor punggung pemain yang akan diganti wajib diisi.',
            'id_pemain_pengganti.required' => 'Pemain pengganti wajib dipilih.',
        ]);

        $pemainPengganti = Pemain::where('status', '!=', 'nonaktif')
            ->where('id_pemain', $request->id_pemain_pengganti)
            ->first();

        if (!$pemainPengganti) {
            return redirect()->route('manager.upload_fiba.preview')
                ->with('error', 'Pemain pengganti tidak ditemukan atau sudah nonaktif.');
        }

        // Cek apakah pemain pengganti sudah digunakan di baris lain (abaikan baris DNP)
        $nomorPdf = (int) $request->nomor_punggung_pdf;
        foreach ($previewData['pemain'] as $p) {
            if (empty($p['is_dnp']) && !empty($p['id_pemain']) && (int)$p['id_pemain'] === (int)$request->id_pemain_pengganti
                && (int)$p['nomor_punggung'] !== $nomorPdf) {
                return redirect()->route('manager.upload_fiba.preview')
                    ->with('error', "Pemain \"{$pemainPengganti->nama}\" sudah digunakan untuk baris lain. Pilih pemain lain.");
            }
        }

        // Update data di session: ganti id_pemain pada baris yang cocok (kecuali baris DNP)
        $updatedPemain = [];
        $replaced = false;
        foreach ($previewData['pemain'] as $p) {
            if (empty($p['is_dnp']) && (int)$p['nomor_punggung'] === $nomorPdf) {
                $p['matched']        = true;
                $p['id_pemain']      = $pemainPengganti->id_pemain;
                $p['db_nama']        = $pemainPengganti->nama;
                $p['db_posisi']      = $pemainPengganti->posisi;
                $p['manual_replace'] = true;
                $replaced = true;
            }
            $updatedPemain[] = $p;
        }

        if (!$replaced) {
            return redirect()->route('manager.upload_fiba.preview')
                ->with('error', 'Baris pemain dengan nomor tersebut tidak ditemukan di sesi atau berstatus DNP.');
        }

        // Hitung ulang unmatched_count (tidak termasuk pemain DNP)
        $unmatchedCount = collect($updatedPemain)
            ->filter(fn($item) => empty($item['is_dnp']) && empty($item['matched']))
            ->count();
        $previewData['pemain']          = $updatedPemain;
        $previewData['unmatched_count'] = $unmatchedCount;

        session(['fiba_preview_data' => $previewData]);

        return redirect()->route('manager.upload_fiba.preview')
            ->with('replace_success', "Pemain #{$nomorPdf} berhasil diganti dengan \"{$pemainPengganti->nama}\".");
    }

    /**
     * Batalkan proses preview dan bersihkan session.
     */
    public function cancel()
    {
        session()->forget('fiba_preview_data');

        return redirect()->route('manager.pertandingan.index')
            ->with('info', 'Proses upload statistik dari PDF dibatalkan.');
    }
}
