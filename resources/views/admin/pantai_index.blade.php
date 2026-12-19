@extends('layouts.app')

@section('title', 'Admin Kelola Pantai - BeachGo')

@section('content')
<section class="w-full max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Admin — Pantai</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Tambah, edit, hapus pantai, dan pantau status pemesanan.</p>
        </div>
        <a href="{{ route('admin.pantai.create') }}" class="bg-ocean-700 hover:bg-ocean-800 text-white text-xs sm:text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
            + Tambah Pantai
        </a>
    </div>

    @if (session('admin_success'))
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm">
            {{ session('admin_success') }}
        </div>
    @endif
    @if (session('admin_error'))
        <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm">
            {{ session('admin_error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto mb-8">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="py-3.5 px-4">Pantai</th>
                    <th class="py-3.5 px-4">Lokasi</th>
                    <th class="py-3.5 px-4">Harga Dasar</th>
                    <th class="py-3.5 px-4">Rating</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pantais as $p)
                    <tr>
                        <td class="py-3.5 px-4 font-bold text-slate-900">{{ $p->nama }}</td>
                        <td class="py-3.5 px-4 text-slate-600">{{ $p->lokasi }}</td>
                        <td class="py-3.5 px-4 text-ocean-700 font-semibold">Rp {{ number_format((int) $p->harga_dasar, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-slate-700">{{ number_format((float) $p->rating, 1) }}</td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.pantai.edit', $p->id) }}" class="inline-block bg-sky-100 hover:bg-sky-200 text-ocean-800 text-xs font-semibold px-3 py-1.5 rounded-lg">
                                Edit
                            </a>
                            <form action="{{ route('admin.pantai.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pantai ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold px-3 py-1.5 rounded-lg">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-slate-500">Belum ada data pantai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 class="text-lg font-extrabold text-slate-900 mb-3">Pemesanan Terbaru</h2>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="py-3 px-4">Kode</th>
                    <th class="py-3 px-4">Pemesan</th>
                    <th class="py-3 px-4">Pantai</th>
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pemesanan as $row)
                    <tr>
                        <td class="py-3 px-4 font-semibold">{{ $row->kode_pesanan }}</td>
                        <td class="py-3 px-4">{{ $row->nama_pemesan }}</td>
                        <td class="py-3 px-4">{{ $row->nama_pantai }}</td>
                        <td class="py-3 px-4">{{ $row->tanggal_kunjungan }}</td>
                        <td class="py-3 px-4">
                            <form action="{{ route('admin.pemesanan.status', $row->id) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                <select name="status" class="border border-slate-300 rounded-lg text-xs px-2 py-1">
                                    @foreach (['Akan datang', 'Selesai', 'Dibatalkan'] as $st)
                                        <option value="{{ $st }}" {{ $row->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="bg-ocean-700 text-white text-xs font-semibold px-2.5 py-1 rounded-lg">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-slate-500">Belum ada pemesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
