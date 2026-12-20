@extends('layouts.app')

@section('title', $pantai['nama'] . ' - BeachGo')

@section('content')

@php
    $pantaiId = (int) ($pantai['id'] ?? $pantai->id);
    $authUserId = (int) (session('auth_user.id') ?? 0);

    $isSaved = isset($isSaved)
        ? (bool) $isSaved
        : ($authUserId > 0
            ? \Illuminate\Support\Facades\DB::table('destinasi_tersimpan')
                ->where('pengguna_id', $authUserId)
                ->where('pantai_id', $pantaiId)
                ->exists()
            : false);

    // Sinkronkan jumlah ulasan, rata-rata rating, dan ulasan unggulan langsung dari ulasan_pantai
    $ulasanQuery = \Illuminate\Support\Facades\DB::table('ulasan_pantai')
        ->where('pantai_id', $pantaiId);

    $statsUlasan = (clone $ulasanQuery)
        ->selectRaw('COUNT(*) as total, COALESCE(AVG(rating), 0) as rata_rata')
        ->first();

    $jumlahUlasanDb = (int) ($statsUlasan->total ?? 0);
    $ratingRataDb = $jumlahUlasanDb > 0
        ? number_format((float) $statsUlasan->rata_rata, 1, '.', '')
        : '0.0';

    $ulasanTerbaruDb = (clone $ulasanQuery)
        ->orderByDesc('id')
        ->first();

    $namaPengulasDb = null;
    if ($ulasanTerbaruDb) {
        $namaPengulasDb = $ulasanTerbaruDb->nama_pengguna
            ?? $ulasanTerbaruDb->nama_pengulas
            ?? $ulasanTerbaruDb->nama
            ?? null;

        if (!$namaPengulasDb && isset($ulasanTerbaruDb->pengguna_id)) {
            $penggunaRow = \Illuminate\Support\Facades\DB::table('pengguna')
                ->where('id', (int) $ulasanTerbaruDb->pengguna_id)
                ->first();
            $namaPengulasDb = $penggunaRow->nama ?? $penggunaRow->name ?? null;
        }
        $namaPengulasDb = $namaPengulasDb ?: 'Pengunjung';
    }

    $resolveImg = function ($url): string {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/')) {
            return $url;
        }
        return asset('storage/' . ltrim($url, '/'));
    };

    // Ambil galeri apa adanya (urutannya dijaga, tidak di-unique agar tidak membuang foto berbeda)
    $rawGaleri = $pantai['galeri'] ?? [];
    if ($rawGaleri instanceof \Illuminate\Support\Collection) {
        $rawGaleri = $rawGaleri->all();
    }

    $galeriList = [];
    foreach ((array) $rawGaleri as $item) {
        $resolved = $resolveImg($item);
        if ($resolved !== '') {
            $galeriList[] = $resolved;
        }
    }

    $gambarUtama = $resolveImg($pantai['gambar'] ?? '');
    if (empty($galeriList) && $gambarUtama !== '') {
        $galeriList = [$gambarUtama];
    }

    $totalFoto = count($galeriList);
    $sisaFoto = max(0, $totalFoto - 3);

    $foto1 = $galeriList[0] ?? $gambarUtama;
    $foto2 = $galeriList[1] ?? $foto1;
    $foto3 = $galeriList[2] ?? $foto2;
@endphp

@if (session('saved_success'))
    <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm flex items-center justify-between gap-3" role="alert">
        <span>{{ session('saved_success') }}</span>
        <a href="{{ route('destinasi.tersimpan') }}" class="font-bold underline shrink-0">
            Lihat Destinasi Tersimpan →
        </a>
    </div>
@endif

<section class="w-full max-w-none px-3 sm:px-6 py-6 bg-slate-100/70 min-h-screen">
    <!-- Tombol kembali -->
    <div class="mb-4">
        <a href="{{ route('katalog.pantai') }}" class="inline-flex items-center text-sm font-semibold text-ocean-700 hover:text-ocean-800">
            ← Kembali ke Katalog Pantai
        </a>
    </div>

    <!-- Galeri 3 Kotak (1 Besar Kiri, 2 Bertumpuk Kanan) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 mb-6">
        <div
            class="lg:col-span-8 h-64 sm:h-80 lg:h-[420px] rounded-2xl overflow-hidden bg-slate-200 shadow-sm cursor-pointer"
            onclick="bukaModalGaleri(0)"
        >
            <img id="fotoKotak1" src="{{ $foto1 }}" alt="{{ $pantai['nama'] }} 1" class="w-full h-full object-cover">
        </div>

        <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-3 h-44 sm:h-52 lg:h-[420px]">
            <div
                class="rounded-2xl overflow-hidden bg-slate-200 shadow-sm h-full cursor-pointer"
                onclick="bukaModalGaleri({{ $totalFoto > 1 ? 1 : 0 }})"
            >
                <img id="fotoKotak2" src="{{ $foto2 }}" alt="{{ $pantai['nama'] }} 2" class="w-full h-full object-cover">
            </div>

            <div class="relative rounded-2xl overflow-hidden bg-slate-200 shadow-sm h-full cursor-pointer" onclick="bukaModalGaleri({{ $totalFoto > 2 ? 2 : 0 }})">
                <img id="fotoKotak3" src="{{ $foto3 }}" alt="{{ $pantai['nama'] }} 3" class="w-full h-full object-cover">

                @if ($totalFoto > 3)
                    <button
                        type="button"
                        onclick="event.stopPropagation(); bukaModalGaleri(0);"
                        class="absolute bottom-3 right-3 px-3.5 py-2 rounded-xl bg-slate-900/85 hover:bg-slate-900 text-white text-xs font-semibold shadow-md backdrop-blur-sm transition"
                    >
                        Lihat gambar (+{{ $sisaFoto }})
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Judul Pantai & Tombol Save Destination -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
            {{ $pantai['nama'] }}
        </h1>

        <form action="{{ route('destinasi.toggle', $pantai['id'] ?? $pantai->id) }}" method="POST">
            @csrf
            <button
                type="submit"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold border transition shadow-sm
                    {{ $isSaved
                        ? 'bg-emerald-100 border-emerald-300 text-emerald-700 hover:bg-emerald-200/80'
                        : 'bg-sky-700 border-sky-700 text-white hover:bg-sky-800' }}"
            >
                <svg
                    class="w-4 h-4 transition-colors {{ $isSaved ? 'text-emerald-700' : 'text-white' }}"
                    viewBox="0 0 24 24"
                    fill="{{ $isSaved ? 'currentColor' : 'none' }}"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                </svg>
                <span>{{ $isSaved ? 'Tersimpan' : 'Simpan Destinasi' }}</span>
            </button>
        </form>
    </div>

    <!-- Konten Utama 2 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                <h2 class="text-base sm:text-lg font-bold text-slate-900 mb-3">
                    Mengenai {{ $pantai['nama'] }}
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $pantai['deskripsi'] }}
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                <h2 class="text-base sm:text-lg font-bold text-slate-900 mb-1">Lokasi</h2>
                <p class="text-xs sm:text-sm text-slate-500 mb-4">{{ $pantai['alamat_lengkap'] }}</p>

                <div class="w-full h-64 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 mb-4">
                    <iframe
                        src="{{ $pantai['maps_embed'] ?? 'https://www.google.com/maps?q=' . urlencode($pantai['nama'] . ' ' . $pantai['lokasi']) . '&output=embed' }}"
                        class="w-full h-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                <p class="text-xs text-slate-500 mb-1">Tiket mulai dari</p>
                <div class="flex items-baseline gap-1.5 mb-5">
                    <span class="text-2xl font-extrabold text-ocean-700">{{ $pantai['harga_weekday'] }}</span>
                    <span class="text-xs text-slate-500">/ orang</span>
                </div>

                <div class="border-t border-slate-200 pt-3 mb-4">
                    <h3 class="text-xs font-bold text-slate-800 mb-2">Jam operasional</h3>
                    <div class="flex justify-between text-xs py-1.5 border-b border-slate-100">
                        <span class="text-slate-600">Jam buka</span>
                        <span class="font-bold text-slate-900">{{ $pantai['jam_buka'] }}</span>
                    </div>
                    <div class="flex justify-between text-xs py-1.5">
                        <span class="text-slate-600">Jam tutup</span>
                        <span class="font-bold text-slate-900">{{ $pantai['jam_tutup'] }}</span>
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-3 mb-4">
                    <h3 class="text-xs font-bold text-slate-800 mb-2">Harga tiket masuk</h3>
                    <div class="flex justify-between text-xs py-1.5 border-b border-slate-100">
                        <span class="text-slate-600">Weekdays (Sen-Jum)</span>
                        <span class="font-bold text-slate-900">{{ $pantai['harga_weekday'] }}</span>
                    </div>
                    <div class="flex justify-between text-xs py-1.5">
                        <span class="text-slate-600">Weekend (Sab-Min)</span>
                        <span class="font-bold text-slate-900">{{ $pantai['harga_weekend'] }}</span>
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-3 mb-6">
                    <h3 class="text-xs font-bold text-slate-800 mb-3">Fasilitas</h3>
                    <div class="grid grid-cols-3 gap-3 text-center">
                        @foreach ($pantai['fasilitas'] as $fasilitas)
                            <div class="flex flex-col items-center gap-1.5">
                                <span class="text-[11px] font-medium text-slate-600 leading-tight">{{ $fasilitas }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('pemesanan.create', $pantai['id']) }}" class="block w-full text-center bg-ocean-700 hover:bg-ocean-800 text-white font-semibold text-sm py-3 rounded-xl shadow-sm transition">
                    Pesan Tiket
                </a>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                <h3 class="text-sm font-bold text-slate-900 mb-2">Ulasan</h3>
                <div class="flex items-center gap-1.5 text-xs text-slate-700 pb-3 mb-3 border-b border-slate-200">
                    <span class="text-amber-400 text-sm">★</span>
                    <span class="font-bold text-slate-900">{{ $ratingRataDb }}</span>
                    <span class="text-slate-500">dari {{ number_format($jumlahUlasanDb, 0, ',', '.') }} ulasan</span>
                </div>

                @if ($ulasanTerbaruDb)
                    @php
                        $komentarDb = $ulasanTerbaruDb->komentar ?? $ulasanTerbaruDb->ulasan ?? '';
                    @endphp
                    <div class="mb-4">
                        <div class="flex items-center gap-2 mb-1.5">
                            <div class="w-6 h-6 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-[10px] font-bold">
                                {{ strtoupper(substr($namaPengulasDb, 0, 1)) }}
                            </div>
                            <span class="text-xs font-semibold text-slate-800">{{ $namaPengulasDb }}</span>
                            <span class="text-xs font-bold text-slate-900">★ {{ $ulasanTerbaruDb->rating }}</span>
                        </div>
                        @if ($komentarDb !== '')
                            <p class="text-xs text-slate-600 italic leading-relaxed">
                                "{{ $komentarDb }}"
                            </p>
                        @endif
                    </div>
                @endif

                <a href="{{ route('ulasan.pantai', $pantai['id']) }}" class="block w-full text-center bg-ocean-700 hover:bg-ocean-800 text-white font-semibold text-sm py-2.5 rounded-xl shadow-sm transition">
                    Tulis Ulasan
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Modal Lihat Semua Gambar -->
<div id="modalGaleriPantai" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-4" onclick="tutupModalGaleri()">
    <div class="relative w-full max-w-4xl rounded-2xl bg-slate-900 p-4 sm:p-6 text-white shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-3">
            <span id="modalGaleriCounter" class="text-sm font-semibold text-slate-200">1 / {{ max(1, $totalFoto) }}</span>
            <button
                type="button"
                onclick="tutupModalGaleri()"
                class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-semibold"
            >
                Tutup ✕
            </button>
        </div>

        <div class="relative h-64 sm:h-[420px] rounded-xl overflow-hidden bg-black mb-4">
            <img id="modalGaleriImg" src="{{ $foto1 }}" alt="{{ $pantai['nama'] }}" class="w-full h-full object-contain">

            @if ($totalFoto > 1)
                <button
                    type="button"
                    onclick="geserModalGaleri(-1)"
                    class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 text-slate-900 font-bold shadow"
                >
                    &lsaquo;
                </button>
                <button
                    type="button"
                    onclick="geserModalGaleri(1)"
                    class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 text-slate-900 font-bold shadow"
                >
                    &rsaquo;
                </button>
            @endif
        </div>

        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @foreach ($galeriList as $idx => $foto)
                <button
                    type="button"
                    onclick="setModalIndex({{ $idx }})"
                    class="modal-thumb shrink-0 w-24 h-16 rounded-lg overflow-hidden border-2 transition {{ $idx === 0 ? 'border-sky-400' : 'border-transparent opacity-65 hover:opacity-100' }}"
                >
                    <img src="{{ $foto }}" alt="Foto {{ $idx + 1 }}" class="w-full h-full object-cover">
                </button>
            @endforeach
        </div>
    </div>
</div>

<script>
    (() => {
        const daftarFoto = @json($galeriList);
        let idxAktif = 0;

        function sinkronModal() {
            if (!daftarFoto.length) return;
            idxAktif = (idxAktif + daftarFoto.length) % daftarFoto.length;

            const img = document.getElementById('modalGaleriImg');
            const counter = document.getElementById('modalGaleriCounter');
            if (img) img.src = daftarFoto[idxAktif];
            if (counter) counter.textContent = `${idxAktif + 1} / ${daftarFoto.length}`;

            document.querySelectorAll('.modal-thumb').forEach((btn, i) => {
                const aktif = i === idxAktif;
                btn.classList.toggle('border-sky-400', aktif);
                btn.classList.toggle('border-transparent', !aktif);
                btn.classList.toggle('opacity-65', !aktif);
            });
        }

        window.bukaModalGaleri = (index = 0) => {
            if (!daftarFoto.length) return;
            idxAktif = index;
            sinkronModal();
            const modal = document.getElementById('modalGaleriPantai');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        window.tutupModalGaleri = () => {
            const modal = document.getElementById('modalGaleriPantai');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        window.setModalIndex = (index) => {
            idxAktif = index;
            sinkronModal();
        };

        window.geserModalGaleri = (delta) => {
            idxAktif += delta;
            sinkronModal();
        };
    })();
</script>
@endsection
