@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Sistem Pendukung Keputusan — Starting Five Basket')

@section('content')

    {{-- ── Sapaan berdasarkan role ─────────────────────────────────────────── --}}
    @if ($role === 'manager')
        <div class="mb-8 p-6 rounded-2xl text-white"
             style="background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 100%);">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-purple-200 text-sm font-medium mb-1">Selamat datang kembali 👋</p>
                    <h2 class="text-2xl font-bold mb-2">Halo, {{ $nama }}!</h2>
                    <p class="text-purple-100 text-sm leading-relaxed max-w-md">
                        Anda masuk sebagai <span class="font-semibold">Manager</span>. Anda memiliki akses penuh
                        untuk mengelola data pemain, statistik pertandingan, dan memantau performa tim.
                    </p>
                </div>
                <div class="hidden sm:flex w-16 h-16 rounded-2xl bg-white/10 items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806
                                 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806
                                 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946
                                 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946
                                 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806
                                 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806
                                 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946
                                 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946
                                 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
            </div>
        </div>
    @else
        <div class="mb-8 p-6 rounded-2xl text-white"
             style="background: linear-gradient(135deg, #1e3a5f 0%, #1d4ed8 100%);">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-blue-200 text-sm font-medium mb-1">Selamat datang kembali 👋</p>
                    <h2 class="text-2xl font-bold mb-2">Halo, {{ $nama }}!</h2>
                    <p class="text-blue-100 text-sm leading-relaxed max-w-md">
                        Anda masuk sebagai <span class="font-semibold">Pelatih</span>. Anda dapat memasukkan
                        skor fisik, mengatur bobot profil, memantau tren performa, dan menjalankan analisis SAW.
                    </p>
                </div>
                <div class="hidden sm:flex w-16 h-16 rounded-2xl bg-white/10 items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
        </div>
    @endif

    {{-- ── 1. KARTU STATISTIK RINGKASAN ──────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <p class="text-gray-500 text-sm font-medium">Total Pemain</p>
                <div class="w-9 h-9 rounded-lg bg-purple-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857
                                 M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857
                                 m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-gray-900 text-3xl font-extrabold">{{ $totalPemain }}</p>
            <p class="text-gray-400 text-xs mt-1">Pemain terdaftar di skuad</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <p class="text-gray-500 text-sm font-medium">Pertandingan</p>
                <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <p class="text-gray-900 text-3xl font-extrabold">{{ $totalPertandingan }}</p>
            <p class="text-gray-400 text-xs mt-1">Laga tercatat dalam database</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <p class="text-gray-500 text-sm font-medium">Kriteria SAW</p>
                <div class="w-9 h-9 rounded-lg bg-indigo-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2
                                 M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
            </div>
            <p class="text-gray-900 text-3xl font-extrabold">6</p>
            <p class="text-gray-400 text-xs mt-1">C1–C6 (Poin, Reb, Ast, TO, Fisik, Disiplin)</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <p class="text-gray-500 text-sm font-medium">Role Aktif</p>
                <div class="w-9 h-9 rounded-lg {{ $role === 'manager' ? 'bg-purple-50' : 'bg-blue-50' }} flex items-center justify-center">
                    <svg class="w-5 h-5 {{ $role === 'manager' ? 'text-purple-600' : 'text-blue-600' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586
                                 a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                </div>
            </div>
            <p class="text-gray-900 text-2xl font-bold capitalize">{{ $role }}</p>
            <p class="text-gray-400 text-xs mt-1">
                {{ $role === 'manager' ? 'Akses penuh: data & statistik' : 'Akses: pelatih & analisis SAW' }}
            </p>
        </div>
    </div>

    {{-- ── 2. MONITORING MOMENTUM & LONJAKAN PERFORMA PEMAIN ───────────────────── --}}
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    Pemantauan Lonjakan & Perubahan Performa Pemain
                </h3>
                <p class="text-xs text-gray-500">Deteksi otomatis pemain yang mengalami perubahan performa mendadak antar pertandingan.</p>
            </div>
            <a href="{{ route('performa.index') }}" class="text-xs font-semibold text-purple-700 hover:text-purple-900 flex items-center gap-1 transition-colors">
                Buka Semua Grafik
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- ── CARD 1: LONJAKAN NAIK (TREN POSITIF) ── --}}
            <div class="bg-white rounded-2xl border-2 border-emerald-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300">
                            🚀 Lonjakan Naik Tertinggi
                        </span>
                        <span class="text-xs font-bold text-emerald-600">Performa Positif</span>
                    </div>

                    @if ($topSurge)
                        <div class="flex items-start gap-4 mt-4">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center font-black text-xl flex-shrink-0 shadow-xs">
                                #{{ $topSurge['pemain']->nomor_punggung }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="text-lg font-bold text-gray-900 truncate">{{ $topSurge['pemain']->nama }}</h4>
                                <p class="text-xs text-purple-700 font-semibold">{{ $topSurge['pemain']->posisi }}</p>

                                <div class="mt-2.5 flex items-center gap-2">
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-black bg-emerald-600 text-white shadow-xs">
                                        +{{ $topSurge['delta'] }} Efisiensi
                                    </span>
                                    <span class="text-[11px] text-gray-500">
                                        {{ isset($topSurge['is_single']) ? 'Skor laga perdana' : 'Laga terakhir vs laga sebelumnya' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Breakdown Delta --}}
                        <div class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-4 gap-2 text-center text-xs">
                            <div class="p-2 rounded-lg bg-emerald-50/50">
                                <span class="text-[10px] text-gray-500 block">Poin</span>
                                <span class="font-bold {{ $topSurge['delta_poin'] >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                    {{ $topSurge['delta_poin'] >= 0 ? '+' : '' }}{{ $topSurge['delta_poin'] }}
                                </span>
                            </div>
                            <div class="p-2 rounded-lg bg-emerald-50/50">
                                <span class="text-[10px] text-gray-500 block">Rebound</span>
                                <span class="font-bold {{ $topSurge['delta_reb'] >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                    {{ $topSurge['delta_reb'] >= 0 ? '+' : '' }}{{ $topSurge['delta_reb'] }}
                                </span>
                            </div>
                            <div class="p-2 rounded-lg bg-emerald-50/50">
                                <span class="text-[10px] text-gray-500 block">Assist</span>
                                <span class="font-bold {{ $topSurge['delta_ast'] >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                    {{ $topSurge['delta_ast'] >= 0 ? '+' : '' }}{{ $topSurge['delta_ast'] }}
                                </span>
                            </div>
                            <div class="p-2 rounded-lg bg-emerald-50/50">
                                <span class="text-[10px] text-gray-500 block">Turnover</span>
                                <span class="font-bold {{ $topSurge['delta_to'] <= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                    {{ $topSurge['delta_to'] >= 0 ? '+' : '' }}{{ $topSurge['delta_to'] }}
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="py-8 text-center text-gray-400 text-xs">
                            Belum ada catatan lonjakan positif saat ini.
                        </div>
                    @endif
                </div>

                @if ($topSurge)
                    <div class="px-6 py-3 bg-emerald-50/40 border-t border-emerald-100 flex items-center justify-between">
                        <span class="text-[11px] text-emerald-800 font-medium">Beri apresiasi & pertahankan tren</span>
                        <a href="{{ route('performa.index', ['pemain' => $topSurge['pemain']->id_pemain]) }}"
                           class="text-xs font-bold text-emerald-700 hover:text-emerald-900 transition-colors">
                            Buka Grafik →
                        </a>
                    </div>
                @endif
            </div>

            {{-- ── CARD 2: LONJAKAN TURUN (EARLY WARNING PELATIH) ── --}}
            <div class="bg-white rounded-2xl border-2 {{ $topDrop ? 'border-red-300' : 'border-gray-200' }} shadow-sm overflow-hidden flex flex-col justify-between">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold {{ $topDrop ? 'bg-red-100 text-red-800 border border-red-300' : 'bg-gray-100 text-gray-600' }}">
                            ⚠️ Peringatan: Lonjakan Turun
                        </span>
                        <span class="text-xs font-bold {{ $topDrop ? 'text-red-600' : 'text-gray-400' }}">
                            {{ $topDrop ? 'Perlu Evaluasi' : 'Kondisi Aman' }}
                        </span>
                    </div>

                    @if ($topDrop)
                        <div class="flex items-start gap-4 mt-4">
                            <div class="w-14 h-14 rounded-2xl bg-red-50 border border-red-200 text-red-700 flex items-center justify-center font-black text-xl flex-shrink-0 shadow-xs">
                                #{{ $topDrop['pemain']->nomor_punggung }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="text-lg font-bold text-gray-900 truncate">{{ $topDrop['pemain']->nama }}</h4>
                                <p class="text-xs text-purple-700 font-semibold">{{ $topDrop['pemain']->posisi }}</p>

                                <div class="mt-2.5 flex items-center gap-2">
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-black bg-red-600 text-white shadow-xs">
                                        {{ $topDrop['delta'] }} Efisiensi
                                    </span>
                                    <span class="text-[11px] text-gray-500">Penurunan drastis vs laga lalu</span>
                                </div>
                            </div>
                        </div>

                        {{-- Breakdown Delta --}}
                        <div class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-4 gap-2 text-center text-xs">
                            <div class="p-2 rounded-lg bg-red-50/50">
                                <span class="text-[10px] text-gray-500 block">Poin</span>
                                <span class="font-bold {{ $topDrop['delta_poin'] >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                    {{ $topDrop['delta_poin'] >= 0 ? '+' : '' }}{{ $topDrop['delta_poin'] }}
                                </span>
                            </div>
                            <div class="p-2 rounded-lg bg-red-50/50">
                                <span class="text-[10px] text-gray-500 block">Rebound</span>
                                <span class="font-bold {{ $topDrop['delta_reb'] >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                    {{ $topDrop['delta_reb'] >= 0 ? '+' : '' }}{{ $topDrop['delta_reb'] }}
                                </span>
                            </div>
                            <div class="p-2 rounded-lg bg-red-50/50">
                                <span class="text-[10px] text-gray-500 block">Assist</span>
                                <span class="font-bold {{ $topDrop['delta_ast'] >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                    {{ $topDrop['delta_ast'] >= 0 ? '+' : '' }}{{ $topDrop['delta_ast'] }}
                                </span>
                            </div>
                            <div class="p-2 rounded-lg bg-red-50/50">
                                <span class="text-[10px] text-gray-500 block">Turnover</span>
                                <span class="font-bold {{ $topDrop['delta_to'] <= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                    {{ $topDrop['delta_to'] >= 0 ? '+' : '' }}{{ $topDrop['delta_to'] }}
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="py-8 text-center text-gray-500 text-xs">
                            <div class="text-2xl mb-1">👍</div>
                            Tidak ada pemain yang mengalami penurunan performa drastis. Seluruh pemain dalam kondisi stabil.
                        </div>
                    @endif
                </div>

                @if ($topDrop)
                    <div class="px-6 py-3 bg-red-50/40 border-t border-red-100 flex items-center justify-between">
                        <span class="text-[11px] text-red-800 font-medium">Pelatih disarankan beri arahan & briefing</span>
                        <a href="{{ route('performa.index', ['pemain' => $topDrop['pemain']->id_pemain]) }}"
                           class="text-xs font-bold text-red-700 hover:text-red-900 transition-colors">
                            Evaluasi di Grafik →
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- ── 3. INFORMASI FITUR SISTEM ───────────────────────────────────────── --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-gray-800 font-semibold text-base mb-4">Status & Integrasi Sistem</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div class="flex items-center gap-3">
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
                <span class="text-gray-600">Koneksi Database Supabase — <span class="text-emerald-600 font-bold">Aktif</span></span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
                <span class="text-gray-600">Sistem Autentikasi Role — <span class="text-emerald-600 font-bold">Aktif</span></span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
                <span class="text-gray-600">Grafik & Tren Performa Pemain — <span class="text-emerald-600 font-bold">Tersedia</span></span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
                <span class="text-gray-600">Sistem Rekomendasi SAW (Simple Additive Weighting) — <span class="text-emerald-600 font-bold">Siap Digunakan</span></span>
            </div>
        </div>
    </div>

@endsection
