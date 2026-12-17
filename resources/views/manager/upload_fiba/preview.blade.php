@extends('layouts.app')

@section('page-title', 'Pratinjau Statistik FIBA Box Score')
@section('page-subtitle', 'Periksa hasil pembacaan statistik pemain tim sendiri sebelum disimpan ke database')

@php
    // Daftar semua pemain aktif untuk dropdown ganti pemain
    $allActivePemain = \App\Models\Pemain::where('status', '!=', 'nonaktif')->orderBy('nama')->get();
    // Variabel dari replacePlayer (jika tidak diset, default null)
    $replaceSuccess = $replaceSuccess ?? null;
    $replaceError   = $replaceError   ?? null;
@endphp

@section('content')

    @include('partials.flash')

    {{-- Flash khusus replace success --}}
    @if (session('replace_success') || !empty($replaceSuccess))
        <div class="mb-5 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm shadow-sm">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span class="font-semibold">{{ session('replace_success') ?? $replaceSuccess }}</span>
        </div>
    @endif
    @if (!empty($replaceError))
        <div class="mb-5 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm shadow-sm">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <span class="font-semibold">{{ $replaceError }}</span>
        </div>
    @endif

    {{-- Peringatan jika tanggal & lawan sudah pernah tercatat --}}
    @if (!empty($matchExistsWarning))
        <div class="mb-6 flex items-start gap-3 bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-xl text-sm shadow-sm">
            <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-bold">Perhatian Pertandingan Serupa</p>
                <p class="mt-0.5 text-xs text-amber-800">{{ $matchExistsWarning }}</p>
            </div>
        </div>
    @endif

    {{-- Peringatan jika ada selisih poin (Totals Mismatch) --}}
    @if (!empty($data['totals_mismatch']))
        <div class="mb-6 flex items-start gap-3 bg-red-50 border border-red-300 text-red-900 px-4 py-3.5 rounded-xl text-sm shadow-sm">
            <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-bold text-red-800">Peringatan Inkonsistensi Poin</p>
                <p class="mt-0.5 text-xs text-red-700 leading-relaxed">
                    Jumlah poin pemain yang terbaca (<strong>{{ $data['sum_player_pts'] }} PTS</strong>) berbeda dengan baris Totals di PDF (<strong>{{ $data['totals_pts'] }} PTS</strong>). Kemungkinan ada baris pemain yang gagal terbaca atau terdapat koreksi manual pada box score.
                </p>
            </div>
        </div>
    @else
        <div class="mb-6 flex items-center justify-between bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold shadow-xs">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>Validasi Konsistensi Poin Cocok: Total <strong>{{ $data['sum_player_pts'] }} PTS</strong> sesuai dengan Totals tim {{ $data['tim_sendiri'] }} di PDF.</span>
            </div>
            <span class="px-2 py-0.5 rounded bg-emerald-200/80 text-emerald-900 font-bold">100% Pas</span>
        </div>
    @endif

    {{-- Form Konfirmasi Simpan --}}
    <form action="{{ route('manager.upload_fiba.confirm') }}" method="POST" id="confirm-form">
        @csrf

        {{-- Header Info Pertandingan --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <h3 class="text-base font-bold text-gray-900 mb-4 pb-3 border-b border-gray-100">
                Informasi Pertandingan yang Ditemukan
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Tanggal Pertandingan</label>
                    <p class="text-sm font-bold text-gray-900">
                        {{ \Carbon\Carbon::parse($data['tanggal'])->format('d M Y') }}
                    </p>
                    <span class="text-[11px] text-gray-400">Terbaca otomatis dari PDF</span>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Tim Lawan</label>
                    <p class="text-sm font-bold text-purple-900">
                        vs {{ $data['lawan'] }}
                    </p>
                    <span class="text-[11px] text-gray-400">Hanya nama lawan yang disimpan</span>
                </div>

                <div>
                    <label for="jenis" class="block text-xs font-semibold text-gray-700 mb-1">Jenis Pertandingan <span class="text-red-500">*</span></label>
                    <select id="jenis" name="jenis" required
                            class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm font-semibold text-gray-800 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none bg-white">
                        <option value="sparring" {{ old('jenis', 'sparring') === 'sparring' ? 'selected' : '' }}>Sparring</option>
                        <option value="resmi" {{ old('jenis') === 'resmi' ? 'selected' : '' }}>Resmi</option>
                    </select>
                    @error('jenis')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Tabel Pemain Tim Sendiri --}}
        @php
            $playedCount = $data['played_count'] ?? collect($data['pemain'])->where('is_dnp', false)->count();
            $dnpCount = $data['dnp_count'] ?? collect($data['pemain'])->where('is_dnp', true)->count();
        @endphp
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
            <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-gray-900">
                        Data Statistik Pemain Tim {{ $data['tim_sendiri'] }}
                        ({{ count($data['pemain']) }} Terbaca{{ $dnpCount > 0 ? ": {$playedCount} Bermain, {$dnpCount} DNP" : '' }})
                    </h3>
                    <p class="text-xs text-gray-500">
                        Pemain tim lawan otomatis diabaikan. Pemain berstatus <strong>DNP</strong> tetap ditampilkan sebagai informasi dan tidak ikut disimpan ke database. Pemain aktif dengan nomor tidak cocok ditandai merah.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($dnpCount > 0)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700">
                            <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                            {{ $dnpCount }} DNP (Tidak Disimpan)
                        </span>
                    @endif

                    @if (!empty($data['unmatched_count']))
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            {{ $data['unmatched_count'] }} Nomor Belum Terdaftar
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Semua Nomor Bermain Cocok ({{ $playedCount }})
                        </span>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50/80 border-b border-gray-100 text-gray-500 font-semibold uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 w-20 text-center">No</th>
                            <th class="px-6 py-3.5">Nama Pemain (Hasil Pencocokan DB)</th>
                            <th class="px-6 py-3.5 text-center">Menit</th>
                            <th class="px-6 py-3.5 text-center text-amber-600 font-bold">Poin</th>
                            <th class="px-6 py-3.5 text-center text-blue-600 font-bold">Assist</th>
                            <th class="px-6 py-3.5 text-center text-emerald-600 font-bold">Rebound</th>
                            <th class="px-6 py-3.5 text-center text-red-600 font-bold">Turnover</th>
                            <th class="px-6 py-3.5 text-center w-32">Status Simpan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($data['pemain'] as $p)
                            @php $isDnp = !empty($p['is_dnp']); @endphp
                            <tr class="{{ $isDnp ? 'bg-gray-50/90 text-gray-500' : ($p['matched'] ? 'hover:bg-purple-50/20' : 'bg-red-50/60') }} transition-colors">
                                <td class="px-6 py-3.5 text-center font-black {{ $isDnp ? 'text-gray-500' : ($p['matched'] ? 'text-purple-900' : 'text-red-700') }} text-base">
                                    #{{ $p['nomor_punggung'] }}
                                </td>
                                <td class="px-6 py-3.5">
                                    @if ($isDnp)
                                        <div class="font-bold text-gray-700 flex items-center gap-2">
                                            <span>{{ $p['matched'] ? $p['db_nama'] : $p['nama_pdf'] }}</span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-200 text-gray-700 uppercase tracking-wide">
                                                DNP
                                            </span>
                                        </div>
                                        <span class="text-[11px] text-gray-500">
                                            @if ($p['matched'])
                                                {{ $p['db_posisi'] }} &bull;
                                            @endif
                                            (PDF: {{ $p['nama_pdf'] }}) &mdash; Tidak bermain pada pertandingan ini
                                        </span>
                                    @elseif ($p['matched'])
                                        <div class="font-bold text-gray-900">
                                            {{ $p['db_nama'] }}
                                            @if (!empty($p['manual_replace']))
                                                <span class="ml-1.5 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-700 uppercase tracking-wide">Manual</span>
                                            @endif
                                        </div>
                                        <span class="text-[11px] text-gray-500">{{ $p['db_posisi'] }} &bull; (PDF: {{ $p['nama_pdf'] }})</span>
                                    @else
                                        <div class="font-bold text-red-700">Nomor #{{ $p['nomor_punggung'] }} Tidak Ditemukan</div>
                                        <span class="text-[11px] text-red-600">Nama PDF: {{ $p['nama_pdf'] }} &mdash; Pemain ini belum terdaftar di menu data pemain aktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-center font-medium {{ $isDnp ? 'text-gray-500' : 'text-gray-700' }}">
                                    @if ($isDnp)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-gray-200 text-gray-700">DNP</span>
                                    @else
                                        {{ $p['menit_bermain'] }}'
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-center font-black {{ $isDnp ? 'text-gray-400' : 'text-amber-600' }} text-base">
                                    {{ $isDnp ? '-' : $p['poin'] }}
                                </td>
                                <td class="px-6 py-3.5 text-center font-black {{ $isDnp ? 'text-gray-400' : 'text-blue-600' }} text-base">
                                    {{ $isDnp ? '-' : $p['assist'] }}
                                </td>
                                <td class="px-6 py-3.5 text-center font-black {{ $isDnp ? 'text-gray-400' : 'text-emerald-600' }} text-base">
                                    {{ $isDnp ? '-' : $p['rebound'] }}
                                </td>
                                <td class="px-6 py-3.5 text-center font-black {{ $isDnp ? 'text-gray-400' : 'text-red-600' }} text-base">
                                    {{ $isDnp ? '-' : $p['turnover'] }}
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    @if ($isDnp)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-200 text-gray-700" title="Pemain tidak bermain (DNP) tidak disimpan ke statistik">
                                            DNP &bull; Dilewati
                                        </span>
                                    @elseif ($p['matched'])
                                        <div class="flex flex-col items-center gap-1.5">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                                ✓ Disimpan
                                            </span>
                                            {{-- Tombol ganti (meskipun sudah matched, boleh ganti) --}}
                                            <button type="button"
                                                onclick="openReplaceModal('{{ $p['nomor_punggung'] }}', '{{ addslashes($p['db_nama']) }}')"
                                                class="text-[10px] text-gray-400 hover:text-blue-600 underline transition-colors">
                                                Ganti
                                            </button>
                                        </div>
                                    @else
                                        <div class="flex flex-col items-center gap-1.5">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-red-100 text-red-800" title="Nomor punggung tidak terdaftar">
                                                ✗ Dilewati
                                            </span>
                                            {{-- Tombol ganti pemain --}}
                                            <button type="button"
                                                onclick="openReplaceModal('{{ $p['nomor_punggung'] }}', null)"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-semibold transition-all shadow-sm">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                                Ganti Pemain
                                            </button>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Konfirmasi Mismatch jika terjadi selisih --}}
        @if (!empty($data['totals_mismatch']))
            <div class="bg-red-50/80 border border-red-200 rounded-2xl p-5 mb-6">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="konfirmasi_mismatch" value="1" required
                           class="mt-1 w-4 h-4 text-red-600 rounded border-gray-300 focus:ring-red-500">
                    <span class="text-xs text-red-900 font-semibold leading-relaxed">
                        Saya mengonfirmasi bahwa terdapat selisih antara total poin pemain ({{ $data['sum_player_pts'] }}) dan Totals PDF ({{ $data['totals_pts'] }}), dan saya tetap menyetujui penyimpanan data pertandingan ini.
                    </span>
                </label>
                @error('konfirmasi_mismatch')
                    <p class="mt-2 text-xs text-red-700 font-bold">{{ $message }}</p>
                @enderror
            </div>
        @endif

        {{-- Tombol Aksi --}}
        <div class="flex items-center justify-between gap-4 pt-2">
            <div>
                <button type="submit" form="cancel-form"
                        class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors">
                    Batal & Hapus Sesi Pratinjau
                </button>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold transition-all shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Konfirmasi & Simpan ke Database
                </button>
            </div>
        </div>
    </form>

    {{-- Form Batal Terpisah --}}
    <form id="cancel-form" action="{{ route('manager.upload_fiba.cancel') }}" method="POST" class="hidden">
        @csrf
    </form>

@endsection

{{-- ===== MODAL GANTI PEMAIN ===== --}}
@push('scripts')

    <div id="modal-ganti-pemain" style="
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    ">
        {{-- Backdrop --}}
        <div onclick="closeReplaceModal()" style="
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.55);
            z-index: 1;
        "></div>

        {{-- Panel --}}
        <div style="
            position: relative;
            z-index: 2;
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 28rem;
            overflow: hidden;
        ">
            {{-- Header --}}
            <div style="display:flex; align-items:center; justify-content:space-between; padding:1rem 1.5rem; border-bottom:1px solid #f3f4f6; background:#f9fafb;">
                <div>
                    <h3 style="margin:0; font-size:0.95rem; font-weight:700; color:#111827;">Ganti Pemain</h3>
                    <p style="margin:0.2rem 0 0; font-size:0.75rem; color:#6b7280;">Pilih pemain aktif dari database untuk menggantikan nomor ini</p>
                </div>
                <button type="button" onclick="closeReplaceModal()" style="background:none; border:none; cursor:pointer; padding:0.4rem; border-radius:0.5rem; color:#9ca3af;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div style="padding:1.25rem 1.5rem;">

                {{-- Info nomor --}}
                <div style="display:flex; align-items:center; gap:0.75rem; background:#fffbeb; border:1px solid #fcd34d; border-radius:0.75rem; padding:0.75rem 1rem; margin-bottom:1rem;">
                    <div style="flex-shrink:0; width:2.5rem; height:2.5rem; border-radius:50%; background:#fef3c7; display:flex; align-items:center; justify-content:center;">
                        <span id="modal-nomor-display" style="font-size:0.8rem; font-weight:900; color:#92400e;">#--</span>
                    </div>
                    <div>
                        <p style="margin:0; font-size:0.72rem; font-weight:600; color:#78350f;">Nomor Punggung di PDF</p>
                        <p id="modal-info-text" style="margin:0.15rem 0 0; font-size:0.72rem; color:#92400e;">Pemain ini tidak ditemukan di database</p>
                    </div>
                </div>

                {{-- Form --}}
                <form action="{{ route('manager.upload_fiba.replace_player') }}" method="POST">
                    @csrf
                    <input type="hidden" name="nomor_punggung_pdf" id="input-nomor-punggung">

                    <div style="margin-bottom:1rem;">
                        <label for="id_pemain_pengganti" style="display:block; font-size:0.85rem; font-weight:600; color:#374151; margin-bottom:0.4rem;">
                            Pilih Pemain Pengganti <span style="color:#ef4444;">*</span>
                        </label>
                        <select name="id_pemain_pengganti" id="id_pemain_pengganti" required style="
                            width:100%; padding:0.6rem 0.75rem;
                            border:1px solid #d1d5db; border-radius:0.6rem;
                            font-size:0.85rem; color:#1f2937;
                            background:#fff; outline:none;
                            box-sizing:border-box;
                        ">
                            <option value="">— Pilih pemain aktif —</option>
                            @foreach ($allActivePemain as $ap)
                                <option value="{{ $ap->id_pemain }}">#{{ $ap->nomor_punggung }} – {{ $ap->nama }} ({{ $ap->posisi }})</option>
                            @endforeach
                        </select>
                        <p style="margin:0.3rem 0 0; font-size:0.7rem; color:#9ca3af;">Hanya pemain berstatus aktif yang ditampilkan</p>
                    </div>

                    <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:0.6rem; padding:0.75rem 1rem; margin-bottom:1.25rem; font-size:0.75rem; color:#1d4ed8; line-height:1.5;">
                        <strong>Catatan:</strong> Statistik dari PDF (poin, rebound, assist, turnover) tetap digunakan — hanya identitas pemain yang diganti.
                    </div>

                    <div style="display:flex; align-items:center; justify-content:flex-end; gap:0.75rem;">
                        <button type="button" onclick="closeReplaceModal()" style="
                            padding:0.5rem 1rem; border-radius:0.6rem;
                            border:1px solid #d1d5db; background:#fff;
                            color:#374151; font-size:0.85rem; font-weight:600;
                            cursor:pointer;
                        ">Batal</button>
                        <button type="submit" style="
                            padding:0.5rem 1.25rem; border-radius:0.6rem;
                            border:none; background:#2563eb;
                            color:#fff; font-size:0.85rem; font-weight:600;
                            cursor:pointer; display:flex; align-items:center; gap:0.4rem;
                        ">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Konfirmasi Ganti
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openReplaceModal(nomorPunggung, namaSekarang) {
            document.getElementById('input-nomor-punggung').value = nomorPunggung;
            document.getElementById('modal-nomor-display').textContent = '#' + nomorPunggung;
            document.getElementById('modal-info-text').textContent = (namaSekarang && namaSekarang !== 'null')
                ? 'Saat ini: ' + namaSekarang + ' — Pilih pemain lain'
                : 'Pemain ini tidak ditemukan di database';
            document.getElementById('id_pemain_pengganti').value = '';
            var modal = document.getElementById('modal-ganti-pemain');
            modal.style.display = 'flex';
        }

        function closeReplaceModal() {
            document.getElementById('modal-ganti-pemain').style.display = 'none';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeReplaceModal();
        });
    </script>

@endpush
