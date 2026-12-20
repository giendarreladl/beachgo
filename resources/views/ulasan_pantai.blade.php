@extends('layouts.app')

@section('title', 'Ulasan ' . $pantai['nama'] . ' - BeachGo')

@section('content')
<section class="w-full max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Pemilih Pantai Cepat -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <a href="{{ route('detail.pantai', $pantaiId) }}" class="text-xs sm:text-sm font-semibold text-ocean-600 hover:text-ocean-700">
            ← Kembali ke Detail {{ $pantai['nama'] }}
        </a>
    </div>

    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-6">
        Ulasan {{ $pantai['nama'] }}
    </h1>

    @if (session('review_success'))
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm" role="alert">
            {{ session('review_success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm" role="alert">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Tulis Ulasan -->
    <form action="{{ route('ulasan.store', $pantaiId) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm mb-6">
        @csrf

        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <h2 class="text-base font-bold text-slate-900">Tulis Ulasan</h2>
            <span class="text-xs text-slate-400">
                Menulis sebagai {{ $user['name'] ?? 'Pengunjung (Login untuk mengirim)' }}
            </span>
        </div>

        <!-- Beri Nilai Bintang -->
        @php $oldRating = (int) old('rating', 0); @endphp
        <div class="mb-4">
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold text-slate-800">Beri Nilai</span>
                <div id="star-selector" class="flex items-center gap-1" role="radiogroup" aria-label="Beri Nilai Bintang">
                    @for ($i = 1; $i <= 5; $i++)
                        <button
                            type="button"
                            data-star="{{ $i }}"
                            class="star-btn p-0.5 text-slate-300 hover:scale-110 transition focus:outline-none"
                            aria-label="{{ $i }} bintang"
                        >
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.690h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </button>
                    @endfor
                </div>
            </div>
            <input type="hidden" name="rating" id="rating-input" value="{{ $oldRating > 0 ? $oldRating : '' }}">
        </div>

        <!-- Ulasanmu -->
        <div class="mb-4">
            <label for="komentar" class="block text-xs font-bold text-slate-800 mb-2">Ulasanmu</label>
            <textarea
                id="komentar"
                name="komentar"
                rows="4"
                placeholder="Ceritakan pengalaman mu di sini"
                class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ocean-500"
            >{{ old('komentar') }}</textarea>
        </div>

        <!-- Preview Foto Jika Dipilih -->
        <div id="foto-preview-wrap" class="hidden mb-4">
            <img id="foto-preview-img" src="" alt="Preview foto ulasan" class="h-28 w-40 object-cover rounded-xl border border-slate-200">
        </div>

        <!-- Tombol Tambah Foto & Kirim Ulasan -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <label class="cursor-pointer inline-flex items-center justify-center bg-sky-200/80 hover:bg-sky-300/80 text-ocean-800 font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-lg transition">
                <span>Tambah foto</span>
                <input type="file" name="foto" id="foto-input" accept="image/*" class="hidden">
            </label>

            <button type="submit" class="inline-flex items-center justify-center bg-ocean-700 hover:bg-ocean-800 text-white font-semibold text-xs sm:text-sm px-6 py-2.5 rounded-lg shadow-sm transition">
                kirim ulasan
            </button>
        </div>
    </form>

    <!-- Ringkasan Rating & Distribusi Bintang -->
    @php
        $ratingNum = (float) str_replace(',', '.', (string) ($ratingRata ?? 0));
        $ratingNum = max(0, min(5, $ratingNum));
    @endphp
    <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm mb-5">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
            <div class="md:col-span-4 flex flex-col items-center md:items-start">
                <div class="text-4xl sm:text-5xl font-extrabold text-slate-900 leading-none">
                    {{ str_replace('.', ',', number_format($ratingNum, 1, '.', '')) }}
                </div>

                <div class="flex items-center gap-1 mt-2.5" aria-label="Rating {{ number_format($ratingNum, 1) }} dari 5">
                    @for ($i = 1; $i <= 5; $i++)
                        @php
                            $fillPercent = max(0, min(100, ($ratingNum - ($i - 1)) * 100));
                            $clipId = 'star-clip-summary-' . $pantaiId . '-' . $i;
                        @endphp
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 20 20" aria-hidden="true">
                            <defs>
                                <clipPath id="{{ $clipId }}">
                                    <rect x="0" y="0" width="{{ $fillPercent * 0.2 }}" height="20" />
                                </clipPath>
                            </defs>
                            <path
                                class="text-slate-300 fill-current"
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.690h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                            />
                            <path
                                clip-path="url(#{{ $clipId }})"
                                class="text-amber-400 fill-current"
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.690h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                            />
                        </svg>
                    @endfor
                </div>

                <p class="text-xs text-slate-500 mt-1.5">Dari {{ $totalUlasan }} ulasan</p>
            </div>

            <div class="md:col-span-8 space-y-2">
                @foreach ([5, 4, 3, 2, 1] as $star)
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-16 text-slate-700 font-medium shrink-0">{{ $star }} bintang</span>
                        <div class="flex-1 h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-400 rounded-full" style="width: {{ $bars[$star]['percent'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Filter Ulasan -->
    <div class="flex flex-wrap items-center gap-2 mb-4">
        <button
            type="button"
            data-filter="semua"
            class="filter-ulasan-btn px-4 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition bg-ocean-700 text-white"
        >
            Semua
        </button>
        <button
            type="button"
            data-filter="foto"
            class="filter-ulasan-btn px-4 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition bg-sky-100 text-ocean-800 hover:bg-sky-200"
        >
            Dengan foto
        </button>
        <button
            type="button"
            data-filter="5"
            class="filter-ulasan-btn px-4 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition bg-sky-100 text-ocean-800 hover:bg-sky-200"
        >
            5 bintang
        </button>
    </div>

    <!-- Daftar Ulasan -->
    <div id="reviews-list" class="space-y-4">
        @foreach ($allReviews as $rev)
            @php
                $revRating = (int) ($rev['rating'] ?? 5);
                $hasPhoto = !empty($rev['foto']) ? '1' : '0';
            @endphp
            <article
                data-rating="{{ $revRating }}"
                data-has-photo="{{ $hasPhoto }}"
                class="review-card bg-white rounded-2xl border border-slate-200 p-5 shadow-sm"
            >
                <div class="flex items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-slate-900 text-white flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        <span class="text-xs font-bold text-slate-900">{{ $rev['nama'] }}</span>
                    </div>

                    <div class="flex items-center gap-0.5">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= $revRating ? 'text-amber-400 fill-amber-400' : 'text-slate-200 fill-slate-200' }}" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.690h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                </div>

                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    "{{ $rev['komentar'] }}"
                </p>

                @if (!empty($rev['foto']))
                    <div class="mt-3">
                        <img src="{{ $rev['foto'] }}" alt="Foto ulasan {{ $rev['nama'] }}" class="h-28 w-44 object-cover rounded-xl border border-slate-100">
                    </div>
                @endif
            </article>
        @endforeach
    </div>
</section>

<script>
    (function () {
        const starButtons = document.querySelectorAll('.star-btn');
        const ratingInput = document.getElementById('rating-input');
        const fotoInput = document.getElementById('foto-input');
        const fotoPreviewWrap = document.getElementById('foto-preview-wrap');
        const fotoPreviewImg = document.getElementById('foto-preview-img');
        const filterButtons = document.querySelectorAll('.filter-ulasan-btn');
        const reviewCards = document.querySelectorAll('.review-card');

        const activeClasses = ['bg-ocean-700', 'text-white'];
        const inactiveClasses = ['bg-sky-100', 'text-ocean-800', 'hover:bg-sky-200'];

        function paintStars(val) {
            starButtons.forEach(function (btn) {
                const n = parseInt(btn.getAttribute('data-star'), 10);
                if (n <= val) {
                    btn.classList.remove('text-slate-300');
                    btn.classList.add('text-amber-400');
                } else {
                    btn.classList.remove('text-amber-400');
                    btn.classList.add('text-slate-300');
                }
            });
        }

        const initialVal = parseInt(ratingInput.value || '0', 10);
        if (initialVal > 0) {
            paintStars(initialVal);
        }

        starButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const val = parseInt(this.getAttribute('data-star'), 10);
                ratingInput.value = val;
                paintStars(val);
            });
        });

        if (fotoInput) {
            fotoInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) {
                    fotoPreviewWrap.classList.add('hidden');
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (e) {
                    fotoPreviewImg.src = e.target.result;
                    fotoPreviewWrap.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            });
        }

        function setFilter(mode) {
            filterButtons.forEach(function (btn) {
                const isActive = btn.getAttribute('data-filter') === mode;
                btn.classList.remove(...activeClasses, ...inactiveClasses);
                btn.classList.add(...(isActive ? activeClasses : inactiveClasses));
                btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });

            reviewCards.forEach(function (card) {
                const cardRating = card.getAttribute('data-rating');
                const hasPhoto = card.getAttribute('data-has-photo') === '1';

                let show = true;
                if (mode === 'foto') show = hasPhoto;
                if (mode === '5') show = cardRating === '5';

                card.classList.toggle('hidden', !show);
            });
        }

        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                setFilter(this.getAttribute('data-filter') || 'semua');
            });
        });

        setFilter('semua');
    })();
</script>
@endsection
