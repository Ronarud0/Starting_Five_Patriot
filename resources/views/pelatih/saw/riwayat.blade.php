@extends('layouts.app')

@section('page-title', 'Riwayat Perhitungan SAW')
@section('page-subtitle', 'Daftar eksekusi perhitungan rekomendasi starting five yang telah tersimpan')

@section('content')

    @include('partials.flash')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Riwayat Eksekusi Perhitungan</h2>
            <p class="text-sm text-gray-500">Total: {{ $riwayat->total() }} Sesi Eksekusi</p>
        </div>
        <a href="{{ route('pelatih.saw.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Hitung SAW Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50/80 border-b border-gray-100 text-gray-500 font-semibold uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Waktu Eksekusi</th>
                        <th class="px-6 py-4">Profil Bobot</th>
                        <th class="px-6 py-4">Rentang Tanggal Pertandingan</th>
                        <th class="px-6 py-4 text-center">Jumlah Pemain</th>
                        <th class="px-6 py-4 text-right">Opsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($riwayat as $r)
                        <tr class="hover:bg-purple-50/30 transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ \Carbon\Carbon::parse($r->created_at)->format('d M Y, H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800">
                                    {{ $r->profilBobot->nama_profil ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-700">
                                {{ \Carbon\Carbon::parse($r->tanggal_mulai)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($r->tanggal_selesai)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-center font-semibold text-purple-900">
                                {{ $r->total_pemain }} Pemain
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('pelatih.saw.hasil') }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-purple-50 text-purple-700 hover:bg-purple-100 font-semibold text-xs transition-colors">
                                    Lihat Hasil
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                Belum ada riwayat perhitungan SAW. Silakan jalankan perhitungan baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($riwayat->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $riwayat->links() }}
            </div>
        @endif
    </div>

@endsection
