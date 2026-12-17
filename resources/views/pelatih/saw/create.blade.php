@extends('layouts.app')

@section('page-title', 'Jalankan Perhitungan SAW')
@section('page-subtitle', 'Pilih rentang tanggal untuk merekomendasikan starting five berdasarkan profil bobot aktif')

@section('content')

    @include('partials.flash')

    @if ($errors->has('saw_error'))
        <div class="mb-6 flex items-start gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm shadow-sm">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-bold">Tidak Dapat Memproses SAW</p>
                <p class="mt-0.5">{{ $errors->first('saw_error') }}</p>
            </div>
        </div>
    @endif

    <div class="max-w-3xl mx-auto">
        {{-- Banner Info --}}
        <div class="mb-8 p-6 rounded-2xl text-white"
             style="background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 100%);">
            <div class="flex items-start justify-between">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-white/20 text-purple-100 mb-2">
                        Metode Simple Additive Weighting
                    </span>
                    <h2 class="text-xl font-bold mb-1">Rekomendasi Starting Five</h2>
                    <p class="text-purple-100 text-xs leading-relaxed max-w-lg">
                        Sistem akan mengolah data rata-rata statistik pertandingan (C1-C4) dan penilaian fisik/kedisiplinan (C5-C6)
                        menggunakan matriks normalisasi & pembobotan profil taktik.
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center flex-shrink-0 text-white font-bold">
                    SAW
                </div>
            </div>
        </div>

        {{-- Form Perhitungan --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
            <h3 class="text-base font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">
                Parameter Perhitungan SAW
            </h3>

            <form action="{{ route('pelatih.saw.process') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Rentang Tanggal --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">1. Rentang Tanggal Pertandingan</label>
                    <p class="text-xs text-gray-500 mb-3">Statistik pemain yang diambil adalah pertandingan pada rentang tanggal ini.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tanggal_mulai" class="block text-xs font-medium text-gray-600 mb-1">Tanggal Mulai</label>
                            <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                                   value="{{ old('tanggal_mulai', date('Y-m-01')) }}" required
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('tanggal_mulai') border-red-500 @enderror">
                            @error('tanggal_mulai')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tanggal_selesai" class="block text-xs font-medium text-gray-600 mb-1">Tanggal Selesai</label>
                            <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                                   value="{{ old('tanggal_selesai', date('Y-m-d')) }}" required
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('tanggal_selesai') border-red-500 @enderror">
                            @error('tanggal_selesai')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Info Profil Bobot Aktif (Read-only) --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">2. Profil Bobot Kriteria yang Digunakan</label>
                    <p class="text-xs text-gray-500 mb-3">Profil bobot otomatis menggunakan profil yang terakhir disimpan di halaman Kriteria & Bobot.</p>

                    <div class="p-4 rounded-xl border-2 border-purple-200 bg-purple-50/50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-bold text-purple-900 text-sm">{{ $profilAktif->nama_profil }}</h4>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    </div>
                                    <p class="text-xs text-purple-700 mt-0.5">{{ $profilAktif->keterangan }}</p>
                                </div>
                            </div>
                            <a href="{{ route('pelatih.bobot.index') }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-purple-300 bg-white hover:bg-purple-50 text-purple-700 text-xs font-semibold transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Ubah Profil
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold transition-all shadow-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Hitung & Rekomendasikan
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
