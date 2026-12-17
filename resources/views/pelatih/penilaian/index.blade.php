@extends('layouts.app')

@section('page-title', 'Input Skor Fisik & Kedisiplinan')
@section('page-subtitle', 'Penilaian kondisi fisik dan tingkat kedisiplinan pemain per periode')

@section('content')

    @include('partials.flash')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Form Input Penilaian --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-6">
                <h3 class="text-base font-bold text-gray-900 mb-4 pb-3 border-b border-gray-100">Form Penilaian Pemain</h3>

                <form action="{{ route('pelatih.penilaian.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="id_pemain" class="block text-xs font-medium text-gray-700 mb-1">Pilih Pemain</label>
                        <select id="id_pemain" name="id_pemain" required
                                class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('id_pemain') border-red-500 @enderror">
                            <option value="" disabled {{ old('id_pemain') ? '' : 'selected' }}>Pilih Pemain Aktif...</option>
                            @foreach ($pemainList as $pm)
                                <option value="{{ $pm->id_pemain }}" {{ old('id_pemain') == $pm->id_pemain ? 'selected' : '' }}>
                                    #{{ $pm->nomor_punggung }} {{ $pm->nama }} ({{ $pm->posisi }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_pemain')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="periode" class="block text-xs font-medium text-gray-700 mb-1">Periode (YYYY-MM)</label>
                        <input type="month" id="periode" name="periode" value="{{ old('periode', date('Y-m')) }}" required
                               class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('periode') border-red-500 @enderror">
                        @error('periode')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="skor_kondisi_fisik" class="block text-xs font-medium text-gray-700 mb-1">Skor Kondisi Fisik (Skala 1 - 5)</label>
                        <select id="skor_kondisi_fisik" name="skor_kondisi_fisik" required
                                class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('skor_kondisi_fisik') border-red-500 @enderror">
                            <option value="" disabled {{ old('skor_kondisi_fisik') ? '' : 'selected' }}>Pilih Skor (1 Sangat Buruk - 5 Sangat Baik)...</option>
                            <option value="5" {{ old('skor_kondisi_fisik') == '5' ? 'selected' : '' }}>5 - Sangat Baik / Prima</option>
                            <option value="4" {{ old('skor_kondisi_fisik') == '4' ? 'selected' : '' }}>4 - Baik</option>
                            <option value="3" {{ old('skor_kondisi_fisik') == '3' ? 'selected' : '' }}>3 - Cukup</option>
                            <option value="2" {{ old('skor_kondisi_fisik') == '2' ? 'selected' : '' }}>2 - Kurang</option>
                            <option value="1" {{ old('skor_kondisi_fisik') == '1' ? 'selected' : '' }}>1 - Sangat Buruk / Cedera</option>
                        </select>
                        @error('skor_kondisi_fisik')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="skor_kedisiplinan" class="block text-xs font-medium text-gray-700 mb-1">Skor Kedisiplinan (Skala 1 - 5)</label>
                        <select id="skor_kedisiplinan" name="skor_kedisiplinan" required
                                class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('skor_kedisiplinan') border-red-500 @enderror">
                            <option value="" disabled {{ old('skor_kedisiplinan') ? '' : 'selected' }}>Pilih Skor (1 Sangat Buruk - 5 Sangat Disiplin)...</option>
                            <option value="5" {{ old('skor_kedisiplinan') == '5' ? 'selected' : '' }}>5 - Sangat Disiplin</option>
                            <option value="4" {{ old('skor_kedisiplinan') == '4' ? 'selected' : '' }}>4 - Disiplin</option>
                            <option value="3" {{ old('skor_kedisiplinan') == '3' ? 'selected' : '' }}>3 - Cukup</option>
                            <option value="2" {{ old('skor_kedisiplinan') == '2' ? 'selected' : '' }}>2 - Kurang Disiplin</option>
                            <option value="1" {{ old('skor_kedisiplinan') == '1' ? 'selected' : '' }}>1 - Indisipliner</option>
                        </select>
                        @error('skor_kedisiplinan')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold transition-colors mt-2">
                        Simpan Penilaian
                    </button>
                </form>
            </div>
        </div>

        {{-- Tabel Penilaian Terinput --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-base font-bold text-gray-900">Riwayat Penilaian Pemain</h3>
                    <span class="text-xs text-gray-500">Total: {{ $penilaian->total() }} Data</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50/80 border-b border-gray-100 text-gray-500 font-semibold uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-4 py-3">Periode</th>
                                <th class="px-4 py-3">Pemain</th>
                                <th class="px-4 py-3 text-center">Fisik (1-5)</th>
                                <th class="px-4 py-3 text-center">Kedisiplinan (1-5)</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($penilaian as $pn)
                                <tr class="hover:bg-purple-50/30 transition-colors">
                                    <td class="px-4 py-3 font-semibold text-purple-900">
                                        {{ $pn->periode }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($pn->pemain)
                                            <div class="font-semibold text-gray-900">#{{ $pn->pemain->nomor_punggung }} {{ $pn->pemain->nama }}</div>
                                            <div class="text-xs text-gray-400">{{ $pn->pemain->posisi }}</div>
                                        @else
                                            <div class="font-semibold text-red-500 italic">Pemain telah dihapus (ID: {{ $pn->id_pemain }})</div>
                                            <div class="text-xs text-gray-400">-</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-gray-900">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">
                                            {{ $pn->skor_kondisi_fisik }} / 5
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-gray-900">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700">
                                            {{ $pn->skor_kedisiplinan }} / 5
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <form action="{{ route('pelatih.penilaian.destroy', $pn->id_penilaian) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus penilaian ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                        Belum ada penilaian pemain terinput.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($penilaian->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $penilaian->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>

@endsection
