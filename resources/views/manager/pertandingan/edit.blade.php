@extends('layouts.app')

@section('page-title', 'Edit Pertandingan')
@section('page-subtitle', 'Perbarui informasi data pertandingan')

@section('content')

    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('manager.pertandingan.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-purple-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar Pertandingan
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
            <h2 class="text-lg font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">Edit Pertandingan vs {{ $pertandingan->lawan }}</h2>

            <form action="{{ route('manager.pertandingan.update', $pertandingan->id_pertandingan) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pertandingan</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $pertandingan->tanggal->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('tanggal') border-red-500 @enderror">
                    @error('tanggal')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="lawan" class="block text-sm font-medium text-gray-700 mb-2">Nama Tim Lawan</label>
                    <input type="text" id="lawan" name="lawan" value="{{ old('lawan', $pertandingan->lawan) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('lawan') border-red-500 @enderror">
                    @error('lawan')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jenis" class="block text-sm font-medium text-gray-700 mb-2">Jenis Pertandingan</label>
                    <select id="jenis" name="jenis" required
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('jenis') border-red-500 @enderror">
                        <option value="sparring" {{ old('jenis', $pertandingan->jenis) === 'sparring' ? 'selected' : '' }}>Sparring / Uji Coba</option>
                        <option value="resmi" {{ old('jenis', $pertandingan->jenis) === 'resmi' ? 'selected' : '' }}>Pertandingan Resmi / Turnamen</option>
                    </select>
                    @error('jenis')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('manager.pertandingan.index') }}"
                       class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold transition-colors">
                        Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
