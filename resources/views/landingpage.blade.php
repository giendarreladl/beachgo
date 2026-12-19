@extends('layouts.app')

@section('title', 'Jelajahi Pantai Impianmu - Pesan Tiket Mudah & Cepat')

@section('content')
    @php
        $resolveGambarBeranda = function ($url): string {
            $url = trim((string) $url);
            if ($url === '') {
                return 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1200&auto=format&fit=crop';
            }
            if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/')) {
                return $url;
            }
            return asset('storage/' . ltrim($url, '/'));
        };

        $kartuPantai = collect($pantaiPopuler ?? []);
    @endphp

    <header class="relative bg-slate-900 text-white overflow-hidden min-h-[580px] flex items-center">
        <!-- Background Image dengan Overlay Biru -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1920&auto=format&fit=crop" alt="Pemandangan Pantai" class="w-full h-full object-cover object-center filter brightness-90">
            <div class="absolute inset-0 bg-gradient-to-r from-ocean-900/80 via-ocean-800/60 to-transparent"></div>
        </div>

        <!-- Konten Hero -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full text-center md:text-left">
            <div class="max-w-2xl">
                <span class="inline-block bg-white/20 backdrop-blur-md text-ocean-100 text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-full mb-4">
                    🌊 Destinasi Wisata Pantai Terbaik
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight mb-6">
                    Jelajahi Keindahan Pantai Impianmu
                </h1>
                <p class="text-lg sm:text-xl text-slate-100 font-normal mb-8 leading-relaxed">
                    Nikmati liburan sempurna tanpa repot. Pesan tiket masuk pantai favoritmu secara online, cepat, dan aman hanya dalam beberapa klik.
                </p>
            </div>
        </div>
    </header>

    <!-- 4. SECTION PANTAI POPULER / REKOMENDASI -->
    <section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-24 scroll-mt-28 mt-24">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Pantai Populer & Rekomendasi</h2>
            <p class="text-slate-600 mt-2">Pilihan destinasi pantai terbaik dengan pemandangan menakjubkan dan fasilitas lengkap.</p>
        </div>

        <!-- Grid 3 Kolom Card -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($kartuPantai as $p)
                @php
                    $idPantai = is_array($p) ? ($p['id'] ?? 1) : ($p->id ?? 1);
                    $namaPantai = is_array($p) ? ($p['nama'] ?? 'Pantai') : ($p->nama ?? 'Pantai');
                    $lokasiPantai = is_array($p) ? ($p['lokasi'] ?? '') : ($p->lokasi ?? '');
                    $deskripsiPantai = is_array($p) ? ($p['deskripsi'] ?? '') : ($p->deskripsi ?? '');
                    $ratingPantai = (float) (is_array($p) ? ($p['rating'] ?? 0) : ($p->rating ?? 0));
                    $hargaWeekday = is_array($p) ? ($p['harga_weekday'] ?? 'Rp 0') : ($p->harga_weekday ?? 'Rp 0');
                    $gambarRaw = is_array($p)
                        ? ($p['gambar_tampil'] ?? $p['gambar_utama'] ?? $p['gambar'] ?? '')
                        : ($p->gambar_tampil ?? $p->gambar_utama ?? $p->gambar ?? '');
                    $srcGambar = $resolveGambarBeranda($gambarRaw);
                @endphp

                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-slate-100 overflow-hidden transition-all duration-300 flex flex-col group">
                    <div class="relative h-56 overflow-hidden bg-slate-100">
                        <img src="{{ $srcGambar }}" alt="{{ $namaPantai }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold text-slate-800 flex items-center space-x-1 shadow-sm">
                            <svg class="w-4 h-4 text-amber-500 fill-amber-500" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.690h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span>{{ number_format($ratingPantai, 1) }}</span>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-center text-xs font-semibold text-ocean-600 mb-1">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $lokasiPantai }}
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 group-hover:text-ocean-600 transition">{{ $namaPantai }}</h3>
                        <p class="text-slate-500 text-sm mt-2 mb-6 line-clamp-2">{{ $deskripsiPantai }}</p>
                        <div class="mt-auto flex items-center justify-between pt-4 border-t border-slate-100">
                            <div>
                                <span class="text-xs text-slate-400 block">Mulai dari</span>
                                <span class="text-lg font-extrabold text-ocean-700">{{ $hargaWeekday }}</span>
                            </div>
                            <a href="{{ route('detail.pantai', $idPantai) }}" class="bg-ocean-50 hover:bg-ocean-600 hover:text-white text-ocean-600 font-semibold px-4 py-2.5 rounded-xl text-sm transition">
                                Lihat Detail & Booking
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-slate-100 text-slate-500">
                    Belum ada data pantai populer.
                </div>
            @endforelse
        </div>

        <div class="flex justify-center mt-8">
            <a href="{{ route('katalog.pantai') }}" class="bg-ocean-600 w-[30%] min-w-[200px] text-center hover:bg-ocean-700 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-md shadow-ocean-600/20 transition transform hover:-translate-y-0.5">
                Katalog Pantai
            </a>
        </div>
    </section>

    <!-- 5. SECTION KEUNGGULAN LAYANAN -->
    <section id="keunggulan" class="bg-slate-100 py-20 mb-24 border-y border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Kenapa Memilih BeachGo?</h2>
                <p class="text-slate-600 mt-2">Kami memberikan kemudahan dan kenyamanan penuh untuk liburan pantai Anda.</p>
            </div>

            <!-- Grid 4 Kolom -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center hover:-translate-y-1 transition duration-300">
                    <div class="w-14 h-14 bg-ocean-50 text-ocean-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Pemesanan Cepat</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Pesan tiket masuk dalam hitungan detik tanpa ribet, langsung dari gadget Anda.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center hover:-translate-y-1 transition duration-300">
                    <div class="w-14 h-14 bg-ocean-50 text-ocean-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Tanpa Antre</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Cukup tunjukkan e-ticket di pintu masuk lokasi wisata tanpa perlu mengantre panjang.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center hover:-translate-y-1 transition duration-300">
                    <div class="w-14 h-14 bg-ocean-50 text-ocean-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Pembayaran Aman</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Didukung berbagai metode pembayaran instan, transfer bank, dan e-wallet terpercaya.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center hover:-translate-y-1 transition duration-300">
                    <div class="w-14 h-14 bg-ocean-50 text-ocean-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Garansi Refund</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Jaminan pengembalian dana penuh jika terjadi pembatalan sepihak dari pihak destinasi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. FOOTER -->
    <footer class="bg-slate-900 text-slate-400 pt-16 pb-12 border-t border-slate-800 h-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <div class="md:col-span-1">
                    <a href="#" class="flex items-center space-x-2 text-white font-extrabold text-2xl tracking-tight mb-4">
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
                    <p class="text-sm text-slate-400 leading-relaxed mb-4">
                        Platform terpercaya untuk reservasi tiket destinasi wisata pantai terbaik di seluruh Indonesia dengan cepat, aman, dan mudah.
                    </p>
                </div>

                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Tautan Navigasi</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="#" class="hover:text-white transition">Beranda Utama</a></li>
                        <li><a href="#katalog" class="hover:text-white transition">Katalog Destinasi</a></li>
                        <li><a href="#keunggulan" class="hover:text-white transition">Keunggulan Layanan</a></li>
                        <li><a href="#testimoni" class="hover:text-white transition">Ulasan Pengunjung</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Wilayah Populer</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="#" class="hover:text-white transition">Pantai di Jawa Tengah</a></li>
                        <li><a href="#katalog" class="hover:text-white transition">Pantai di Yogyakarta</a></li>
                        <li><a href="#" class="hover:text-white transition">Pantai di Jawa Timur</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Kontak Kami</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-ocean-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Jl. Tanjung No. 75, Purwokerto Selatan, Jawa Tengah</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-ocean-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>support@BeachGo.id</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-ocean-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>+62 812-3456-7890</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500">
                <p>&copy; 2026 BeachGo. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 sm:mt-0">
                    <a href="#" class="hover:text-slate-400 transition">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-slate-400 transition">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>
@endsection
