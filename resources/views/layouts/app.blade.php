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
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 48 48" fill="none" stroke="currentColor"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M6.98 37.018c1.289-1.504 3.21-3.28 5.18-2.964c2.137.343 2.444 2.582 4.44 2.964c2.287.438 3.66-2.61 6.66-2.964c2.672-.314 3.002 1.787 4.933 2.627a4.25 4.25 0 0 0 1.727.337c2.71.013 3.696-2.664 5.92-2.964c.984-.132 2.443.169 4.44 2.223m-11.332-6.979c6.687 1.53 11.145 3.275 13.552 3.275m-37 .37c2.643-.264 7.214-6.578 16.89-4.963q.366.06.73.126m13.628-6.656c.851-4.835-2.537-9.475-7.568-10.363s-9.8 2.312-10.651 7.147z"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M31.282 20.486c.851-4.836-.09-9.044-2.102-9.399s-4.334 3.277-5.186 8.112zM25.71 30.787l1.928-10.944h0z"/></svg>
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
                        MASUK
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
