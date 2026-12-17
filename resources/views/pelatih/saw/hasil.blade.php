@extends('layouts.app')

@section('page-title', 'Hasil Rekomendasi Starting Five')
@section('page-subtitle', 'Rekomendasi tim utama berdasarkan analisis SAW dengan fitur penyesuaian taktik pelatih')

@section('content')

    @include('partials.flash')

    {{-- ── TOP NAVIGATION & ACTION BAR ─────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <a href="{{ route('pelatih.saw.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold shadow-sm transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Form Perhitungan SAW
            </a>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('pelatih.saw.riwayat') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-gray-200 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors shadow-sm">
                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Riwayat Perhitungan
            </a>
        </div>
    </div>

    {{-- ── INFORMASI KONTEKS ────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 pb-4 mb-4">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-purple-100 text-purple-800 mb-1.5">
                    Profil Bobot: {{ $result['profil']->nama_profil }}
                </span>
                <h2 class="text-2xl font-bold text-gray-900">Hasil Rekomendasi Starting Five</h2>
                <p class="text-xs text-gray-500 mt-1">{{ $result['profil']->keterangan }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400 font-medium">Rentang Tanggal Pertandingan</p>
                <p class="text-base font-extrabold text-purple-900 mt-0.5">
                    {{ date('d F Y', strtotime($result['tanggal_mulai'])) }} — {{ date('d F Y', strtotime($result['tanggal_selesai'])) }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
            <div class="p-3.5 rounded-xl bg-purple-50/60 border border-purple-100">
                <p class="text-xs text-purple-600 font-medium">Total Pemain Diproses</p>
                <p class="text-xl font-extrabold text-purple-900 mt-1">{{ count($result['hasil']) }} Pemain</p>
            </div>
            <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-100">
                <p class="text-xs text-emerald-600 font-medium">Skor Tertinggi (#1)</p>
                <p class="text-xl font-extrabold text-emerald-900 mt-1">
                    {{ number_format($result['hasil'][0]['skor_akhir'] ?? 0, 4) }}
                </p>
            </div>
            <div class="p-3.5 rounded-xl bg-blue-50/60 border border-blue-100">
                <p class="text-xs text-blue-600 font-medium">Starting Five Terpilih</p>
                <p class="text-xl font-extrabold text-blue-900 mt-1">5 Pemain</p>
            </div>
            <div class="p-3.5 rounded-xl bg-amber-50/60 border border-amber-100">
                <p class="text-xs text-amber-600 font-medium">Pemain Cadangan</p>
                <p class="text-xl font-extrabold text-amber-900 mt-1">{{ max(0, count($result['hasil']) - 5) }} Pemain</p>
            </div>
        </div>
    </div>

    {{-- ── FITUR PENYESUAIAN MANUAL STRATEGI PELATIH (JAVASCRIPT / ALPINE) ──── --}}
    <div id="saw-app" class="space-y-8">

        {{-- Top Section: Starting Five Cards --}}
        <div>
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-700" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        5 Pemain Starting Five Utama
                    </h3>
                    <p class="text-xs text-gray-500">Anda dapat memutar/menukar posisi pemain Starting Five secara manual jika diperlukan strategi khusus.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="reset-btn" onclick="resetToDefaultRank()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-purple-200 bg-purple-50 hover:bg-purple-100 text-purple-800 text-xs font-semibold transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Reset ke Rekomendasi SAW
                    </button>
                </div>
            </div>

            {{-- Starting Five 5 Cards Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4" id="starting-five-cards">
                {{-- Populated via JS --}}
            </div>
        </div>

        {{-- ── TABEL RANKING SELURUH PEMAIN (TANDAI STARTING FIVE & DRAG/DROP SWAP) ── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Tabel Peringkat Seluruh Pemain</h3>
                    <p class="text-xs text-gray-500">Semua {{ count($result['hasil']) }} pemain yang dievaluasi, diurutkan berdasarkan skor akhir SAW (Peringkat 1 s.d. {{ count($result['hasil']) }}).</p>
                </div>
                <div id="manual-badge-container">
                    {{-- Badge penyesuaian manual --}}
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50/80 border-b border-gray-100 text-gray-500 font-semibold uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 w-20 text-center">Peringkat</th>
                            <th class="px-6 py-3.5">Nama Pemain</th>
                            <th class="px-6 py-3.5">Posisi</th>
                            <th class="px-6 py-3.5 text-right">Skor Akhir (V)</th>
                            <th class="px-6 py-3.5 text-center">Status Skuad</th>
                            <th class="px-6 py-3.5 text-center w-48">Tukar / Penyesuaian Manual</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="table-body-players">
                        {{-- Populated via JS --}}
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ── ACCORDION DETAIL PERHITUNGAN MATRIKS (BAB IV SKRIPSI) ────────────── --}}
        <div x-data="{ openTab: 'matriks_awal' }" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-900 mb-1">Rincian Perhitungan Matriks SAW (Detail Skripsi)</h3>
                <p class="text-xs text-gray-500">Lihat tahapan matriks keputusan awal, matriks normalisasi, dan bobot yang digunakan.</p>

                <div class="flex gap-2 mt-4 border-b border-gray-200">
                    <button @click="openTab = 'matriks_awal'"
                            :class="openTab === 'matriks_awal' ? 'border-purple-600 text-purple-700 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                            class="pb-3 px-3 border-b-2 text-sm transition-all">
                        1. Matriks Keputusan (X)
                    </button>
                    <button @click="openTab = 'normalisasi'"
                            :class="openTab === 'normalisasi' ? 'border-purple-600 text-purple-700 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                            class="pb-3 px-3 border-b-2 text-sm transition-all">
                        2. Matriks Normalisasi (R)
                    </button>
                    <button @click="openTab = 'bobot'"
                            :class="openTab === 'bobot' ? 'border-purple-600 text-purple-700 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                            class="pb-3 px-3 border-b-2 text-sm transition-all">
                        3. Vektor Bobot (W)
                    </button>
                </div>
            </div>

            {{-- Tab 1: Matriks Awal X --}}
            <div x-show="openTab === 'matriks_awal'" class="p-6 overflow-x-auto">
                <p class="text-xs text-gray-500 mb-4">Nilai rata-rata awal statistik & penilaian sebelum dinormalisasi:</p>
                <table class="w-full text-left text-xs border border-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-2 border border-gray-200">Pemain</th>
                            <th class="p-2 border border-gray-200 text-center">C1 (Poin - Ben)</th>
                            <th class="p-2 border border-gray-200 text-center">C2 (Rebound - Ben)</th>
                            <th class="p-2 border border-gray-200 text-center">C3 (Assist - Ben)</th>
                            <th class="p-2 border border-gray-200 text-center">C4 (Turnover - Cost)</th>
                            <th class="p-2 border border-gray-200 text-center">C5 (Fisik - Ben)</th>
                            <th class="p-2 border border-gray-200 text-center">C6 (Disiplin - Ben)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($result['hasil'] as $p)
                            @php $m = $p['matriks_awal']; @endphp
                            <tr>
                                <td class="p-2 border border-gray-200 font-bold">#{{ $p['nomor_punggung'] }} {{ $p['nama'] }}</td>
                                <td class="p-2 border border-gray-200 text-center">{{ number_format($m['c1'], 2) }}</td>
                                <td class="p-2 border border-gray-200 text-center">{{ number_format($m['c2'], 2) }}</td>
                                <td class="p-2 border border-gray-200 text-center">{{ number_format($m['c3'], 2) }}</td>
                                <td class="p-2 border border-gray-200 text-center text-red-600 font-semibold">{{ number_format($m['c4'], 2) }}</td>
                                <td class="p-2 border border-gray-200 text-center">{{ number_format($m['c5'], 2) }}</td>
                                <td class="p-2 border border-gray-200 text-center">{{ number_format($m['c6'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tab 2: Matriks Normalisasi R --}}
            <div x-show="openTab === 'normalisasi'" class="p-6 overflow-x-auto">
                <p class="text-xs text-gray-500 mb-4">Hasil normalisasi R — Benefit (C1,C2,C3,C5,C6): $R = X / Max$&nbsp;&nbsp;|&nbsp;&nbsp;Cost C4 (Turnover): $R = (Min+1) / (X+1)$:</p>
                <table class="w-full text-left text-xs border border-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-2 border border-gray-200">Pemain</th>
                            <th class="p-2 border border-gray-200 text-center">R1 (C1)</th>
                            <th class="p-2 border border-gray-200 text-center">R2 (C2)</th>
                            <th class="p-2 border border-gray-200 text-center">R3 (C3)</th>
                            <th class="p-2 border border-gray-200 text-center">R4 (C4)</th>
                            <th class="p-2 border border-gray-200 text-center">R5 (C5)</th>
                            <th class="p-2 border border-gray-200 text-center">R6 (C6)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($result['hasil'] as $p)
                            @php $r = $p['normalisasi']; @endphp
                            <tr>
                                <td class="p-2 border border-gray-200 font-bold">#{{ $p['nomor_punggung'] }} {{ $p['nama'] }}</td>
                                <td class="p-2 border border-gray-200 text-center">{{ number_format($r['r1'], 4) }}</td>
                                <td class="p-2 border border-gray-200 text-center">{{ number_format($r['r2'], 4) }}</td>
                                <td class="p-2 border border-gray-200 text-center">{{ number_format($r['r3'], 4) }}</td>
                                <td class="p-2 border border-gray-200 text-center font-semibold text-purple-900">{{ number_format($r['r4'], 4) }}</td>
                                <td class="p-2 border border-gray-200 text-center">{{ number_format($r['r5'], 4) }}</td>
                                <td class="p-2 border border-gray-200 text-center">{{ number_format($r['r6'], 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tab 3: Bobot Profil W --}}
            <div x-show="openTab === 'bobot'" class="p-6">
                <p class="text-xs text-gray-500 mb-4">Vektor bobot $W$ untuk profil <strong>{{ $result['profil']->nama_profil }}</strong>:</p>
                <div class="grid grid-cols-2 sm:grid-cols-6 gap-3 text-center">
                    @php $b = $result['bobot']; @endphp
                    <div class="p-3 bg-purple-50 rounded-xl border border-purple-100">
                        <span class="text-[11px] text-purple-600 font-bold block">W1 (C1 Poin)</span>
                        <span class="text-base font-extrabold text-purple-900">{{ number_format($b['w1'], 3) }}</span>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-xl border border-purple-100">
                        <span class="text-[11px] text-purple-600 font-bold block">W2 (C2 Rebound)</span>
                        <span class="text-base font-extrabold text-purple-900">{{ number_format($b['w2'], 3) }}</span>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-xl border border-purple-100">
                        <span class="text-[11px] text-purple-600 font-bold block">W3 (C3 Assist)</span>
                        <span class="text-base font-extrabold text-purple-900">{{ number_format($b['w3'], 3) }}</span>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-xl border border-purple-100">
                        <span class="text-[11px] text-purple-600 font-bold block">W4 (C4 Turnover)</span>
                        <span class="text-base font-extrabold text-purple-900">{{ number_format($b['w4'], 3) }}</span>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-xl border border-purple-100">
                        <span class="text-[11px] text-purple-600 font-bold block">W5 (C5 Fisik)</span>
                        <span class="text-base font-extrabold text-purple-900">{{ number_format($b['w5'], 3) }}</span>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-xl border border-purple-100">
                        <span class="text-[11px] text-purple-600 font-bold block">W6 (C6 Disiplin)</span>
                        <span class="text-base font-extrabold text-purple-900">{{ number_format($b['w6'], 3) }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── JAVASCRIPT STATE ENGINE FOR INTERACTIVE MANUAL ADJUSTMENT ───────── --}}
    <script>
        // Raw dataset from controller
        const rawPlayers = @json($result['hasil']);

        // State array of starting five player IDs (Initial: Top 5 Rank)
        let startingFiveIds = rawPlayers.slice(0, 5).map(p => p.id_pemain);
        let defaultStartingFiveIds = [...startingFiveIds];
        let isManualAdjusted = false;

        document.addEventListener('DOMContentLoaded', function() {
            renderApp();
        });

        function renderApp() {
            renderCards();
            renderTable();
            renderBadge();
        }

        // 1. Render Starting Five Top 5 Cards
        function renderCards() {
            const cardsContainer = document.getElementById('starting-five-cards');
            cardsContainer.innerHTML = '';

            startingFiveIds.forEach((id, index) => {
                const player = rawPlayers.find(p => p.id_pemain == id);
                if (!player) return;

                const isOriginalTop5 = defaultStartingFiveIds.includes(player.id_pemain);

                // Option list for swap dropdown (all players not in current starting 5)
                const candidateReserve = rawPlayers.filter(p => !startingFiveIds.includes(p.id_pemain));

                let optionsHtml = `<option value="${player.id_pemain}" selected>Slots ${index + 1}: #${player.nomor_punggung} ${player.nama}</option>`;
                candidateReserve.forEach(c => {
                    optionsHtml += `<option value="${c.id_pemain}">Tukar dengan #${c.nomor_punggung} ${c.nama} (Rank #${c.peringkat})</option>`;
                });

                const cardHtml = `
                    <div class="bg-white rounded-2xl border-2 ${isOriginalTop5 ? 'border-purple-200' : 'border-amber-300 bg-amber-50/20'} shadow-md p-4 flex flex-col justify-between relative overflow-hidden transition-all hover:border-purple-500">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold ${isOriginalTop5 ? 'bg-purple-100 text-purple-800' : 'bg-amber-100 text-amber-800'} uppercase">
                                ${player.posisi}
                            </span>
                            <span class="text-xs font-bold text-gray-400">Rank #${player.peringkat}</span>
                        </div>

                        <div>
                            <h4 class="font-bold text-gray-900 text-base leading-tight">
                                ${player.nama}
                            </h4>
                            <p class="text-xs text-purple-700 font-semibold mt-0.5">No. Punggung #${player.nomor_punggung}</p>
                        </div>

                        <div class="mt-3 pt-2 border-t border-gray-100">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-[11px] text-gray-500">Skor (V)</span>
                                <span class="text-sm font-extrabold text-purple-900">${player.skor_akhir.toFixed(4)}</span>
                            </div>

                            <!-- Interactive Dropdown Swap -->
                            <select onchange="swapPlayerInSlot(${index}, this.value)"
                                    class="w-full text-[11px] px-2 py-1 rounded-lg border border-gray-200 bg-gray-50 focus:border-purple-500 outline-none text-gray-700 font-medium">
                                ${optionsHtml}
                            </select>
                        </div>
                    </div>
                `;
                cardsContainer.innerHTML += cardHtml;
            });
        }

        // 2. Render Full Players Ranking Table
        function renderTable() {
            const tableBody = document.getElementById('table-body-players');
            tableBody.innerHTML = '';

            rawPlayers.forEach(p => {
                const isStartingFive = startingFiveIds.includes(p.id_pemain);
                const isOriginalTop5 = defaultStartingFiveIds.includes(p.id_pemain);

                // Determine row styling
                let rowBgClass = 'hover:bg-purple-50/30';
                if (isStartingFive) {
                    rowBgClass = isOriginalTop5 ? 'bg-purple-50/40 font-medium' : 'bg-amber-50/60 font-medium';
                }

                // Dropdown to swap/toggle status
                let swapSelectHtml = '';
                if (isStartingFive) {
                    const benchPlayers = rawPlayers.filter(b => !startingFiveIds.includes(b.id_pemain));
                    let opts = `<option value="" disabled selected>Tukar dengan Cadangan...</option>`;
                    benchPlayers.forEach(b => {
                        opts += `<option value="${b.id_pemain}">Tukar dng #${b.nomor_punggung} ${b.nama} (Rank #${b.peringkat})</option>`;
                    });
                    swapSelectHtml = `
                        <select onchange="swapTwoPlayers(${p.id_pemain}, this.value)"
                                class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-purple-200 bg-white text-purple-900 font-semibold focus:border-purple-500 outline-none">
                            ${opts}
                        </select>
                    `;
                } else {
                    const startingPlayers = rawPlayers.filter(s => startingFiveIds.includes(s.id_pemain));
                    let opts = `<option value="" disabled selected>Gantikan Pemain Starting Five...</option>`;
                    startingPlayers.forEach(s => {
                        opts += `<option value="${s.id_pemain}">Gantikan #${s.nomor_punggung} ${s.nama}</option>`;
                    });
                    swapSelectHtml = `
                        <select onchange="swapTwoPlayers(${p.id_pemain}, this.value)"
                                class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-gray-300 bg-white text-gray-700 font-medium focus:border-purple-500 outline-none">
                            ${opts}
                        </select>
                    `;
                }

                const trHtml = `
                    <tr class="${rowBgClass} transition-colors">
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full ${p.peringkat <= 5 ? 'bg-purple-700 text-white' : 'bg-gray-100 text-gray-600'} font-bold text-xs shadow-sm">
                                ${p.peringkat}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900">#${p.nomor_punggung} ${p.nama}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">
                                ${p.posisi}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-extrabold text-purple-900 text-base">
                            ${p.skor_akhir.toFixed(4)}
                        </td>
                        <td class="px-6 py-4 text-center">
                            ${isStartingFive
                                ? (isOriginalTop5
                                    ? '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">★ Starting Five</span>'
                                    : '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">✏️ Starting Five (Manual)</span>')
                                : '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Cadangan</span>'
                            }
                        </td>
                        <td class="px-6 py-4 text-center">
                            ${swapSelectHtml}
                        </td>
                    </tr>
                `;
                tableBody.innerHTML += trHtml;
            });
        }

        // 3. Render Status Badge for Manual Adjustment
        function renderBadge() {
            const container = document.getElementById('manual-badge-container');
            if (isManualAdjusted) {
                container.innerHTML = `
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        Penyesuaian Strategi Taktik Pelatih Aktif
                    </span>
                `;
            } else {
                container.innerHTML = `
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-purple-50 text-purple-700 border border-purple-200">
                        Rekomendasi Murni Sistem SAW
                    </span>
                `;
            }
        }

        // Action: Swap player in a specific slot
        function swapPlayerInSlot(slotIndex, newPlayerId) {
            startingFiveIds[slotIndex] = parseInt(newPlayerId);
            checkManualState();
            renderApp();
        }

        // Action: Swap two players (from table dropdown)
        function swapTwoPlayers(playerId1, playerId2) {
            if (!playerId2) return;
            const p1 = parseInt(playerId1);
            const p2 = parseInt(playerId2);

            const idx1 = startingFiveIds.indexOf(p1);
            const idx2 = startingFiveIds.indexOf(p2);

            if (idx1 !== -1 && idx2 !== -1) {
                // Both in starting 5: swap their slot positions
                const temp = startingFiveIds[idx1];
                startingFiveIds[idx1] = startingFiveIds[idx2];
                startingFiveIds[idx2] = temp;
            } else if (idx1 !== -1) {
                // p1 is in starting 5, p2 is bench: replace p1 with p2
                startingFiveIds[idx1] = p2;
            } else if (idx2 !== -1) {
                // p2 is in starting 5, p1 is bench: replace p2 with p1
                startingFiveIds[idx2] = p1;
            }

            checkManualState();
            renderApp();
        }

        // Check if current starting 5 matches default 1-5 rank
        function checkManualState() {
            isManualAdjusted = JSON.stringify(startingFiveIds) !== JSON.stringify(defaultStartingFiveIds);
        }

        // Reset to original SAW rank 1-5
        function resetToDefaultRank() {
            startingFiveIds = [...defaultStartingFiveIds];
            isManualAdjusted = false;
            renderApp();
        }
    </script>

@endsection
