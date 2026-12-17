@extends('layouts.app')

@section('page-title', 'Grafik & Tren Performa Pemain')
@section('page-subtitle', 'Pantau perkembangan performa statistik dan evaluasi lonjakan performa tiap pemain')

@section('content')

    @include('partials.flash')

    {{-- ── 1. SELECTOR PEMAIN & INFO UTAMA ───────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-700 to-indigo-800 text-white flex items-center justify-center font-black text-xl shadow-md flex-shrink-0">
                    #{{ $selectedPemain->nomor_punggung ?? '?' }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-bold text-gray-900">{{ $selectedPemain->nama ?? 'Pilih Pemain' }}</h2>
                        @if ($selectedPemain)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                {{ $selectedPemain->posisi }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Status: <span class="capitalize font-semibold text-emerald-600">{{ $selectedPemain->status ?? '-' }}</span> | Total: {{ $summary['total_pertandingan'] ?? 0 }} Pertandingan Tercatat
                    </p>
                </div>
            </div>

            {{-- Dropdown Pilih Pemain --}}
            <div class="w-full md:w-72">
                <label for="pemain-dropdown" class="block text-xs font-semibold text-gray-600 mb-1">Ganti Pemain:</label>
                <div class="relative">
                    <select id="pemain-dropdown" onchange="if(this.value) window.location.href='{{ route('performa.index') }}?pemain=' + this.value"
                            class="w-full pl-3 pr-8 py-2.5 rounded-xl border border-gray-300 text-sm font-semibold text-gray-800 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none bg-white transition-all shadow-sm">
                        @foreach ($pemainList as $p)
                            <option value="{{ $p->id_pemain }}" {{ $selectedPemain && $selectedPemain->id_pemain == $p->id_pemain ? 'selected' : '' }}>
                                #{{ $p->nomor_punggung }} - {{ $p->nama }} ({{ $p->posisi }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    @if ($selectedPemain && $summary['total_pertandingan'] > 0)

        {{-- ── 2. MULTI-LINE PERFORMANCE CHART (LANGSUNG DI BAWAH INFO PEMAIN) ─────── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-gray-100">
                <div>
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                        </svg>
                        Grafik Perkembangan Metrik dari Waktu ke Waktu
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Klik label di legenda grafik untuk menyembunyikan atau menampilkan garis metrik tertentu.
                    </p>
                </div>
            </div>

            {{-- Chart Canvas Container --}}
            <div class="relative w-full" style="height: 380px;">
                <canvas id="playerPerformanceChart"></canvas>
            </div>
        </div>

        {{-- ── 3. ALERT STATUS TREN & MOMENTUM (LONJAKAN NAIK / TURUN) ────────────── --}}
        @if ($trendAnalysis)
            <div class="mb-8 p-5 rounded-2xl border {{ $trendAnalysis['badgeClass'] }} bg-opacity-30 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-sm">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-white/80 flex items-center justify-center flex-shrink-0 text-xl shadow-xs">
                        @if ($trendAnalysis['status'] === 'LONJAKAN_NAIK')
                            🚀
                        @elseif ($trendAnalysis['status'] === 'LONJAKAN_TURUN')
                            ⚠️
                        @elseif ($trendAnalysis['status'] === 'NAIK_STABIL')
                            ↗️
                        @elseif ($trendAnalysis['status'] === 'TURUN_RINGAN')
                            ↘️
                        @else
                            📊
                        @endif
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-0.5">
                            <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-md border uppercase tracking-wider bg-white">
                                {{ $trendAnalysis['badgeText'] }}
                            </span>
                            @if (isset($trendAnalysis['deltaEff']) && $trendAnalysis['deltaEff'] != 0)
                                <span class="text-xs font-bold {{ $trendAnalysis['deltaEff'] > 0 ? 'text-emerald-700' : 'text-red-700' }}">
                                    ({{ $trendAnalysis['deltaEff'] > 0 ? '+' : '' }}{{ $trendAnalysis['deltaEff'] }} Efisiensi)
                                </span>
                            @endif
                        </div>
                        <p class="text-xs font-medium leading-relaxed mt-1 text-gray-800">
                            {{ $trendAnalysis['pesan'] }}
                        </p>
                    </div>
                </div>

                {{-- Detail Delta Laga Terakhir vs Sebelumnya --}}
                @if (isset($trendAnalysis['deltaPoin']))
                    <div class="flex items-center gap-2 flex-shrink-0 bg-white/80 px-3.5 py-2 rounded-xl border border-gray-200/60 text-xs">
                        <span class="text-gray-500 font-medium">Perubahan Terakhir:</span>
                        <span class="font-bold {{ $trendAnalysis['deltaPoin'] >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            PTS: {{ $trendAnalysis['deltaPoin'] >= 0 ? '+' : '' }}{{ $trendAnalysis['deltaPoin'] }}
                        </span>
                        <span class="text-gray-300">|</span>
                        <span class="font-bold {{ $trendAnalysis['deltaReb'] >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            REB: {{ $trendAnalysis['deltaReb'] >= 0 ? '+' : '' }}{{ $trendAnalysis['deltaReb'] }}
                        </span>
                        <span class="text-gray-300">|</span>
                        <span class="font-bold {{ $trendAnalysis['deltaAst'] >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            AST: {{ $trendAnalysis['deltaAst'] >= 0 ? '+' : '' }}{{ $trendAnalysis['deltaAst'] }}
                        </span>
                        <span class="text-gray-300">|</span>
                        <span class="font-bold {{ $trendAnalysis['deltaTO'] <= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            TO: {{ $trendAnalysis['deltaTO'] >= 0 ? '+' : '' }}{{ $trendAnalysis['deltaTO'] }}
                        </span>
                    </div>
                @endif
            </div>
        @endif

        {{-- ── 4. METRIK RINGKASAN RATA-RATA ──────────────────────────────────────── --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <span class="text-[11px] font-semibold text-amber-600 uppercase tracking-wider block mb-1">Rata-rata Poin</span>
                <span class="text-2xl font-black text-gray-900">{{ $summary['avg_poin'] }}</span>
                <span class="text-[10px] text-gray-400 block mt-0.5">pts / match</span>
            </div>

            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <span class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider block mb-1">Rata-rata Rebound</span>
                <span class="text-2xl font-black text-gray-900">{{ $summary['avg_rebound'] }}</span>
                <span class="text-[10px] text-gray-400 block mt-0.5">reb / match</span>
            </div>

            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <span class="text-[11px] font-semibold text-blue-600 uppercase tracking-wider block mb-1">Rata-rata Assist</span>
                <span class="text-2xl font-black text-gray-900">{{ $summary['avg_assist'] }}</span>
                <span class="text-[10px] text-gray-400 block mt-0.5">ast / match</span>
            </div>

            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <span class="text-[11px] font-semibold text-red-500 uppercase tracking-wider block mb-1">Rata-rata Turnover</span>
                <span class="text-2xl font-black text-gray-900">{{ $summary['avg_turnover'] }}</span>
                <span class="text-[10px] text-gray-400 block mt-0.5">to / match</span>
            </div>

            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <span class="text-[11px] font-semibold text-purple-600 uppercase tracking-wider block mb-1">Kondisi Fisik</span>
                <span class="text-2xl font-black text-purple-900">{{ $summary['skor_fisik'] }}</span>
                <span class="text-[10px] text-gray-400 block mt-0.5">Skala 1 - 5</span>
            </div>

            <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm text-center">
                <span class="text-[11px] font-semibold text-indigo-600 uppercase tracking-wider block mb-1">Kedisiplinan</span>
                <span class="text-2xl font-black text-indigo-900">{{ $summary['skor_disiplin'] }}</span>
                <span class="text-[10px] text-gray-400 block mt-0.5">Skala 1 - 5</span>
            </div>
        </div>

        {{-- ── 5. TABEL RIWAYAT PERTANDINGAN PEMAIN ───────────────────────────────── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-900">Riwayat Detail Statistik Pertandingan</h3>
                <p class="text-xs text-gray-500">Seluruh pertandingan yang pernah diikuti oleh {{ $selectedPemain->nama }}.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50/80 border-b border-gray-100 text-gray-500 font-semibold uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Tanggal</th>
                            <th class="px-6 py-3.5">Lawan</th>
                            <th class="px-6 py-3.5">Jenis</th>
                            <th class="px-6 py-3.5 text-center text-amber-600 font-bold">Poin</th>
                            <th class="px-6 py-3.5 text-center text-emerald-600 font-bold">Rebound</th>
                            <th class="px-6 py-3.5 text-center text-blue-600 font-bold">Assist</th>
                            <th class="px-6 py-3.5 text-center text-red-600 font-bold">Turnover</th>
                            <th class="px-6 py-3.5 text-center">Menit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($riwayatStats as $stat)
                            <tr class="hover:bg-purple-50/20 transition-colors">
                                <td class="px-6 py-4 font-semibold text-gray-900">
                                    {{ date('d M Y', strtotime($stat->tanggal)) }}
                                </td>
                                <td class="px-6 py-4 font-bold text-purple-900">
                                    vs {{ $stat->lawan }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $stat->jenis === 'resmi' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($stat->jenis) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center font-black text-amber-600 text-base">
                                    {{ $stat->poin }}
                                </td>
                                <td class="px-6 py-4 text-center font-black text-emerald-600 text-base">
                                    {{ $stat->rebound }}
                                </td>
                                <td class="px-6 py-4 text-center font-black text-blue-600 text-base">
                                    {{ $stat->assist }}
                                </td>
                                <td class="px-6 py-4 text-center font-black text-red-600 text-base">
                                    {{ $stat->turnover }}
                                </td>
                                <td class="px-6 py-4 text-center text-gray-500 font-medium">
                                    {{ $stat->menit_bermain }}'
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @else
        {{-- EMPTY STATE --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
            <div class="w-16 h-16 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                🏀
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Riwayat Pertandingan</h3>
            <p class="text-sm text-gray-500 max-w-md mx-auto mb-6">
                Pemain <strong>{{ $selectedPemain->nama ?? 'ini' }}</strong> belum memiliki catatan statistik pertandingan. Tambahkan data statistik pertandingan melalui menu Manager untuk melihat grafik performa.
            </p>
            @if (session('role') === 'manager')
                <a href="{{ route('manager.pertandingan.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-purple-700 text-white text-sm font-semibold hover:bg-purple-800 shadow-sm transition-all">
                    Input Statistik Pertandingan
                </a>
            @endif
        </div>
    @endif

    {{-- ── 6. CHART.JS SCRIPT INITIALIZATION ──────────────────────────────────── --}}
    @if ($chartData && count($chartData['labels']) > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ctx = document.getElementById('playerPerformanceChart').getContext('2d');

                const chartLabels = @json($chartData['labels']);
                const poinData    = @json($chartData['poin']);
                const reboundData = @json($chartData['rebound']);
                const assistData  = @json($chartData['assist']);
                const turnoverData= @json($chartData['turnover']);
                const fisikData   = @json($chartData['fisik']);
                const disiplinData= @json($chartData['disiplin']);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartLabels,
                        datasets: [
                            {
                                label: 'Poin (PTS)',
                                data: poinData,
                                borderColor: '#f59e0b', // Amber / Orange
                                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                                tension: 0.3,
                                fill: false,
                                borderWidth: 3,
                                pointRadius: 5,
                                pointHoverRadius: 7,
                            },
                            {
                                label: 'Rebound (REB)',
                                data: reboundData,
                                borderColor: '#10b981', // Emerald / Green
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                tension: 0.3,
                                fill: false,
                                borderWidth: 2.5,
                                pointRadius: 5,
                                pointHoverRadius: 7,
                            },
                            {
                                label: 'Assist (AST)',
                                data: assistData,
                                borderColor: '#3b82f6', // Blue
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                tension: 0.3,
                                fill: false,
                                borderWidth: 2.5,
                                pointRadius: 5,
                                pointHoverRadius: 7,
                            },
                            {
                                label: 'Turnover (TO)',
                                data: turnoverData,
                                borderColor: '#ef4444', // Red
                                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                tension: 0.3,
                                fill: false,
                                borderWidth: 2.5,
                                borderDash: [4, 4], // Dashed line for turnover (cost)
                                pointRadius: 5,
                                pointHoverRadius: 7,
                            },
                            {
                                label: 'Kondisi Fisik (1-5)',
                                data: fisikData,
                                borderColor: '#9333ea', // Purple
                                backgroundColor: 'rgba(147, 51, 234, 0.08)',
                                tension: 0.2,
                                fill: false,
                                borderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                            },
                            {
                                label: 'Kedisiplinan (1-5)',
                                data: disiplinData,
                                borderColor: '#6366f1', // Indigo
                                backgroundColor: 'rgba(99, 102, 241, 0.08)',
                                tension: 0.2,
                                fill: false,
                                borderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 8,
                                    font: {
                                        size: 12,
                                        family: "'Inter', sans-serif",
                                        weight: '600'
                                    },
                                    padding: 20
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(17, 24, 39, 0.95)',
                                titleFont: { size: 13, weight: 'bold' },
                                bodyFont: { size: 12 },
                                padding: 12,
                                cornerRadius: 10,
                                boxPadding: 6
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(229, 231, 235, 0.6)'
                                },
                                ticks: {
                                    font: { size: 11 }
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: { size: 11, weight: '500' }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif

@endsection
