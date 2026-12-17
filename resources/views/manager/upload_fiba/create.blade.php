@extends('layouts.app')

@section('page-title', 'Upload Statistik FIBA Box Score')
@section('page-subtitle', 'Impor data statistik pertandingan otomatis dari file PDF FIBA / Genius Sports')

@section('content')

    @include('partials.flash')

    <div class="max-w-2xl mx-auto">
        {{-- Banner Info --}}
        <div class="mb-6 p-6 rounded-2xl text-white"
             style="background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 100%);">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-white/20 text-purple-100 mb-2">
                        Impor Otomatis FIBA
                    </span>
                    <h2 class="text-xl font-bold mb-1">Unggah PDF Box Score</h2>
                    <p class="text-purple-100 text-xs leading-relaxed">
                        Sistem akan membaca statistik pertandingan dan secara otomatis <strong>hanya mengambil pemain tim {{ config('tim.nama', 'SCU') }}</strong>. Baris pemain tim lawan dibuang dan tidak dimasukkan ke dalam sistem.
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center flex-shrink-0 text-white font-bold text-lg">
                    PDF
                </div>
            </div>
        </div>

        {{-- Form Upload --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
            <form action="{{ route('manager.upload_fiba.preview') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-1">File PDF FIBA Box Score</label>
                    <p class="text-xs text-gray-500 mb-3">Format PDF resmi FIBA / Genius Sports (maksimal 5 MB).</p>

                    <div class="border-2 border-dashed border-gray-300 hover:border-purple-500 rounded-2xl p-6 text-center transition-all bg-gray-50/50 hover:bg-purple-50/20">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <div class="flex flex-col items-center text-sm text-gray-600">
                            <label for="file_pdf" class="cursor-pointer font-semibold text-purple-700 hover:text-purple-800">
                                <span>Pilih file PDF</span>
                                <input id="file_pdf" name="file_pdf" type="file" accept=".pdf,application/pdf" class="sr-only" required
                                       onchange="document.getElementById('file-chosen').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih';">
                            </label>
                            <p class="text-xs text-gray-500 mt-1" id="file-chosen">Belum ada file dipilih</p>
                        </div>
                    </div>
                    @error('file_pdf')
                        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-purple-50/60 border border-purple-100 rounded-xl p-4 text-xs text-purple-900 space-y-1.5">
                    <p class="font-bold flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-purple-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        Ketentuan Pemrosesan:
                    </p>
                    <ul class="list-disc list-inside space-y-1 text-purple-800 pl-1">
                        <li>Pencocokan pemain dilakukan <strong>hanya berdasarkan nomor punggung</strong>.</li>
                        <li>Data yang diambil: Menit Bermain, Poin, Rebound (total), Assist, dan Turnover.</li>
                        <li>Data pemain tim lawan otomatis diabaikan dan tidak dimasukkan ke dalam sistem.</li>
                        <li>File tidak disimpan permanen di server, Anda akan melihat pratinjau sebelum konfirmasi simpan.</li>
                    </ul>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                    <a href="{{ route('manager.pertandingan.index') }}"
                       class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold transition-all shadow-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        Baca & Tampilkan Pratinjau
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
