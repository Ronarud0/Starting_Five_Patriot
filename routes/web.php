<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Pemain;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PemainController;
use App\Http\Controllers\PertandinganController;
use App\Http\Controllers\PenilaianPemainController;
use App\Http\Controllers\KriteriaBobotController;
use App\Http\Controllers\SawController;
use App\Http\Controllers\PerformaController;
use App\Http\Controllers\Manager\FibaUploadController;

// ─── Halaman awal → redirect ke dashboard (jika sudah login) / login ──────────
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ─── Auth (tamu / belum login) ────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// ─── Logout (harus sudah login) ───────────────────────────────────────────────
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth.custom')
    ->name('logout');

// ─── Halaman yang butuh login (semua role) ────────────────────────────────────
Route::middleware('auth.custom')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/performa',  [PerformaController::class, 'index'])->name('performa.index');
});

// ─── Route khusus Manager ─────────────────────────────────────────────────────
Route::middleware(['auth.custom', 'manager'])->group(function () {
    // Kelola Data Pemain
    Route::get('/pemain', [PemainController::class, 'index'])->name('manager.pemain.index');
    Route::get('/pemain/create', [PemainController::class, 'create'])->name('manager.pemain.create');
    Route::post('/pemain', [PemainController::class, 'store'])->name('manager.pemain.store');
    Route::get('/pemain/{pemain}/edit', [PemainController::class, 'edit'])->name('manager.pemain.edit');
    Route::put('/pemain/{pemain}', [PemainController::class, 'update'])->name('manager.pemain.update');
    Route::delete('/pemain/{pemain}', [PemainController::class, 'destroy'])->name('manager.pemain.destroy');

    // Kelola Pertandingan & Statistik
    Route::get('/pertandingan', [PertandinganController::class, 'index'])->name('manager.pertandingan.index');
    Route::get('/pertandingan/create', [PertandinganController::class, 'create'])->name('manager.pertandingan.create');
    Route::post('/pertandingan', [PertandinganController::class, 'store'])->name('manager.pertandingan.store');
    Route::get('/pertandingan/{pertandingan}/edit', [PertandinganController::class, 'edit'])->name('manager.pertandingan.edit');
    Route::put('/pertandingan/{pertandingan}', [PertandinganController::class, 'update'])->name('manager.pertandingan.update');
    Route::delete('/pertandingan/{pertandingan}', [PertandinganController::class, 'destroy'])->name('manager.pertandingan.destroy');

    Route::get('/pertandingan/{pertandingan}/statistik', [PertandinganController::class, 'statistik'])->name('manager.pertandingan.statistik');
    Route::post('/pertandingan/{pertandingan}/statistik', [PertandinganController::class, 'storeStatistik'])->name('manager.pertandingan.statistik.store');
    Route::delete('/pertandingan/{pertandingan}/statistik/{statistik}', [PertandinganController::class, 'destroyStatistik'])->name('manager.pertandingan.statistik.destroy');

    // Upload Statistik dari PDF FIBA
    Route::get('/upload-fiba', [FibaUploadController::class, 'create'])->name('manager.upload_fiba.create');
    Route::match(['get', 'post'], '/upload-fiba/preview', [FibaUploadController::class, 'preview'])->name('manager.upload_fiba.preview');
    Route::post('/upload-fiba/confirm', [FibaUploadController::class, 'confirm'])->name('manager.upload_fiba.confirm');
    Route::post('/upload-fiba/cancel', [FibaUploadController::class, 'cancel'])->name('manager.upload_fiba.cancel');
    Route::post('/upload-fiba/replace-player', [FibaUploadController::class, 'replacePlayer'])->name('manager.upload_fiba.replace_player');
});

// ─── Route khusus Pelatih ─────────────────────────────────────────────────────
Route::middleware(['auth.custom', 'pelatih'])->group(function () {
    // Input Skor Fisik & Kedisiplinan
    Route::get('/penilaian', [PenilaianPemainController::class, 'index'])->name('pelatih.penilaian.index');
    Route::post('/penilaian', [PenilaianPemainController::class, 'store'])->name('pelatih.penilaian.store');
    Route::delete('/penilaian/{penilaian}', [PenilaianPemainController::class, 'destroy'])->name('pelatih.penilaian.destroy');

    // Kelola Kriteria & Bobot
    Route::get('/bobot', [KriteriaBobotController::class, 'index'])->name('pelatih.bobot.index');
    Route::get('/bobot/{profil}/json', [KriteriaBobotController::class, 'getProfilBobot'])->name('pelatih.bobot.json');
    Route::post('/bobot/{profil}', [KriteriaBobotController::class, 'update'])->name('pelatih.bobot.update');

    // Analisis & Perhitungan SAW
    Route::get('/saw', [SawController::class, 'create'])->name('pelatih.saw.create');
    Route::post('/saw', [SawController::class, 'process'])->name('pelatih.saw.process');
    Route::get('/saw/hasil', [SawController::class, 'hasil'])->name('pelatih.saw.hasil');
    Route::get('/saw/riwayat', [SawController::class, 'riwayat'])->name('pelatih.saw.riwayat');
});

// ─── Test Koneksi Database (raw query) ────────────────────────────────────────
Route::get('/test-db', function () {
    try {
        $kriteria = DB::table('kriteria')->get();
        return response()->json([
            'status'  => 'OK',
            'message' => 'Koneksi ke Supabase berhasil!',
            'tabel'   => 'kriteria',
            'total'   => $kriteria->count(),
            'data'    => $kriteria,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'ERROR',
            'message' => $e->getMessage(),
        ], 500);
    }
});

// ─── Test Eloquent Model ───────────────────────────────────────────────────────
Route::get('/test-models', function () {
    try {
        $pemain = Pemain::first();
        return response()->json([
            'status'      => 'OK',
            'message'     => 'Eloquent model Pemain berjalan dengan benar!',
            'model'       => 'App\\Models\\Pemain',
            'primary_key' => 'id_pemain',
            'data'        => $pemain,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'ERROR',
            'message' => $e->getMessage(),
        ], 500);
    }
});
