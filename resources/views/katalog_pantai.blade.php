@extends('layouts.app')

@section('title', 'Katalog Pantai - BeachGo')

@section('content')
@php
    $statsRatingKatalog = \Illuminate\Support\Facades\DB::table('ulasan_pantai')
        ->selectRaw('pantai_id, COUNT(*) as total, COALESCE(AVG(rating), 0) as rata_rata')
        ->groupBy('pantai_id')
        ->get()
        ->keyBy('pantai_id');
@endphp

<section id="katalog" class="w-full max-w-none px-3 sm:px-6 py-6">

    <!-- Form Search selebar 1 grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        <form action="{{ route('katalog.pantai') }}" method="GET" class="flex gap-2">
            <input
                type="text"
                name="keyword"
                value="{{ $keyword ?? '' }}"
                placeholder="Cari pantai / lokasi..."
                class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ocean-500"
            >
            <button type="submit" class="bg-ocean-600 hover:bg-ocean-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm shrink-0 transition">
                Cari
            </button>
            @if (!empty($keyword))
                <a href="{{ route('katalog.pantai') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-3.5 py-2.5 rounded-xl text-sm shrink-0 flex items-center transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    @if (!empty($keyword))
        <p class="text-sm text-slate-600 mb-4">
            Hasil pencarian untuk <span class="font-bold text-slate-900">"{{ $keyword }}"</span> ({{ $pantais->count() }} pantai ditemukan)
        </p>
    @endif

    <!-- Grid 4 Kolom Card -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse ($pantais as $pantai)
            @php
                $pantaiId = (int) (is_array($pantai) ? ($pantai['id'] ?? 0) : ($pantai->id ?? 0));
                $stat = $statsRatingKatalog->get($pantaiId);
                $jumlahUlasan = (int) ($stat->total ?? 0);
                $ratingTampil = $jumlahUlasan > 0
                    ? number_format((float) $stat->rata_rata, 1, '.', '')
                    : '0.0';
            @endphp

            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-slate-100 overflow-hidden transition-all duration-300 flex flex-col group">
                <div class="relative h-56 overflow-hidden bg-slate-100">
                    <img src="{{ $pantai['gambar'] }}" alt="{{ $pantai['nama'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold text-slate-800 flex items-center space-x-1 shadow-sm">
                        <svg class="w-4 h-4 text-amber-500 fill-amber-500" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.690h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span>{{ $ratingTampil }}</span>
                    </div>
                </div>

                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex items-center text-xs font-semibold text-ocean-600 mb-1">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $pantai['lokasi'] }}
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 group-hover:text-ocean-600 transition">{{ $pantai['nama'] }}</h3>

                    <p class="text-slate-500 text-sm mt-2 mb-6 line-clamp-2">{{ $pantai['deskripsi'] }}</p>

                    <div class="mt-auto flex items-center justify-between pt-4 border-t border-slate-100">
                        <div>
                            <span class="text-xs text-slate-400 block">Mulai dari</span>
                            <span class="text-lg font-extrabold text-ocean-700">{{ $pantai['harga'] }}</span>
                        </div>
                        <a href="{{ route('detail.pantai', $pantai['id']) }}" class="bg-ocean-50 hover:bg-ocean-600 hover:text-white text-ocean-600 font-semibold px-4 py-2.5 rounded-xl text-sm transition">
                            Lihat Detail & Booking
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-100 p-10 text-center">
                <p class="text-slate-600 font-semibold mb-1">Pantai tidak ditemukan.</p>
                <p class="text-xs text-slate-400 mb-4">Coba cari dengan nama pantai atau lokasi lain.</p>
                <a href="{{ route('katalog.pantai') }}" class="inline-block bg-ocean-600 hover:bg-ocean-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                    Tampilkan Semua Pantai
                </a>
            </div>
        @endforelse
    </div>
</section>
@endsection
