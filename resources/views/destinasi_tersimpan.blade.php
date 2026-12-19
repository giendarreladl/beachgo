@extends('layouts.app')

@section('title', 'Destinasi Tersimpan - BeachGo')

@section('content')
<section class="w-full max-w-none px-3 sm:px-6 py-6 bg-slate-100/70 min-h-screen">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Destinasi Tersimpan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Daftar pantai favorit yang telah Anda simpan.</p>
        </div>
        <a href="{{ route('katalog.pantai') }}" class="bg-ocean-600 hover:bg-ocean-700 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl transition">
            + Jelajahi Katalog Pantai
        </a>
    </div>

    @if (session('saved_success'))
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm" role="alert">
            {{ session('saved_success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse ($savedPantais as $pantai)
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-slate-100 overflow-hidden transition-all duration-300 flex flex-col group">
                <div class="relative h-56 overflow-hidden bg-slate-100">
                    <img src="{{ $pantai['gambar'] }}" alt="{{ $pantai['nama'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold text-slate-800 flex items-center space-x-1 shadow-sm">
                        <span class="text-amber-500">★</span>
                        <span>{{ $pantai['rating'] }}</span>
                    </div>
                </div>

                <div class="p-6 flex flex-col flex-grow">
                    <div class="text-xs font-semibold text-ocean-600 mb-1">
                        {{ $pantai['lokasi'] }}
                    </div>

                    <h2 class="text-xl font-bold text-slate-900 group-hover:text-ocean-600 transition">
                        {{ $pantai['nama'] }}
                    </h2>

                    <p class="text-slate-500 text-sm mt-2 mb-6 line-clamp-2">
                        {{ $pantai['deskripsi'] }}
                    </p>

                    <div class="mt-auto pt-4 border-t border-slate-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs text-slate-400 block">Mulai dari</span>
                                <span class="text-lg font-extrabold text-ocean-700">{{ $pantai['harga'] }}</span>
                            </div>
                            <a href="{{ route('detail.pantai', $pantai['id']) }}" class="bg-ocean-50 hover:bg-ocean-600 hover:text-white text-ocean-600 font-semibold px-3.5 py-2 rounded-xl text-xs sm:text-sm transition">
                                Lihat Detail
                            </a>
                        </div>

                        <form action="{{ route('destinasi.toggle', $pantai['id']) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-semibold py-2 rounded-xl text-xs transition">
                                Hapus dari Tersimpan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-100 p-10 text-center">
                <p class="text-slate-700 font-bold mb-1">Belum ada destinasi yang disimpan.</p>
                <p class="text-xs sm:text-sm text-slate-500 mb-4">Buka detail pantai lalu klik tombol <strong>Save Destination</strong> untuk menyimpannya di sini.</p>
                <a href="{{ route('katalog.pantai') }}" class="inline-block bg-ocean-600 hover:bg-ocean-700 text-white text-xs sm:text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                    Ke Katalog Pantai
                </a>
            </div>
        @endforelse
    </div>
</section>
@endsection
