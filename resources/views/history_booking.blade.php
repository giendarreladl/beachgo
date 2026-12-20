@extends('layouts.app')

@section('title', 'History Pemesanan - BeachGo')

@section('content')
<section class="w-full max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Riwayat Pemesanan</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Pantai yang pernah kamu pesan tiketnya.</p>
    </div>

    @if (session('booking_success'))
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm" role="alert">
            {{ session('booking_success') }}
        </div>
    @endif

    <!-- Daftar Kartu Pesanan -->
    @if ($bookings->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center shadow-sm">
            <p class="text-sm font-semibold text-slate-700 mb-2">Belum ada riwayat pemesanan.</p>
            <a href="{{ route('katalog.pantai') }}" class="inline-flex items-center justify-center bg-ocean-700 hover:bg-ocean-800 text-white text-xs sm:text-sm font-semibold px-5 py-2.5 rounded-lg transition">
                Jelajahi Katalog Pantai
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($bookings as $item)
                @php
                    $status = $item['status'];
                    $badgeClass = match ($status) {
                        'Akan datang' => 'bg-sky-100 text-ocean-700',
                        'Selesai' => 'bg-emerald-100 text-emerald-700',
                        'Dibatalkan' => 'bg-slate-200 text-slate-600',
                        default => 'bg-sky-100 text-ocean-700',
                    };
                    $thumbBg = match ($status) {
                        'Akan datang' => 'bg-ocean-700',
                        'Selesai' => 'bg-sky-400',
                        'Dibatalkan' => 'bg-sky-300',
                        default => 'bg-ocean-700',
                    };
                @endphp

                <article class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start sm:items-center gap-4 min-w-0">
                        <!-- Thumbnail Pantai -->
                        <div class="w-28 h-20 sm:w-32 sm:h-24 rounded-xl {{ $thumbBg }} overflow-hidden shrink-0">
                            @if (!empty($item['gambar']))
                                <img src="{{ $item['gambar'] }}" alt="{{ $item['pantai_nama'] }}" class="w-full h-full object-cover">
                            @endif
                        </div>

                        <!-- Info Pesanan -->
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">
                                    {{ $item['pantai_nama'] }}
                                </h2>
                                <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold {{ $badgeClass }}">
                                    {{ $status }}
                                </span>
                            </div>

                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $item['lokasi'] }}
                            </p>

                            <p class="text-xs text-slate-500 mt-1">
                                Kunjungan: {{ $item['tanggal'] }} · {{ $item['jumlah'] }} tiket · Kode: {{ $item['kode'] }}
                            </p>

                            <p class="text-sm font-extrabold text-ocean-700 mt-2">
                                {{ $item['total'] }}
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Aksi di Kanan -->
                    <div class="flex flex-row md:flex-col items-stretch md:items-end justify-end gap-2 shrink-0">
                        @if ($status === 'Akan datang')
                            <a
                                href="{{ route('history.etiket', $item['kode']) }}"
                                class="bg-ocean-700 hover:bg-ocean-800 text-white text-xs font-semibold px-4 py-2 rounded-lg transition text-center"
                            >
                                Lihat E-tiket
                            </a>
                            <button
                                type="button"
                                onclick="openDetailModal('{{ $item['kode'] }}', '{{ e($item['pantai_nama']) }}', '{{ e($item['lokasi']) }}', '{{ $item['tanggal'] }}', '{{ $item['jumlah'] }}', '{{ e($item['metode']) }}', '{{ $item['total'] }}', '{{ $status }}')"
                                class="bg-sky-200/80 hover:bg-sky-300/80 text-ocean-800 text-xs font-semibold px-4 py-2 rounded-lg transition text-center"
                            >
                                Detail Pesanan
                            </button>
                        @elseif ($status === 'Selesai')
                            <a
                                href="{{ route('history.etiket', $item['kode']) }}"
                                class="bg-ocean-700 hover:bg-ocean-800 text-white text-xs font-semibold px-4 py-2 rounded-lg transition text-center"
                            >
                                Lihat E-tiket
                            </a>
                            <a
                                href="{{ route('pemesanan.create', $item['pantai_id']) }}"
                                class="bg-sky-200/80 hover:bg-sky-300/80 text-ocean-800 text-xs font-semibold px-4 py-2 rounded-lg transition text-center"
                            >
                                Pesan Lagi
                            </a>
                        @else
                            <a
                                href="{{ route('pemesanan.create', $item['pantai_id']) }}"
                                class="bg-sky-200/80 hover:bg-sky-300/80 text-ocean-800 text-xs font-semibold px-4 py-2 rounded-lg transition text-center"
                            >
                                Pesan Lagi
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <!-- Pagination -->
    <div class="flex items-center justify-center gap-2 mt-8">
        @php
            $prevPage = max(1, $currentPage - 1);
            $nextPage = min($lastPage, $currentPage + 1);
        @endphp

        <a
            href="{{ route('history.booking', ['page' => $prevPage]) }}"
            class="w-9 h-9 rounded-lg bg-sky-200/80 hover:bg-sky-300/80 text-ocean-800 flex items-center justify-center text-sm font-bold transition {{ $currentPage <= 1 ? 'pointer-events-none opacity-50' : '' }}"
            aria-label="Halaman sebelumnya"
        >
            ‹
        </a>

        @for ($p = 1; $p <= $lastPage; $p++)
            <a
                href="{{ route('history.booking', ['page' => $p]) }}"
                class="w-9 h-9 rounded-lg flex items-center justify-center text-xs font-bold transition {{ $p === $currentPage ? 'bg-ocean-700 text-white' : 'bg-sky-200/80 hover:bg-sky-300/80 text-ocean-800' }}"
            >
                {{ $p }}
            </a>
        @endfor

        <a
            href="{{ route('history.booking', ['page' => $nextPage]) }}"
            class="w-9 h-9 rounded-lg bg-sky-200/80 hover:bg-sky-300/80 text-ocean-800 flex items-center justify-center text-sm font-bold transition {{ $currentPage >= $lastPage ? 'pointer-events-none opacity-50' : '' }}"
            aria-label="Halaman berikutnya"
        >
            ›
        </a>
    </div>
</section>

<!-- Modal E-tiket & Detail Pesanan -->
<div id="booking-modal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-100">
        <div class="flex items-center justify-between mb-4">
            <h3 id="modal-title" class="text-lg font-extrabold text-slate-900">E-tiket</h3>
            <button type="button" onclick="closeBookingModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none">&times;</button>
        </div>
        <div id="modal-body" class="space-y-2 text-sm text-slate-600"></div>
        <div class="mt-5 flex items-center justify-end gap-2">
            <a id="modal-print-btn" href="#" class="hidden bg-ocean-700 hover:bg-ocean-800 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                Buka E-tiket
            </a>
            <button type="button" onclick="closeBookingModal()" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-4 py-2 rounded-lg transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function openEtiketModal(kode, pantai, tanggal, jumlah, nama) {
        document.getElementById('modal-title').textContent = 'E-tiket ' + pantai;
        document.getElementById('modal-body').innerHTML = `
            <p><strong class="text-slate-800">Kode Tiket:</strong> ${kode}</p>
            <p><strong class="text-slate-800">Nama Pemesan:</strong> ${nama}</p>
            <p><strong class="text-slate-800">Tanggal Kunjungan:</strong> ${tanggal}</p>
            <p><strong class="text-slate-800">Jumlah Tiket:</strong> ${jumlah} orang</p>
            <p class="text-xs text-slate-400 pt-2">Tunjukkan kode tiket ini di loket masuk pantai.</p>
        `;
        const printBtn = document.getElementById('modal-print-btn');
        printBtn.href = `/history/${encodeURIComponent(kode)}/etiket`;
        printBtn.classList.remove('hidden');

        const modal = document.getElementById('booking-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openDetailModal(kode, pantai, lokasi, tanggal, jumlah, metode, total, status) {
        document.getElementById('modal-title').textContent = 'Detail Pesanan';
        document.getElementById('modal-body').innerHTML = `
            <p><strong class="text-slate-800">Pantai:</strong> ${pantai} (${lokasi})</p>
            <p><strong class="text-slate-800">Kode:</strong> ${kode}</p>
            <p><strong class="text-slate-800">Status:</strong> ${status}</p>
            <p><strong class="text-slate-800">Tanggal:</strong> ${tanggal}</p>
            <p><strong class="text-slate-800">Jumlah Tiket:</strong> ${jumlah}</p>
            <p><strong class="text-slate-800">Metode Bayar:</strong> ${metode}</p>
            <p><strong class="text-slate-800">Total:</strong> ${total}</p>
        `;
        document.getElementById('modal-print-btn').classList.add('hidden');

        const modal = document.getElementById('booking-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeBookingModal() {
        const modal = document.getElementById('booking-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
