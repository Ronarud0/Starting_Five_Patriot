@extends('layouts.app')

@section('page-title', 'Tambah Pemain Baru')
@section('page-subtitle', 'Masukkan informasi data pemain tim basket')

@section('content')

    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('manager.pemain.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-purple-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar Pemain
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
            <h2 class="text-lg font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">Form Tambah Pemain</h2>

            <form action="{{ route('manager.pemain.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap Pemain</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                           placeholder="Contoh: Michael Jordan"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('nama') border-red-500 @enderror">
                    @error('nama')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="nomor_punggung" class="block text-sm font-medium text-gray-700 mb-2">Nomor Punggung (0-99)</label>
                        <input type="number" id="nomor_punggung" name="nomor_punggung" value="{{ old('nomor_punggung') }}" required min="0" max="99"
                               placeholder="Contoh: 23"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('nomor_punggung') border-red-500 @enderror">
                        @error('nomor_punggung')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="posisi" class="block text-sm font-medium text-gray-700 mb-2">Posisi Bermain</label>
                        <select id="posisi" name="posisi" required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('posisi') border-red-500 @enderror">
                            <option value="" disabled {{ old('posisi') ? '' : 'selected' }}>Pilih Posisi...</option>
                            <option value="Point Guard" {{ old('posisi') === 'Point Guard' ? 'selected' : '' }}>Point Guard (PG)</option>
                            <option value="Shooting Guard" {{ old('posisi') === 'Shooting Guard' ? 'selected' : '' }}>Shooting Guard (SG)</option>
                            <option value="Small Forward" {{ old('posisi') === 'Small Forward' ? 'selected' : '' }}>Small Forward (SF)</option>
                            <option value="Power Forward" {{ old('posisi') === 'Power Forward' ? 'selected' : '' }}>Power Forward (PF)</option>
                            <option value="Center" {{ old('posisi') === 'Center' ? 'selected' : '' }}>Center (C)</option>
                        </select>
                        @error('posisi')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status Pemain</label>
                    <select id="status" name="status" required
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all @error('status') border-red-500 @enderror">
                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="cedera" {{ old('status') === 'cedera' ? 'selected' : '' }}>Cedera</option>
                        <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('manager.pemain.index') }}"
                       class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold transition-colors">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
