<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - BeachGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ocean: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-slate-200 flex items-center justify-center p-3 sm:p-6">

    <div class="w-full max-w-5xl bg-white rounded-xl shadow-lg overflow-hidden p-4 sm:p-6">
        <!-- Tombol Kembali (<) -->
        <div class="mb-3">
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-700 hover:bg-slate-100 transition" title="Kembali">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Kolom Kiri: Form Daftar -->
            <div class="lg:col-span-6 flex flex-col justify-center px-2 sm:px-6 py-2">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-1.5">
                    Buat Akun Baru
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mb-5">
                    Daftar sekarang untuk mulai merencanakan liburan pantai impian Anda.
                </p>

                <!-- Alert Kesalahan -->
                @if (session('auth_error'))
                    <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm flex items-start gap-2" role="alert">
                        <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('auth_error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm" role="alert">
                        <p class="font-semibold mb-1">Periksa kembali data pendaftaran Anda:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-800 mb-1">Nama</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan Nama"
                            required
                            class="w-full px-3.5 py-2 rounded-lg border {{ $errors->has('name') ? 'border-red-400 bg-red-50/30' : 'border-slate-300' }} text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 transition"
                        >
                        @error('name')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-800 mb-1">Nomor Telepon</label>
                        <input
                            id="phone"
                            type="text"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Masukkan Nomor Telepon"
                            required
                            class="w-full px-3.5 py-2 rounded-lg border {{ $errors->has('phone') ? 'border-red-400 bg-red-50/30' : 'border-slate-300' }} text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 transition"
                        >
                        @error('phone')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-800 mb-1">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan Email"
                            required
                            class="w-full px-3.5 py-2 rounded-lg border {{ $errors->has('email') ? 'border-red-400 bg-red-50/30' : 'border-slate-300' }} text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 transition"
                        >
                        @error('email')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-800 mb-1">Kata Sandi</label>
                        <div class="relative">
                            <input
                                id="reg-password"
                                type="password"
                                name="password"
                                placeholder="Masukkan Kata Sandi"
                                required
                                class="w-full pl-3.5 pr-10 py-2 rounded-lg border {{ $errors->has('password') ? 'border-red-400 bg-red-50/30' : 'border-slate-300' }} text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 transition"
                            >
                            <button
                                type="button"
                                onclick="togglePassword('reg-password', 'eye-register')"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                            >
                                <!-- Default: password tersembunyi -> ikon eye dicoret -->
                                <svg id="eye-register" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm py-2.5 rounded-lg shadow-sm transition mt-1"
                    >
                        Daftar
                    </button>
                </form>

                <p class="text-center text-xs text-slate-600 mt-4">
                    Sudah Punya akun?
                    <a href="{{ route('login') }}" class="text-sky-600 font-semibold hover:underline">Masuk</a>
                </p>
            </div>

            <!-- Kolom Kanan: Banner Foto Pantai -->
            <div class="lg:col-span-6 relative rounded-2xl overflow-hidden min-h-[280px] lg:min-h-[480px] flex flex-col justify-between p-6 sm:p-8 text-white">
                <img
                    src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1000&auto=format&fit=crop"
                    alt="Pantai Tropis BeachGo"
                    class="absolute inset-0 w-full h-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-b from-slate-900/45 via-slate-900/20 to-slate-900/60"></div>

                <div class="relative z-10">
                    <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight drop-shadow-sm">
                        Jelajahi Pesona<br>Pantai Terbaik
                    </h2>
                </div>

                <div class="relative z-10">
                    <p class="text-xs sm:text-sm text-white/95 leading-relaxed max-w-sm">
                        Bergabunglah bersama traveler lainnya dan kelola semua reservasi pantaimu dengan lebih mudah
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const EYE_SLASH_PATH = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
        `;

        const EYE_OPEN_PATH = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        `;

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.innerHTML = isHidden ? EYE_OPEN_PATH : EYE_SLASH_PATH;
        }
    </script>
</body>
</html>
