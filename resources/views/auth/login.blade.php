<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — Starting Five SPK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gray-50">

    <div class="min-h-screen flex">

        {{-- ── Panel Kiri: Branding ─────────────────────────────────────── --}}
        <div class="hidden lg:flex lg:w-1/2 flex-col justify-between p-12"
             style="background: linear-gradient(145deg, #3b0764 0%, #4c1d95 50%, #6d28d9 100%);">

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/>
                    </svg>
                </div>
                <span class="text-white font-semibold text-lg">Starting Five SPK</span>
            </div>

            <div>
                <h2 class="text-white text-4xl font-bold leading-tight mb-4">
                    Sistem Pendukung<br>Keputusan Basket
                </h2>
                <p class="text-purple-200 text-base leading-relaxed max-w-sm">
                    Tentukan starting five terbaik menggunakan metode SAW berbasis data statistik pertandingan dan penilaian pemain.
                </p>
            </div>

            <div class="flex gap-6">
                <div>
                    <p class="text-white text-2xl font-bold">SAW</p>
                    <p class="text-purple-300 text-xs">Metode Analisis</p>
                </div>
                <div>
                    <p class="text-white text-2xl font-bold">5</p>
                    <p class="text-purple-300 text-xs">Posisi Pemain</p>
                </div>
                <div>
                    <p class="text-white text-2xl font-bold">6</p>
                    <p class="text-purple-300 text-xs">Kriteria Penilaian</p>
                </div>
            </div>
        </div>

        {{-- ── Panel Kanan: Form Login ───────────────────────────────────── --}}
        <div class="flex-1 flex items-center justify-center px-8 py-12">
            <div class="w-full max-w-sm">

                {{-- Logo mobile (hanya tampil di layar kecil) --}}
                <div class="flex items-center gap-2 mb-10 lg:hidden">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#4c1d95;">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/>
                        </svg>
                    </div>
                    <span class="font-semibold text-gray-800">Starting Five SPK</span>
                </div>

                <h2 class="text-gray-900 text-2xl font-bold mb-1">Selamat Datang</h2>
                <p class="text-gray-500 text-sm mb-8">Masukkan kredensial Anda untuk melanjutkan.</p>

                {{-- Flash: pesan sukses (setelah logout) --}}
                @if (session('success'))
                    <div class="mb-4 flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-lg">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Flash: pesan error (diarahkan paksa) --}}
                @if (session('error'))
                    <div class="mb-4 flex items-center gap-2 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Form Login --}}
                <form action="{{ route('login') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Username --}}
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Username
                        </label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username Anda"
                            autocomplete="username"
                            class="w-full px-4 py-2.5 rounded-lg border text-sm text-gray-900 placeholder-gray-400 bg-white
                                   transition-all outline-none
                                   {{ $errors->has('username') ? 'border-red-400 ring-1 ring-red-400' : 'border-gray-300 focus:border-purple-500 focus:ring-1 focus:ring-purple-500' }}"
                        >
                        @error('username')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password Anda"
                                autocomplete="current-password"
                                class="w-full px-4 py-2.5 pr-10 rounded-lg border text-sm text-gray-900 placeholder-gray-400 bg-white
                                       transition-all outline-none
                                       {{ $errors->has('password') ? 'border-red-400 ring-1 ring-red-400' : 'border-gray-300 focus:border-purple-500 focus:ring-1 focus:ring-purple-500' }}"
                            >
                            {{-- Toggle show/hide password --}}
                            <button type="button" onclick="togglePassword()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                                <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol Login --}}
                    <button type="submit"
                            class="w-full py-2.5 rounded-lg text-white text-sm font-semibold transition-all
                                   hover:opacity-90 active:scale-[0.98]"
                            style="background: linear-gradient(135deg, #6d28d9 0%, #4c1d95 100%);">
                        Masuk
                    </button>
                </form>

                <p class="text-center text-gray-400 text-xs mt-8">
                    SPK Starting Five &copy; {{ date('Y') }}
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7
                             a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243
                             M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29
                             M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7
                             a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>`;
            } else {
                input.type = 'password';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7
                             -1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
            }
        }
    </script>

</body>
</html>
