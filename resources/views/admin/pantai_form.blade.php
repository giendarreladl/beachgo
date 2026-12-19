@extends('layouts.app')

@section('title', ($pantai ? 'Edit Pantai' : 'Tambah Pantai') . ' - BeachGo')

@section('content')
<section class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-2xl font-extrabold text-slate-900">{{ $pantai ? 'Edit Pantai' : 'Tambah Pantai' }}</h1>
        <a href="{{ route('admin.pantai.index') }}" class="text-sm font-semibold text-slate-600 hover:text-ocean-700">&larr; Kembali</a>
    </div>

 @if ($errors->any())
    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <p class="font-bold mb-1">Gagal menyimpan:</p>
        <ul class="list-disc pl-5 space-y-0.5">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif



    <form action="{{ $pantai ? route('admin.pantai.update', $pantai->id) : route('admin.pantai.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        @csrf
        @if ($pantai)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pantai</label>
                <input type="text" name="nama" value="{{ old('nama', $pantai->nama ?? '') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Singkat</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $pantai->lokasi ?? '') }}" placeholder="Kebumen, Jawa Tengah" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap</label>
            <input type="text" name="alamat_lengkap" value="{{ old('alamat_lengkap', $pantai->alamat_lengkap ?? '') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>{{ old('deskripsi', $pantai->deskripsi ?? '') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Dasar (angka)</label>
                <input type="number" name="harga_dasar" value="{{ old('harga_dasar', $pantai->harga_dasar ?? 20000) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Weekday</label>
                <input type="text" name="harga_weekday" value="{{ old('harga_weekday', $pantai->harga_weekday ?? 'Rp 20.000,00') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Weekend</label>
                <input type="text" name="harga_weekend" value="{{ old('harga_weekend', $pantai->harga_weekend ?? 'Rp 25.000,00') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Rating (1–5)</label>
                <input type="number" step="0.1" min="1" max="5" name="rating" value="{{ old('rating', $pantai->rating ?? '4.8') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jam Buka</label>
                <input type="text" name="jam_buka" value="{{ old('jam_buka', $pantai->jam_buka ?? '06.00 WIB') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jam Tutup</label>
                <input type="text" name="jam_tutup" value="{{ old('jam_tutup', $pantai->jam_tutup ?? '18.00 WIB') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm" required>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Utama (URL)</label>
                <input type="text" name="gambar_utama"
                       value="{{ old('gambar_utama', (isset($pantai->gambar_utama) && str_starts_with($pantai->gambar_utama, 'http')) ? $pantai->gambar_utama : '') }}"
                       placeholder="https://... (opsional jika upload file)"
                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Atau Upload Gambar Utama (File)</label>
                <input type="file" name="gambar_utama_file" accept="image/*"
                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm bg-white">
                @if (!empty($pantai->gambar_utama))
                    @php
                        $srcUtama = str_starts_with($pantai->gambar_utama, 'http')
                            ? $pantai->gambar_utama
                            : asset('storage/' . $pantai->gambar_utama);
                    @endphp
                    <div class="mt-2 flex items-center gap-2">
                        <img src="{{ $srcUtama }}" alt="Preview" class="w-16 h-11 object-cover rounded-lg border border-slate-200">
                        <span class="text-[11px] text-slate-500 truncate">Aktif: {{ $pantai->gambar_utama }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Upload Foto Galeri (bisa lebih dari 1)</label>
                <input type="file" name="galeri_files[]" multiple accept="image/*" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm bg-white">
                <p class="text-[11px] text-slate-400 mt-1">Maks 2 MB per foto. File akan disimpan ke <code>storage/app/public/galeri</code>.</p>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">URL Foto Galeri Tambahan (1 URL per baris)</label>
                <textarea name="galeri_urls" rows="3" placeholder="https://.../foto2.jpg&#10;https://.../foto3.jpg" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm">{{ old('galeri_urls', '') }}</textarea>
            </div>
        </div>

        @if ($pantai && !empty($galeriRows) && $galeriRows->isNotEmpty())
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-700">Galeri Saat Ini ({{ $galeriRows->count() }} foto)</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($galeriRows as $g)
                        @php
                            $src = str_starts_with($g->url_gambar, 'http') ? $g->url_gambar : asset('storage/' . $g->url_gambar);
                        @endphp
                        <img src="{{ $src }}" alt="Galeri" class="w-20 h-14 object-cover rounded-lg border border-slate-200">
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Link Google Maps (opsional)</label>
                <input type="text" name="link_maps" value="{{ old('link_maps', $pantai->link_maps ?? '') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Embed Maps URL (opsional)</label>
                <input type="text" name="embed_maps" value="{{ old('embed_maps', $pantai->embed_maps ?? '') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Fasilitas (pisahkan dengan koma)</label>
            <input type="text" name="fasilitas" value="{{ old('fasilitas', $fasilitasText ?? '') }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.pantai.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl">Batal</a>
            <button type="submit" class="bg-ocean-700 hover:bg-ocean-800 text-white text-sm font-semibold px-6 py-2.5 rounded-xl">Simpan</button>
        </div>
    </form>
</section>
@endsection
