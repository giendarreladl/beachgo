<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-tiket {{ $tiket->kode_pesanan }} - BeachGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            @page {
                margin: 12mm;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased py-8 px-4">

    <!-- Tombol Aksi (Sembunyi saat dicetak) -->
    <div class="max-w-2xl mx-auto mb-4 flex items-center justify-between gap-3 print:hidden">
        <a
            href="{{ route('history.booking') }}"
            class="text-sm font-semibold text-slate-600 hover:text-sky-700 transition"
        >
            &larr; Kembali ke Riwayat
        </a>
        <button
            type="button"
            onclick="window.print()"
            class="bg-sky-700 hover:bg-sky-800 text-white text-sm font-semibold px-5 py-2.5 rounded-lg shadow-sm transition"
        >
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- Kartu E-tiket -->
    <main class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm print:shadow-none print:border-slate-300">
        <!-- Header Tiket -->
        <div class="bg-sky-700 text-white p-6 flex items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-widest text-sky-100 font-semibold">E-tiket Resmi</p>
                <h1 class="text-2xl font-extrabold mt-1">BeachGo</h1>
                <p class="text-xs text-sky-100 mt-1">Tunjukkan tiket ini di loket masuk pantai.</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-sky-100">Kode Pesanan</p>
                <p class="text-xl font-extrabold tracking-wider">{{ $tiket->kode_pesanan }}</p>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/20">
                    {{ $tiket->status }}
                </span>
            </div>
        </div>

        <!-- Isi Tiket -->
        <div class="p-6 space-y-6">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">{{ $tiket->pantai_nama }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $tiket->alamat_lengkap ?: $tiket->lokasi }}</p>
                <p class="text-xs text-slate-500 mt-0.5">Jam Operasional: {{ $tiket->jam_buka }} – {{ $tiket->jam_tutup }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4 border-y border-dashed border-slate-200 py-5 text-sm">
                <div>
                    <p class="text-xs text-slate-400">Nama Pemesan</p>
                    <p class="font-bold text-slate-800">{{ $tiket->nama_pemesan }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Tanggal Kunjungan</p>
                    <p class="font-bold text-slate-800">{{ $tiket->tanggal_kunjungan }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Jumlah Tiket</p>
                    <p class="font-bold text-slate-800">{{ $tiket->jumlah_tiket }} Orang</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Metode Pembayaran</p>
                    <p class="font-bold text-slate-800">{{ $tiket->metode_pembayaran }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Email</p>
                    <p class="font-semibold text-slate-700 break-all">{{ $tiket->email_pemesan }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">No. WhatsApp</p>
                    <p class="font-semibold text-slate-700">{{ $tiket->no_whatsapp }}</p>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-400">Total Pembayaran</p>
                    <p class="text-xl font-extrabold text-sky-700">
                        Rp {{ number_format((int) $tiket->total_bayar, 0, ',', '.') }}
                    </p>
                </div>
                <div class="text-right text-[11px] text-slate-400">
                    <p>Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB</p>
                    <p>Harap membawa identitas diri yang sesuai.</p>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
