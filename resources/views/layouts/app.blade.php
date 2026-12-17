<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Starting Five SPK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <div class="flex min-h-screen">

        {{-- ── Sidebar ──────────────────────────────────────────────────── --}}
        <aside class="w-64 flex-shrink-0 flex flex-col"
               style="background: linear-gradient(180deg, #3b0764 0%, #4c1d95 40%, #5b21b6 100%);">

            {{-- Logo / Judul --}}
            <div class="px-6 py-8 border-b border-purple-700/40">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-white font-semibold text-sm leading-tight">Starting Five</p>
                        <p class="text-purple-300 text-xs leading-tight">SPK Basket</p>
                    </div>
                </div>
            </div>

            {{-- Navigasi --}}
            <nav class="flex-1 px-4 py-6 space-y-1">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-purple-200 hover:bg-white/10 hover:text-white transition-all text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white' : '' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('performa.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-purple-200 hover:bg-white/10 hover:text-white transition-all text-sm font-medium {{ request()->routeIs('performa.*') ? 'bg-white/15 text-white' : '' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                    </svg>
                    Grafik Performa
                </a>

                @if (session('role') === 'manager')
                    <div class="pt-4 pb-1">
                        <p class="px-3 text-purple-400 text-xs font-semibold uppercase tracking-wider">Menu Manager</p>
                    </div>

                    <a href="{{ route('manager.pemain.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-purple-200 hover:bg-white/10 hover:text-white transition-all text-sm font-medium {{ request()->routeIs('manager.pemain.*') ? 'bg-white/15 text-white' : '' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Data Pemain
                    </a>

                    <a href="{{ route('manager.pertandingan.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-purple-200 hover:bg-white/10 hover:text-white transition-all text-sm font-medium {{ request()->routeIs('manager.pertandingan.*') ? 'bg-white/15 text-white' : '' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Pertandingan & Statistik
                    </a>

                    <a href="{{ route('manager.upload_fiba.create') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-purple-200 hover:bg-white/10 hover:text-white transition-all text-sm font-medium {{ request()->routeIs('manager.upload_fiba.*') ? 'bg-white/15 text-white' : '' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        Upload PDF Box Score
                    </a>
                @endif

                @if (session('role') === 'pelatih')
                    <div class="pt-4 pb-1">
                        <p class="px-3 text-purple-400 text-xs font-semibold uppercase tracking-wider">Menu Pelatih</p>
                    </div>

                    <a href="{{ route('pelatih.penilaian.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-purple-200 hover:bg-white/10 hover:text-white transition-all text-sm font-medium {{ request()->routeIs('pelatih.penilaian.*') ? 'bg-white/15 text-white' : '' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Skor Fisik & Disiplin
                    </a>

                    <a href="{{ route('pelatih.bobot.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-purple-200 hover:bg-white/10 hover:text-white transition-all text-sm font-medium {{ request()->routeIs('pelatih.bobot.*') ? 'bg-white/15 text-white' : '' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                        Kriteria & Bobot
                    </a>

                    <div class="pt-4 pb-1">
                        <p class="px-3 text-purple-400 text-xs font-semibold uppercase tracking-wider">Analisis SAW</p>
                    </div>

                    <a href="{{ route('pelatih.saw.create') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-purple-200 hover:bg-white/10 hover:text-white transition-all text-sm font-medium {{ request()->routeIs('pelatih.saw.*') ? 'bg-white/15 text-white' : '' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Jalankan SAW
                    </a>
                @endif
            </nav>

            {{-- Footer sidebar: info user + tombol logout --}}
            <div class="px-4 py-4 border-t border-purple-700/40">
                <div class="flex items-center gap-3 px-3 py-2 rounded-lg bg-white/10">
                    <div class="w-8 h-8 rounded-full bg-purple-300/30 flex items-center justify-center flex-shrink-0">
                        <span class="text-white text-xs font-semibold">
                            {{ strtoupper(substr(session('nama', 'U'), 0, 1)) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-white text-xs font-medium truncate">{{ session('nama', '-') }}</p>
                        <p class="text-purple-300 text-xs capitalize truncate">{{ session('role', '-') }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="flex-shrink-0">
                        @csrf
                        <button type="submit" title="Logout"
                                class="text-purple-300 hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ── Area Kanan (Header + Konten) ────────────────────────────── --}}
        <div class="flex-1 flex flex-col overflow-hidden">

            {{-- Header --}}
            <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between flex-shrink-0">
                <div>
                    <h1 class="text-gray-800 font-semibold text-lg">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-gray-400 text-xs mt-0.5">@yield('page-subtitle', 'Sistem Pendukung Keputusan — Starting Five Basket')</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                        {{ session('role') === 'manager' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ ucfirst(session('role', '-')) }}
                    </span>
                </div>
            </header>

            {{-- Konten Utama --}}
            <main class="flex-1 overflow-y-auto p-8 bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
