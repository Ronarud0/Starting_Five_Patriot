@extends('layouts.app')

@section('page-title', 'Kelola Kriteria & Bobot')
@section('page-subtitle', 'Lihat kriteria penilaian dan kelola profil bobot untuk metode SAW')

@section('content')

    @include('partials.flash')

    @if ($errors->has('total_bobot'))
        <div class="mb-6 flex items-start gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm shadow-sm">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-bold">Kesalahan Total Bobot</p>
                <p class="mt-0.5">{{ $errors->first('total_bobot') }}</p>
            </div>
        </div>
    @endif

    {{-- ── SECTION 1: DAFTAR KRITERIA (READ-ONLY) ─────────────────────────── --}}
    <div class="mb-10">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Daftar Kriteria Penilaian (Fixed)
                </h2>
                <p class="text-xs text-gray-500">6 Kriteria acuan baku untuk analisis Simple Additive Weighting (SAW)</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">
                <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                Read-Only
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50/80 border-b border-gray-100 text-gray-500 font-semibold uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 w-24">Kode</th>
                            <th class="px-6 py-3.5">Nama Kriteria</th>
                            <th class="px-6 py-3.5 w-44">Jenis Atribut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($kriteria as $k)
                            <tr class="hover:bg-purple-50/20 transition-colors">
                                <td class="px-6 py-3.5 font-bold text-purple-900">
                                    {{ $k->kode }}
                                </td>
                                <td class="px-6 py-3.5 font-medium text-gray-800">
                                    {{ $k->nama_kriteria }}
                                </td>
                                <td class="px-6 py-3.5">
                                    @if ($k->jenis_atribut === 'benefit')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                            </svg>
                                            Benefit (Keuntungan)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"/>
                                            </svg>
                                            Cost (Biaya)
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ── SECTION 2: KELOLA PROFIL BOBOT (1 CARD + DROPDOWN) ───────────────── --}}
    <div>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                </svg>
                Kelola Nilai Bobot per Profil
            </h2>
            <p class="text-xs text-gray-500">Pilih profil taktik, atur bobot kriteria, lalu simpan. Profil yang disimpan otomatis digunakan untuk perhitungan SAW. <strong>Syarat: Total bobot 6 kriteria HARUS = 1.00</strong></p>
        </div>

        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                {{-- Card Header with Dropdown --}}
                <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-purple-900/5 to-transparent">
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">Profil Bobot Kriteria</h3>
                            <p class="text-xs text-gray-500">Pilih profil taktik untuk melihat atau mengedit nilai bobotnya</p>
                        </div>
                        <div id="active-badge" class="flex-shrink-0">
                            {{-- Badge aktif di-update via JS --}}
                        </div>
                    </div>

                    {{-- Dropdown Pilih Profil --}}
                    <div>
                        <label for="profil-select" class="block text-xs font-semibold text-gray-600 mb-1.5">Pilih Profil</label>
                        <select id="profil-select"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 text-sm font-semibold text-gray-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all bg-white">
                            @foreach ($profilBobot as $profil)
                                <option value="{{ $profil->id_profil }}"
                                        data-keterangan="{{ $profil->keterangan }}"
                                        data-is-active="{{ $profil->is_active ? '1' : '0' }}"
                                        {{ $profil->id_profil == $profilAktif->id_profil ? 'selected' : '' }}>
                                    {{ $profil->nama_profil }}
                                    @if ($profil->is_active)
                                        — ✓ Aktif
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Keterangan Profil --}}
                    <div class="mt-3 p-3 rounded-xl bg-purple-50/70 border border-purple-100">
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-purple-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-xs text-purple-800 leading-relaxed" id="profil-keterangan">
                                {{ $profilAktif->keterangan }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Form Bobot --}}
                <form id="bobot-form"
                      action="{{ route('pelatih.bobot.update', $profilAktif->id_profil) }}"
                      method="POST"
                      class="p-6 space-y-4">
                    @csrf

                    <div class="space-y-3">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Input Nilai Bobot (0.01 - 1.00)</p>

                        @foreach ($kriteria as $k)
                            @php
                                $val = old("bobot.{$k->id_kriteria}", $existingBobot[$k->id_kriteria] ?? '');
                            @endphp
                            <div class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-gray-50/70 border border-gray-100">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-purple-900 text-xs px-1.5 py-0.5 rounded bg-purple-100">{{ $k->kode }}</span>
                                        <span class="text-xs font-semibold text-gray-800 truncate">{{ $k->nama_kriteria }}</span>
                                    </div>
                                </div>
                                <div class="w-32 flex-shrink-0">
                                    <input type="number" step="0.001" min="0.001" max="1"
                                           name="bobot[{{ $k->id_kriteria }}]"
                                           value="{{ $val }}"
                                           placeholder="0.00"
                                           required
                                           class="w-full px-3 py-1.5 rounded-lg border border-gray-300 text-sm font-semibold text-right text-gray-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition-all bobot-input"
                                           data-kriteria-id="{{ $k->id_kriteria }}">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Real-time Live Total Indicator --}}
                    <div class="pt-4 border-t border-gray-100 mt-4 space-y-3">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 border border-gray-200">
                            <div>
                                <span class="text-xs text-gray-500 font-medium block">Total Nilai Bobot</span>
                                <span class="text-xs font-semibold text-gray-400">Target = 1.000</span>
                            </div>
                            <div class="text-right">
                                <span class="text-lg font-extrabold total-display" id="total-display">0.000</span>
                                <div class="status-badge" id="status-badge">
                                    {{-- Updated via JS --}}
                                </div>
                            </div>
                        </div>

                        <button type="submit" id="submit-btn"
                                class="w-full py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold transition-all shadow-sm flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span id="submit-btn-text">Simpan & Aktifkan Profil</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- JavaScript: Dropdown switch (AJAX) + Real-time Total Calculator --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const profilSelect = document.getElementById('profil-select');
            const keteranganEl = document.getElementById('profil-keterangan');
            const activeBadge  = document.getElementById('active-badge');
            const bobotForm    = document.getElementById('bobot-form');
            const submitBtnText = document.getElementById('submit-btn-text');
            const inputs       = document.querySelectorAll('.bobot-input');
            const totalDisplay = document.getElementById('total-display');
            const statusBadge  = document.getElementById('status-badge');
            const submitBtn    = document.getElementById('submit-btn');

            // Base URL for AJAX & form action
            const baseJsonUrl   = "{{ url('/bobot') }}";
            const baseUpdateUrl = "{{ url('/bobot') }}";

            // Track current active profil id from server
            let serverActiveId = {{ $profilAktif->id_profil }};

            // ─── Dropdown Change: Load profil data via AJAX ──────────────
            profilSelect.addEventListener('change', function () {
                const selectedId = this.value;
                const selectedOption = this.options[this.selectedIndex];

                // Update keterangan
                keteranganEl.textContent = selectedOption.dataset.keterangan || '';

                // Update form action URL
                bobotForm.action = `${baseUpdateUrl}/${selectedId}`;

                // Update button text
                const profilName = selectedOption.textContent.replace('— ✓ Aktif', '').trim();
                submitBtnText.textContent = `Simpan & Aktifkan ${profilName}`;

                // Update active badge
                updateActiveBadge(selectedOption.dataset.isActive === '1');

                // Fetch bobot data via AJAX
                fetch(`${baseJsonUrl}/${selectedId}/json`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Fill input fields with fetched bobot values
                    inputs.forEach(input => {
                        const kriteriaId = input.dataset.kriteriaId;
                        if (data.bobot && data.bobot[kriteriaId] !== undefined) {
                            input.value = data.bobot[kriteriaId];
                        } else {
                            input.value = '';
                        }
                    });

                    // Recalculate total
                    calculateTotal();
                })
                .catch(error => {
                    console.error('Error fetching profil bobot:', error);
                    // Clear inputs on error
                    inputs.forEach(input => { input.value = ''; });
                    calculateTotal();
                });
            });

            // ─── Active Badge Renderer ───────────────────────────────────
            function updateActiveBadge(isActive) {
                if (isActive) {
                    activeBadge.innerHTML = `
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Profil Aktif
                        </span>
                    `;
                } else {
                    activeBadge.innerHTML = `
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                            <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                            Belum Aktif
                        </span>
                    `;
                }
            }

            // ─── Real-time Total Calculator ──────────────────────────────
            function calculateTotal() {
                let sum = 0;
                inputs.forEach(input => {
                    const val = parseFloat(input.value);
                    if (!isNaN(val)) {
                        sum += val;
                    }
                });

                // Round to 4 decimal places to prevent floating point inaccuracies
                sum = Math.round(sum * 10000) / 10000;

                totalDisplay.textContent = sum.toFixed(3);

                const diff = Math.abs(sum - 1.0);
                if (diff <= 0.001) {
                    totalDisplay.className = 'text-lg font-extrabold text-emerald-600';
                    statusBadge.innerHTML = `<span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md mt-0.5">✓ Total Pas 1.000</span>`;
                    submitBtn.classList.remove('opacity-60');
                } else if (sum === 0) {
                    totalDisplay.className = 'text-lg font-extrabold text-gray-400';
                    statusBadge.innerHTML = `<span class="inline-flex items-center gap-1 text-[11px] font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded-md mt-0.5">Belum Diisi</span>`;
                    submitBtn.classList.add('opacity-60');
                } else if (sum < 1.0) {
                    const kurang = (1.0 - sum).toFixed(3);
                    totalDisplay.className = 'text-lg font-extrabold text-amber-600';
                    statusBadge.innerHTML = `<span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-md mt-0.5">⚠️ Kurang ${kurang}</span>`;
                    submitBtn.classList.add('opacity-60');
                } else {
                    const lebih = (sum - 1.0).toFixed(3);
                    totalDisplay.className = 'text-lg font-extrabold text-red-600';
                    statusBadge.innerHTML = `<span class="inline-flex items-center gap-1 text-[11px] font-bold text-red-700 bg-red-100 px-2 py-0.5 rounded-md mt-0.5">❌ Kelebihan ${lebih}</span>`;
                    submitBtn.classList.add('opacity-60');
                }
            }

            // ─── Init ────────────────────────────────────────────────────
            // Set initial active badge
            const initialOption = profilSelect.options[profilSelect.selectedIndex];
            updateActiveBadge(initialOption.dataset.isActive === '1');

            // Set initial button text
            const initialName = initialOption.textContent.replace('— ✓ Aktif', '').trim();
            submitBtnText.textContent = `Simpan & Aktifkan ${initialName}`;

            // Initial calculation on page load
            calculateTotal();

            // Recalculate on input event
            inputs.forEach(input => {
                input.addEventListener('input', calculateTotal);
                input.addEventListener('change', calculateTotal);
            });
        });
    </script>

@endsection
