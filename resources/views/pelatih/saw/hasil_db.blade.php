@extends('layouts.app')

@section('page-title', 'Hasil Perhitungan SAW (Database)')
@section('page-subtitle', 'Rekomendasi 5 pemain terbaik dari database riwayat perhitungan')

@section('content')

    @include('partials.flash')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <a href="{{ route('pelatih.saw.riwayat') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-purple-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Riwayat
            </a>
        </div>
        <div>
            <a href="{{ route('pelatih.saw.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-purple-700 text-white text-sm font-semibold hover:bg-purple-800 transition-colors shadow-sm">
                Hitung Baru
            </a>
        </div>
    </div>

    {{-- Info Card Execution --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 pb-4 mb-4">
            <div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-purple-100 text-purple-800 mb-1">
                    Profil: {{ $profil->nama_profil }}
                </span>
                <h2 class="text-xl font-bold text-gray-900">Rekomendasi Starting Five</h2>
                <p class="text-xs text-gray-500 mt-0.5">Dieksekusi pada: {{ $created_at->format('d F Y H:i:s') }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400">Rentang Tanggal Pertandingan</p>
                <p class="text-sm font-bold text-purple-900">
                    {{ date('d M Y', strtotime($tanggal_mulai)) }} — {{ date('d M Y', strtotime($tanggal_selesai)) }}
                </p>
            </div>
        </div>
    </div>

    {{-- ── STARTING FIVE CARDS (RANK 1 - 5) ──────────────────────────────── --}}
    <div class="mb-10">
        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-purple-700" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
            Starting Five Utama
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach ($rows->take(5) as $r)
                <div class="bg-white rounded-2xl border-2 border-purple-200 shadow-md p-5 flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute -top-3 -right-3 w-12 h-12 bg-purple-700 text-white rounded-full flex items-end justify-start p-2 font-black text-xs">
                        #{{ $r->peringkat }}
                    </div>

                    <div>
                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800 uppercase mb-2">
                            {{ $r->pemain?->posisi ?? '-' }}
                        </span>
                        <h4 class="font-bold text-gray-900 text-base leading-tight">
                            {{ $r->pemain?->nama ?? 'Pemain telah dihapus' }}
                        </h4>
                        <p class="text-xs text-purple-700 font-semibold mt-0.5">No. Punggung #{{ $r->pemain?->nomor_punggung ?? '-' }}</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-gray-100">
                        <div class="flex justify-between items-center">
                            <span class="text-[11px] text-gray-500">Skor Akhir (V)</span>
                            <span class="text-base font-extrabold text-purple-900">{{ number_format($r->skor_akhir, 4) }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- TABEL SELURUH PEMAIN --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-10">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-900">Tabel Peringkat Seluruh Pemain</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50/80 border-b border-gray-100 text-gray-500 font-semibold uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5 w-20 text-center">Peringkat</th>
                        <th class="px-6 py-3.5">Pemain</th>
                        <th class="px-6 py-3.5">Posisi</th>
                        <th class="px-6 py-3.5 text-right">Skor Akhir (V)</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($rows as $r)
                        <tr class="hover:bg-purple-50/30 transition-colors">
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full {{ $r->peringkat <= 5 ? 'bg-purple-700 text-white' : 'bg-gray-100 text-gray-600' }} font-bold text-xs">
                                    {{ $r->peringkat }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">#{{ $r->pemain?->nomor_punggung ?? '-' }} {{ $r->pemain?->nama ?? 'Pemain telah dihapus' }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">
                                    {{ $r->pemain?->posisi ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-extrabold text-purple-900 text-base">
                                {{ number_format($r->skor_akhir, 4) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if ($r->peringkat <= 5)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                        Starting Five
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                        Cadangan
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
