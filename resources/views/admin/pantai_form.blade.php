@extends('layouts.app')

@section('title', ($pantai ? 'Edit Pantai' : 'Tambah Pantai') . ' - BeachGo')

@section('content')
<section class="w-full max-w-none px-4 sm:px-6 lg:px-10 py-6">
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

    <form action="{{ $pantai ? route('admin.pantai.update', $pantai->id) : route('admin.pantai.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        @if ($pantai)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pantai</label>
                <input type="text" name="nama" value="{{ old('nama', $pantai->nama ?? '') }}" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Singkat</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $pantai->lokasi ?? '') }}" placeholder="Kebumen, Jawa Tengah" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm" required>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap</label>
            <input type="text" name="alamat_lengkap" value="{{ old('alamat_lengkap', $pantai->alamat_lengkap ?? '') }}" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm" required>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="5" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm leading-relaxed" required>{{ old('deskripsi', $pantai->deskripsi ?? '') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Weekday</label>
                <input type="text" name="harga_weekday" value="{{ old('harga_weekday', $pantai->harga_weekday ?? 'Rp 20.000,00') }}" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Weekend</label>
                <input type="text" name="harga_weekend" value="{{ old('harga_weekend', $pantai->harga_weekend ?? 'Rp 25.000,00') }}" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jam Buka</label>
                <input type="text" name="jam_buka" value="{{ old('jam_buka', $pantai->jam_buka ?? '06.00 WIB') }}" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jam Tutup</label>
                <input type="text" name="jam_tutup" value="{{ old('jam_tutup', $pantai->jam_tutup ?? '18.00 WIB') }}" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm" required>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Utama (URL)</label>
                <input type="text" name="gambar_utama"
                       value="{{ old('gambar_utama', (isset($pantai->gambar_utama) && str_starts_with($pantai->gambar_utama, 'http')) ? $pantai->gambar_utama : '') }}"
                       placeholder="https://... (opsional jika upload file)"
                       class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Atau Upload Gambar Utama (File)</label>
                <input type="file" name="gambar_utama_file" accept="image/*"
                       class="w-full border border-slate-300 rounded-xl px-4 py-2 text-sm bg-white">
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

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Upload Foto Galeri (bisa lebih dari 1)</label>
                <input type="file" name="galeri_files[]" multiple accept="image/*" class="w-full border border-slate-300 rounded-xl px-4 py-2 text-sm bg-white">
                <p class="text-[11px] text-slate-400 mt-1">Maks 2 MB per foto. File akan disimpan ke <code>storage/app/public/galeri</code>.</p>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">URL Foto Galeri Tambahan (1 URL per baris)</label>
                <textarea name="galeri_urls" rows="3" placeholder="https://.../foto2.jpg&#10;https://.../foto3.jpg" class="w-full border border-slate-300 rounded-xl px-4 py-2 text-sm">{{ old('galeri_urls', '') }}</textarea>
            </div>
        </div>

        @if ($pantai && !empty($galeriRows) && $galeriRows->isNotEmpty())
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                <div class="text-sm font-semibold text-slate-800 mb-3">
                    Galeri Saat Ini (<span id="galeri-count">{{ $galeriRows->count() }}</span> foto)
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3.5">
                    @foreach ($galeriRows as $item)
                        @php
                            $gid = is_array($item) ? $item['id'] : $item->id;
                            $rawUrl = is_array($item) ? $item['url_gambar'] : $item->url_gambar;
                            $src = is_array($item)
                                ? ($item['url_tampil'] ?? $rawUrl)
                                : ($item->url_tampil ?? $rawUrl);
                        @endphp

                        <label class="relative group cursor-pointer select-none block">
                            <input
                                type="checkbox"
                                name="hapus_galeri[]"
                                value="{{ $gid }}"
                                class="sr-only peer"
                                onchange="updateGaleriCount()"
                            >

                            <img
                                src="{{ $src }}"
                                alt="Foto galeri"
                                class="h-24 w-full object-cover rounded-lg border border-slate-200 transition peer-checked:opacity-35 peer-checked:grayscale"
                            >

                            <span
                                class="absolute -top-2 -right-2 h-6 w-6 rounded-full bg-red-600 text-white text-xs font-bold flex items-center justify-center shadow peer-checked:bg-slate-800"
                                title="Tandai untuk dihapus"
                            >&times;</span>

                            <span class="hidden peer-checked:flex absolute inset-0 items-center justify-center rounded-lg bg-black/50 text-[11px] font-semibold text-white">
                                Akan dihapus
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <script>
                function updateGaleriCount() {
                    const total = document.querySelectorAll('input[name="hapus_galeri[]"]').length;
                    const checked = document.querySelectorAll('input[name="hapus_galeri[]"]:checked').length;
                    const el = document.getElementById('galeri-count');
                    if (el) el.textContent = Math.max(0, total - checked);
                }
            </script>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Link Google Maps (opsional)</label>
                <input type="text" name="link_maps" value="{{ old('link_maps', $pantai->link_maps ?? '') }}" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Embed Maps URL (opsional)</label>
                <input type="text" name="embed_maps" value="{{ old('embed_maps', $pantai->embed_maps ?? '') }}" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Fasilitas (pisahkan dengan koma)</label>
            <input type="text" name="fasilitas" value="{{ old('fasilitas', $fasilitasText ?? '') }}" class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm">
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.pantai.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl">Batal</a>
            <button type="submit" class="bg-ocean-700 hover:bg-ocean-800 text-white text-sm font-semibold px-6 py-2.5 rounded-xl">Simpan</button>
        </div>
    </form>
</section>
@endsection
