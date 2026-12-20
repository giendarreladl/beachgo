@extends('layouts.app')

@section('title', 'Pemesanan Tiket - BeachGo')

@section('content')
@php
    $parseHarga = static function ($val): int {
        if (is_int($val) || is_float($val)) {
            return (int) round($val);
        }
        if (is_string($val)) {
            $trimmed = trim($val);
            if ($trimmed === '') {
                return 0;
            }
            if (is_numeric($trimmed)) {
                return (int) round((float) $trimmed);
            }
            // Buang desimal seperti ",00" sebelum ambil digit agar "Rp 20.000,00" jadi 20000
            $cleaned = preg_replace('/,\d{1,2}$/', '', $trimmed);
            $digits = preg_replace('/\D/', '', (string) $cleaned);
            return $digits !== '' ? (int) $digits : 0;
        }
        return 0;
    };

    $fallbackSatuan = $parseHarga($hargaSatuan ?? 0);
    if ($fallbackSatuan === 0) {
        $fallbackSatuan = $parseHarga($pantai['harga'] ?? '');
    }

    $hargaWeekday = $parseHarga($pantai['harga_weekday_raw'] ?? $pantai['harga_weekday'] ?? 0);
    $hargaWeekend = $parseHarga($pantai['harga_weekend_raw'] ?? $pantai['harga_weekend'] ?? 0);

    if ($hargaWeekday === 0) {
        $hargaWeekday = $fallbackSatuan;
    }
    if ($hargaWeekend === 0) {
        $hargaWeekend = $hargaWeekday;
    }

    $initialQty = max(1, min(50, (int) old('jumlah_tiket', 2)));
    $initialTanggal = (string) old('tanggal_kunjungan', now()->toDateString());
    $initialIsWeekend = in_array(\Carbon\Carbon::parse($initialTanggal)->dayOfWeekIso, [6, 7], true);
    $initialHargaSatuan = $initialIsWeekend ? ($hargaWeekend ?: $hargaWeekday) : ($hargaWeekday ?: $hargaWeekend);
@endphp

<section class="w-full max-w-5xl mx-auto px-3 sm:px-6 py-6">
    <div class="mb-5">
        <a href="{{ route('detail.pantai', $pantai['id']) }}" class="text-xs sm:text-sm font-semibold text-ocean-600 hover:text-ocean-700">
            ← Kembali ke Detail {{ $pantai['nama'] }}
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Pembayaran</h1>
    </div>

    @if ($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm" role="alert">
            <p class="font-bold mb-1">Periksa kembali data pemesanan Anda:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pemesanan.store', $pantai['id']) }}" method="POST" id="form-pemesanan" class="space-y-6">
        @csrf

        <!-- Data Pemesanan -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm">
            <h2 class="text-base sm:text-lg font-bold text-slate-900 mb-4">Data Pemesanan</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nama_lengkap" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama_lengkap"
                        name="nama_lengkap"
                        value="{{ old('nama_lengkap', $user['name'] ?? '') }}"
                        placeholder="Sesuai KTP"
                        class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ocean-500"
                    >
                </div>

                <div>
                    <label for="tanggal_kunjungan" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Kunjungan</label>
                    <input
                        type="date"
                        id="tanggal_kunjungan"
                        name="tanggal_kunjungan"
                        value="{{ $initialTanggal }}"
                        class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ocean-500"
                    >
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user['email'] ?? '') }}"
                        placeholder="nama@email.com"
                        class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ocean-500"
                    >
                </div>

                <div>
                    <label for="no_whatsapp" class="block text-xs font-bold text-slate-700 mb-1.5">No WhatsApp</label>
                    <input
                        type="text"
                        id="no_whatsapp"
                        name="no_whatsapp"
                        value="{{ old('no_whatsapp', ($user['phone'] ?? '') !== '-' ? ($user['phone'] ?? '') : '') }}"
                        placeholder="08xx xxxx xxxx"
                        class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ocean-500"
                    >
                </div>
            </div>

            <!-- Kontrol Jumlah Tiket (- / +) -->
            <div class="mt-5 flex flex-wrap items-center gap-3">
                <div class="inline-flex items-center border border-slate-200 rounded-xl overflow-hidden">
                    <button type="button" id="btn-minus" class="w-9 h-9 bg-sky-100 hover:bg-sky-200 text-ocean-700 font-bold text-base transition">-</button>
                    <input
                        type="number"
                        id="jumlah_tiket"
                        name="jumlah_tiket"
                        value="{{ $initialQty }}"
                        min="1"
                        max="50"
                        readonly
                        class="w-12 text-center text-sm font-bold text-slate-900 focus:outline-none"
                    >
                    <button type="button" id="btn-plus" class="w-9 h-9 bg-sky-100 hover:bg-sky-200 text-ocean-700 font-bold text-base transition">+</button>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Tiket Masuk</span>
                <span id="label-harga-satuan" class="text-xs text-slate-500">
                    Rp {{ number_format($initialHargaSatuan, 0, ',', '.') }} / orang ({{ $initialIsWeekend ? 'Weekend' : 'Weekday' }})
                </span>
            </div>
        </div>

        <!-- Metode Pembayaran -->
        @php
            $metodeDipilih = old('metode_pembayaran', 'QRIS');
            $groups = [
                'QRIS' => [
                    ['code' => 'QR', 'name' => 'QRIS', 'desc' => 'Bayar dari semua aplikasi bank dan e-wallet'],
                ],
                'E-WALLET' => [
                    ['code' => 'GP', 'name' => 'GoPay', 'desc' => 'Bayar lewat aplikasi'],
                    ['code' => 'OVO', 'name' => 'OVO', 'desc' => 'Bayar lewat aplikasi'],
                    ['code' => 'DNA', 'name' => 'DANA', 'desc' => 'Bayar lewat aplikasi'],
                ],
                'VIRTUAL ACCOUNT' => [
                    ['code' => 'BCA', 'name' => 'BCA Virtual Account', 'desc' => 'Dicek otomatis'],
                    ['code' => 'BNI', 'name' => 'BNI Virtual Account', 'desc' => 'Dicek otomatis'],
                    ['code' => 'BRI', 'name' => 'BRI Virtual Account', 'desc' => 'Dicek otomatis'],
                ],
            ];
        @endphp

        <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm">
            <h2 class="text-base sm:text-lg font-bold text-slate-900 mb-4">Metode pembayaran</h2>

            <div class="space-y-5">
                @foreach ($groups as $groupTitle => $items)
                    <div>
                        <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase mb-2.5">{{ $groupTitle }}</p>
                        <div class="space-y-2.5">
                            @foreach ($items as $item)
                                @php $checked = ($metodeDipilih === $item['name']); @endphp
                                <label class="payment-option flex items-center justify-between p-3.5 rounded-xl border cursor-pointer transition {{ $checked ? 'border-ocean-500 bg-sky-50/60' : 'border-slate-200 hover:border-slate-300' }}">
                                    <div class="flex items-center gap-3.5">
                                        <span class="w-11 h-9 rounded-lg bg-slate-100 text-slate-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                                            {{ $item['code'] }}
                                        </span>
                                        <div>
                                            <p class="text-sm font-bold text-slate-900">{{ $item['name'] }}</p>
                                            <p class="text-xs text-slate-500">{{ $item['desc'] }}</p>
                                        </div>
                                    </div>
                                    <input
                                        type="radio"
                                        name="metode_pembayaran"
                                        value="{{ $item['name'] }}"
                                        class="payment-radio w-4 h-4 text-ocean-600 focus:ring-ocean-500"
                                        {{ $checked ? 'checked' : '' }}
                                    >
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Ringkasan Pemesanan -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm">
            <h2 class="text-base sm:text-lg font-bold text-slate-900 mb-4">Ringkasan Pemesanan</h2>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-5 flex items-center gap-4">
                    <img src="{{ $pantai['gambar'] }}" alt="{{ $pantai['nama'] }}" class="w-24 h-20 rounded-xl object-cover shrink-0 bg-slate-100">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base">{{ $pantai['nama'] }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $pantai['lokasi'] }}</p>
                        <p id="ringkasan-tanggal" class="text-xs text-slate-400 mt-1">{{ $initialTanggal }}</p>
                    </div>
                </div>

                <div class="md:col-span-7 space-y-2 text-xs sm:text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Harga Tiket</span>
                        <span id="ringkasan-harga" class="font-semibold text-slate-800">
                            Rp {{ number_format($initialHargaSatuan, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Jumlah Tiket</span>
                        <span id="ringkasan-jumlah" class="font-semibold text-slate-800">{{ $initialQty }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Diskon / Promo</span>
                        <span class="font-semibold text-slate-800">Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Metode Pembayaran</span>
                        <span id="ringkasan-metode" class="font-semibold text-slate-800">{{ $metodeDipilih }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-baseline gap-4">
                    <span class="text-base sm:text-lg font-extrabold text-slate-900">Total Bayar :</span>
                    <span id="total-bayar" class="text-lg sm:text-xl font-extrabold text-slate-900">
                        Rp {{ number_format($initialHargaSatuan * $initialQty, 0, ',', '.') }}
                    </span>
                </div>

                <button type="submit" class="bg-ocean-700 hover:bg-ocean-800 text-white font-semibold px-6 py-2.5 rounded-xl text-sm shadow-sm transition">
                    Bayar Sekarang
                </button>
            </div>
        </div>
    </form>
</section>

<script>
    (function () {
        const hargaWeekday = {{ $hargaWeekday }};
        const hargaWeekend = {{ $hargaWeekend }};
        const inputJumlah = document.getElementById('jumlah_tiket');
        const btnMinus = document.getElementById('btn-minus');
        const btnPlus = document.getElementById('btn-plus');
        const inputTanggal = document.getElementById('tanggal_kunjungan');
        const labelHargaSatuan = document.getElementById('label-harga-satuan');
        const ringkasanHarga = document.getElementById('ringkasan-harga');
        const ringkasanJumlah = document.getElementById('ringkasan-jumlah');
        const ringkasanTanggal = document.getElementById('ringkasan-tanggal');
        const ringkasanMetode = document.getElementById('ringkasan-metode');
        const totalBayarEl = document.getElementById('total-bayar');
        const radios = document.querySelectorAll('.payment-radio');
        const formatter = new Intl.NumberFormat('id-ID');

        function formatRupiah(angka) {
            return 'Rp ' + formatter.format(Number(angka) || 0);
        }

        function isWeekendDate(ymd) {
            if (!ymd) return false;
            const parts = ymd.split('-').map(Number);
            if (parts.length !== 3 || parts.some(Number.isNaN)) return false;
            const day = new Date(Date.UTC(parts[0], parts[1] - 1, parts[2])).getUTCDay();
            return day === 0 || day === 6;
        }

        function updateRingkasan() {
            const qty = Math.max(1, Math.min(50, parseInt(inputJumlah.value || '1', 10)));
            const tanggal = inputTanggal && inputTanggal.value ? inputTanggal.value : '';
            const weekend = isWeekendDate(tanggal);
            const hargaSatuan = weekend
                ? (hargaWeekend || hargaWeekday)
                : (hargaWeekday || hargaWeekend);

            inputJumlah.value = qty;
            ringkasanJumlah.textContent = qty;
            if (tanggal) {
                ringkasanTanggal.textContent = tanggal;
            }
            if (labelHargaSatuan) {
                labelHargaSatuan.textContent = `${formatRupiah(hargaSatuan)} / orang (${weekend ? 'Weekend' : 'Weekday'})`;
            }
            if (ringkasanHarga) {
                ringkasanHarga.textContent = formatRupiah(hargaSatuan);
            }
            totalBayarEl.textContent = formatRupiah(qty * hargaSatuan);
        }

        btnMinus.addEventListener('click', function () {
            inputJumlah.value = Math.max(1, parseInt(inputJumlah.value || '1', 10) - 1);
            updateRingkasan();
        });

        btnPlus.addEventListener('click', function () {
            inputJumlah.value = Math.min(50, parseInt(inputJumlah.value || '1', 10) + 1);
            updateRingkasan();
        });

        if (inputTanggal) {
            inputTanggal.addEventListener('change', updateRingkasan);
        }

        radios.forEach(function (radio) {
            radio.addEventListener('change', function () {
                ringkasanMetode.textContent = this.value;
                document.querySelectorAll('.payment-option').forEach(function (label) {
                    label.classList.remove('border-ocean-500', 'bg-sky-50/60');
                    label.classList.add('border-slate-200');
                });
                const parentLabel = this.closest('.payment-option');
                if (parentLabel) {
                    parentLabel.classList.remove('border-slate-200');
                    parentLabel.classList.add('border-ocean-500', 'bg-sky-50/60');
                }
            });
        });

        updateRingkasan();
    })();
</script>
@endsection
