<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BeachGo - Jelajahi Pantai Impianmu')</title>

    <!-- Tailwind CSS CDN & Konfigurasi Warna Ocean -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ocean: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0284c7',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">

    @php
        $isAdminPage = request()->routeIs('admin.*');
        $isAdminUser = (session('auth_user.role') ?? 'pengunjung') === 'admin';
    @endphp

    <!-- NAVBAR TETAP DI SEMUA HALAMAN -->
    <nav class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm transition-all">
        <div class="w-full max-w-none px-3 sm:px-6 h-20 flex justify-between items-center">
            <!-- Logo di Kiri -->
            <a href="{{ $isAdminUser ? route('admin.pantai.index') : url('/') }}" class="flex items-center space-x-2 text-ocean-700 font-extrabold text-2xl tracking-tight">
                <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <g fill="none">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12.6 16.17s-.15-2.91.72-5.18s2.39-3.56 2.39-3.56m.02-.36a4 4 0 0 0-1.97-.73a4.3 4.3 0 0 0-2.46.43m10.25 1.07a5 5 0 0 0-2.53-1.1a5 5 0 0 0-3.14.47" />
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.23 11.06a4 4 0 0 0-.5-2.16a4.6 4.6 0 0 0-1.8-1.92m-.09 0c.08-.54-.1-1.56-.57-2.47A5 5 0 0 0 13.2 2.3M2.59 18.72c2.44-1.33 5.16-2.07 9.47-2.06c4.29 0 6.97.82 9.43 2.06" />
                        <path fill="currentColor" d="M5.34 8.15a2.66 2.66 0 1 0 0-5.33a2.66 2.66 0 0 0 0 5.33" opacity=".2" />
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5.34 8.15a2.66 2.66 0 1 1 0-5.33a2.66 2.66 0 0 1 0 5.33" />
                        <path fill="currentColor" d="M2.35 18.7v1.4c0 .92 0 1.38.28 1.66c.27.28.72.28 1.63.28h15.47c.96 0 1.44 0 1.74-.3c.3-.32.3-.81.3-1.8V18.7L16.84 17l-4.4-.19l-4.44.2z" opacity=".2" />
                    </g>
                </svg>
                <span>BeachGo</span>
            </a>

            <!-- Menu Desktop (disembunyikan khusus halaman admin) -->
            @unless ($isAdminPage)
                <div class="hidden md:flex items-center space-x-6 text-sm font-semibold text-slate-600">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-ocean-600' : 'hover:text-ocean-600' }} transition">
                        Beranda
                    </a>

                    <a href="{{ session('auth_user') ? route('katalog.pantai') : (request()->routeIs('home') ? '#katalog' : route('home') . '#katalog') }}" class="{{ request()->routeIs('katalog.pantai') ? 'text-ocean-600' : 'hover:text-ocean-600' }} transition">
                        Katalog Pantai
                    </a>


                   @if (request()->routeIs('home'))
                        <a href="#keunggulan" class="hover:text-ocean-600 transition">
                            Keunggulan</a>
                    @elseif (session('auth_user') && !$isAdminUser)
                        <a href="{{ route('destinasi.tersimpan') }}" class="{{ request()->routeIs('destinasi.tersimpan') ? 'text-ocean-600' : 'hover:text-ocean-600' }} transition">
                            Tersimpan</a>
                        <a href="{{ route('history.booking') }}" class="{{ request()->routeIs('history.booking') ? 'text-ocean-600' : 'hover:text-ocean-600' }} transition">
                            Riwayat</a>
                    @endif

                </div>
            @endunless

            <!-- Tombol Auth di Kanan -->
            <div class="flex items-center space-x-3">
                @if (session('auth_user'))
                    @if ($isAdminUser)
                        <span class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-full border border-slate-200 bg-white">
                            <span class="w-8 h-8 rounded-full bg-ocean-100 text-ocean-700 flex items-center justify-center overflow-hidden shrink-0">
                                @if (!empty(session('auth_user.avatar')))
                                    <img src="{{ session('auth_user.avatar') }}" alt="Foto {{ session('auth_user.name') }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </span>
                            <span class="hidden sm:inline text-xs font-semibold text-slate-700 pr-1">
                                Halo, {{ session('auth_user.name') }}
                            </span>
                        </span>
                    @else
                        <a
                            href="{{ route('profile') }}"
                            title="Buka Profile"
                            class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-full border border-slate-200 hover:border-ocean-300 bg-white hover:bg-ocean-50/50 transition"
                        >
                            <span class="w-8 h-8 rounded-full bg-ocean-100 text-ocean-700 flex items-center justify-center overflow-hidden shrink-0">
                                @if (!empty(session('auth_user.avatar')))
                                    <img src="{{ session('auth_user.avatar') }}" alt="Foto {{ session('auth_user.name') }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </span>
                            <span class="hidden sm:inline text-xs font-semibold text-slate-700 pr-1">
                                Halo, {{ session('auth_user.name') }}
                            </span>
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold px-4 py-2 rounded-full transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-ocean-600 hover:bg-ocean-700 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-md shadow-ocean-600/20 transition transform hover:-translate-y-0.5">
                        Login
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <!-- ISI HALAMAN BERBEDA-BEDA -->
    <main>
        @yield('content')
    </main>

</body>
</html>
