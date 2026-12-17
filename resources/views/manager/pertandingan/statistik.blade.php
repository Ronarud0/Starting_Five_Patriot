@extends('layouts.app')

@section('page-title', 'Statistik Pertandingan')
@section('page-subtitle', 'Input & kelola statistik pemain per pertandingan')

@section('content')

    @include('partials.flash')

    <div class="mb-6">
        <a href="{{ route('manager.pertandingan.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-purple-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Pertandingan
        </a>
    </div>

    {{-- Detail Pertandingan --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-purple-100 text-purple-800 mb-2">
                Pertandingan {{ ucfirst($pertandingan->jenis) }}
            </span>
            <h2 class="text-2xl font-bold text-gray-900">vs {{ $pertandingan->lawan }}</h2>
            <p class="text-sm text-gray-500 mt-1">Tanggal: {{ \Carbon\Carbon::parse($pertandingan->tanggal)->format('d F Y') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-right">
                <p class="text-xs text-gray-400">Total Pemain Terinput</p>
                <p class="text-2xl font-bold text-purple-900">{{ $statistik->count() }} / {{ $pemainList->count() }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Form Input / Update Statistik --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-6">
                <h3 class="text-base font-bold text-gray-900 mb-4 pb-3 border-b border-gray-100">Input Statistik Pemain</h3>

                <form action="{{ route('manager.pertandingan.statistik.store', $pertandingan->id_pertandingan) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="id_pemain" class="block text-xs font-medium text-gray-700 mb-1">Pilih Pemain</label>
                        <select id="id_pemain" name="id_pemain" required
                                class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('id_pemain') border-red-500 @enderror">
                            <option value="" disabled selected>Pilih Pemain Aktif...</option>
                            @foreach ($pemainList as $pm)
                                <option value="{{ $pm->id_pemain }}" {{ old('id_pemain') == $pm->id_pemain ? 'selected' : '' }}>
                                    #{{ $pm->nomor_punggung }} {{ $pm->nama }} ({{ $pm->posisi }})
                                    {{ isset($statistik[$pm->id_pemain]) ? '✓ [Terisi]' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_pemain')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="poin" class="block text-xs font-medium text-gray-700 mb-1">Poin (PTS)</label>
                            <input type="number" id="poin" name="poin" value="{{ old('poin', 0) }}" min="0" required
                                   class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('poin') border-red-500 @enderror">
                            @error('poin')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="rebound" class="block text-xs font-medium text-gray-700 mb-1">Rebound (REB)</label>
                            <input type="number" id="rebound" name="rebound" value="{{ old('rebound', 0) }}" min="0" required
                                   class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('rebound') border-red-500 @enderror">
                            @error('rebound')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="assist" class="block text-xs font-medium text-gray-700 mb-1">Assist (AST)</label>
                            <input type="number" id="assist" name="assist" value="{{ old('assist', 0) }}" min="0" required
                                   class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('assist') border-red-500 @enderror">
                            @error('assist')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="turnover" class="block text-xs font-medium text-gray-700 mb-1">Turnover (TO)</label>
                            <input type="number" id="turnover" name="turnover" value="{{ old('turnover', 0) }}" min="0" required
                                   class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('turnover') border-red-500 @enderror">
                            @error('turnover')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="menit_bermain" class="block text-xs font-medium text-gray-700 mb-1">Menit Bermain (MIN: 0-48)</label>
                        <input type="number" step="0.1" id="menit_bermain" name="menit_bermain" value="{{ old('menit_bermain', 0) }}" min="0" max="48" required
                               class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('menit_bermain') border-red-500 @enderror">
                        @error('menit_bermain')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold transition-colors mt-2">
                        Simpan Statistik
                    </button>
                </form>
            </div>
        </div>

        {{-- Tabel Statistik Terinput --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-base font-bold text-gray-900">Data Statistik Terinput</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50/80 border-b border-gray-100 text-gray-500 font-semibold uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-4 py-3">Pemain</th>
                                <th class="px-4 py-3 text-center">PTS</th>
                                <th class="px-4 py-3 text-center">REB</th>
                                <th class="px-4 py-3 text-center">AST</th>
                                <th class="px-4 py-3 text-center">TO</th>
                                <th class="px-4 py-3 text-center">MIN</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($statistik as $st)
                                <tr class="hover:bg-purple-50/30 transition-colors">
                                    <td class="px-4 py-3">
                                        @if ($st->pemain)
                                            <div class="font-semibold text-gray-900">#{{ $st->pemain->nomor_punggung }} {{ $st->pemain->nama }}</div>
                                            <div class="text-xs text-gray-400">{{ $st->pemain->posisi }}</div>
                                        @else
                                            <div class="font-semibold text-red-500 italic">Pemain telah dihapus (ID: {{ $st->id_pemain }})</div>
                                            <div class="text-xs text-gray-400">-</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-purple-900">{{ $st->poin }}</td>
                                    <td class="px-4 py-3 text-center text-gray-700">{{ $st->rebound }}</td>
                                    <td class="px-4 py-3 text-center text-gray-700">{{ $st->assist }}</td>
                                    <td class="px-4 py-3 text-center text-red-600">{{ $st->turnover }}</td>
                                    <td class="px-4 py-3 text-center text-gray-600">{{ $st->menit_bermain }}'</td>
                                    <td class="px-4 py-3 text-right">
                                        <form action="{{ route('manager.pertandingan.statistik.destroy', [$pertandingan->id_pertandingan, $st->id_statistik]) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus statistik pemain ini?')">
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
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                        Belum ada statistik pemain terinput untuk pertandingan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
