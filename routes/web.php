<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/// HELPER DATABASE PANTAI
function ambilDaftarPantai(): array
{
    $pantais = DB::table('pantai')->orderBy('id')->get();
    if ($pantais->isEmpty()) {
        return [];
    }

    $ids = $pantais->pluck('id')->all();

    $galeriRows = DB::table('galeri_pantai')
        ->whereIn('pantai_id', $ids)
        ->orderBy('urutan')
        ->get()
        ->groupBy('pantai_id');

    $fasilitasRows = DB::table('fasilitas_pantai')
        ->whereIn('pantai_id', $ids)
        ->get()
        ->groupBy('pantai_id');

    $unggulanRows = DB::table('ulasan_pantai')
        ->whereIn('pantai_id', $ids)
        ->where('unggulan', 1)
        ->orderByDesc('id')
        ->get()
        ->groupBy('pantai_id');

    $hasil = [];
       foreach ($pantais as $row) {
        $galeri = collect($galeriRows->get($row->id, []))
            ->pluck('url_gambar')
            ->values()
            ->all();

        if (empty($galeri)) {
            $galeri = [$row->gambar_utama];
        }

        $fasilitas = collect($fasilitasRows->get($row->id, []))
            ->pluck('nama_fasilitas')
            ->values()
            ->all();

        $unggulan = $unggulanRows->get($row->id)?->first();

        $hasil[(int) $row->id] = [
            'id' => (int) $row->id,
            'nama' => $row->nama,
            'lokasi' => $row->lokasi,
            'alamat_lengkap' => $row->alamat_lengkap,
            'rating' => number_format((float) $row->rating, 1),
            'rating_rata' => number_format((float) $row->rating, 1),
            'jumlah_ulasan' => (int) $row->jumlah_ulasan_awal,
            'harga' => $row->harga_weekday,
            'harga_weekday' => $row->harga_weekday,
            'harga_weekend' => $row->harga_weekend,
            'jam_buka' => $row->jam_buka,
            'jam_tutup' => $row->jam_tutup,
            'gambar' => $row->gambar_utama,
            'galeri' => $galeri,
            'deskripsi' => $row->deskripsi,
            'fasilitas' => $fasilitas,
            'maps_url' => $row->link_maps,
            'maps_embed' => $row->embed_maps,
            'ulasan_unggulan' => $unggulan ? [
                'nama' => $unggulan->nama_pengulas,
                'rating' => (string) $unggulan->rating,
                'komentar' => $unggulan->komentar,
            ] : null,
        ];
    }

    return $hasil;

    $statsUlasan = hitungStatistikUlasanPantai(
    collect($pantais)->pluck('id')->map(fn ($id) => (int) $id)->all()
);

foreach ($pantais as $row) {
    $galeri = collect($galeriRows->get($row->id, []))
        ->pluck('url_gambar')
        ->values()
        ->all();

    if (empty($galeri)) {
        $galeri = [$row->gambar_utama];
    }

    $fasilitas = collect($fasilitasRows->get($row->id, []))
        ->pluck('nama_fasilitas')
        ->values()
        ->all();

    $unggulan = $unggulanRows->get($row->id)?->first();
    $stats = hitungRatingGabungan($row, $statsUlasan[$row->id] ?? null);

    $hasil[(int) $row->id] = [
        'id' => (int) $row->id,
        'nama' => $row->nama,
        'lokasi' => $row->lokasi,
        'alamat_lengkap' => $row->alamat_lengkap,
        'rating' => number_format($stats['rating'], 1),
        'rating_rata' => number_format($stats['rating'], 1),
        'jumlah_ulasan' => $stats['jumlah_ulasan'],
        'harga' => $row->harga_weekday,
        'harga_weekday' => $row->harga_weekday,
        'harga_weekend' => $row->harga_weekend,
        'jam_buka' => $row->jam_buka,
        'jam_tutup' => $row->jam_tutup,
        'gambar' => $row->gambar_utama,
        'galeri' => $galeri,
        'deskripsi' => $row->deskripsi,
        'fasilitas' => $fasilitas,
        'maps_url' => $row->link_maps,
        'maps_embed' => $row->embed_maps,
        'ulasan_unggulan' => $unggulan ? [
            'nama' => $unggulan->nama_pengulas,
            'rating' => (string) $unggulan->rating,
            'komentar' => $unggulan->komentar,
        ] : null,
    ];
}

}

/// HELPER ROLE ADMIN
function adalahAdmin(): bool
{
    return (session('auth_user.role') ?? 'pengunjung') === 'admin';
}

/// GUARD KHUSUS ADMIN
function wajibAdmin(Request $request)
{
    if (!session()->has('auth_user')) {
        session(['url.intended' => $request->fullUrl()]);
        return redirect()->route('login')->with('auth_error', 'Silakan login terlebih dahulu.');
    }

    if (!adalahAdmin()) {
        return redirect()->route('home')->with('auth_error', 'Akses ditolak. Halaman ini khusus Admin.');
    }

    return null;
}

/// HELPER SESSION PENGGUNA
function simpanSessionPengguna(object $user): void
{
    $fotoUrl = null;
    if (!empty($user->foto_profil)) {
        $fotoUrl = str_starts_with($user->foto_profil, 'http')
            ? $user->foto_profil
            : asset('storage/' . $user->foto_profil);
    }

    session([
        'auth_user' => [
            'id' => (int) $user->id,
            'name' => $user->nama,
            'email' => $user->email,
            'role' => $user->role ?? 'pengunjung',
            'phone' => $user->no_telepon,
            'city' => $user->kota_asal ?? '',
            'avatar' => $fotoUrl,
        ],
    ]);
}

/// LOGIN, REGISTER, LOGOUT
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ], [
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'password.required' => 'Kata sandi wajib diisi.',
    ]);

    $email = strtolower(trim($credentials['email']));
    $user = DB::table('pengguna')->where('email', $email)->first();

    if (!$user || !Hash::check($credentials['password'], $user->kata_sandi)) {
        return back()
            ->withInput($request->only('email'))
            ->with('auth_error', 'Email atau kata sandi salah. Silakan periksa kembali.');
    }

    simpanSessionPengguna($user);

    if (($user->role ?? 'pengunjung') === 'admin') {
        return redirect()
            ->intended(route('admin.pantai.index'))
            ->with('auth_success', 'Selamat datang Admin, ' . $user->nama . '!');
    }

    return redirect()
        ->intended(route('katalog.pantai'))
        ->with('auth_success', 'Berhasil masuk sebagai ' . $user->nama . '!');
})->name('login.post');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'phone' => ['required', 'string', 'min:8', 'max:25'],
        'email' => ['required', 'email', 'max:150', 'unique:pengguna,email'],
        'city' => ['nullable', 'string', 'max:100'],
        'password' => ['required', 'min:6'],
    ], [
        'name.required' => 'Nama wajib diisi.',
        'phone.required' => 'Nomor telepon wajib diisi.',
        'phone.min' => 'Nomor telepon minimal 8 digit.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain atau masuk.',
        'password.required' => 'Kata sandi wajib diisi.',
        'password.min' => 'Kata sandi minimal 6 karakter.',
    ]);

    $email = strtolower(trim($validated['email']));

    DB::table('pengguna')->insert([
        'nama' => $validated['name'],
        'email' => $email,
        'role' => 'pengunjung',
        'no_telepon' => $validated['phone'],
        'kota_asal' => $validated['city'] ?? null,
        'foto_profil' => null,
        'kata_sandi' => Hash::make($validated['password']),
        'dibuat_pada' => now(),
        'diubah_pada' => now(),
    ]);

    return redirect()
        ->route('login')
        ->with('auth_success', 'Akun berhasil dibuat! Silakan masuk menggunakan email dan kata sandi Anda.');
})->name('register.post');

Route::post('/logout', function () {
    session()->forget('auth_user');
    return redirect()->route('login')->with('auth_success', 'Anda telah keluar dari akun.');
})->name('logout');

/// PANEL ADMIN PANTAI
Route::get('/admin/pantai', function (Request $request) {
    if ($resp = wajibAdmin($request)) {
        return $resp;
    }

    $pantais = DB::table('pantai')->orderByDesc('id')->get();
    $pemesanan = DB::table('pemesanan as pm')
        ->join('pantai as p', 'p.id', '=', 'pm.pantai_id')
        ->select('pm.*', 'p.nama as nama_pantai')
        ->orderByDesc('pm.id')
        ->limit(15)
        ->get();

    return view('admin.pantai_index', compact('pantais', 'pemesanan'));
})->name('admin.pantai.index');

/// FORM TAMBAH PANTAI ADMIN
Route::get('/admin/pantai/tambah', function (Request $request) {
    if ($resp = wajibAdmin($request)) {
        return $resp;
    }

    return view('admin.pantai_form', [
        'pantai' => null,
        'fasilitasText' => 'Mushola, Toilet, Gazebo, Parking Area, Warung, Spot Foto',
    ]);
})->name('admin.pantai.create');

/// SIMPAN PANTAI BARU ADMIN
Route::post('/admin/pantai', function (Request $request) {
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'lokasi' => 'required|string|max:255',
        'alamat_lengkap' => 'nullable|string',
        'harga_weekday' => 'required|string|max:100',
        'harga_weekend' => 'required|string|max:100',
        'jam_buka' => 'nullable|string|max:50',
        'jam_tutup' => 'nullable|string|max:50',
        'deskripsi' => 'nullable|string',
        'link_maps' => 'nullable|string',
        'embed_maps' => 'nullable|string',
        'gambar_utama' => 'nullable|string',
        'gambar_file' => 'nullable|image|max:4096',
        'galeri_files.*' => 'nullable|image|max:4096',
        'galeri_urls' => 'nullable|string',
        'fasilitas' => 'nullable|string',
    ]);

    $gambarUtama = trim((string) ($validated['gambar_utama'] ?? ''));
    if ($request->hasFile('gambar_file')) {
        $gambarUtama = $request->file('gambar_file')->store('pantai', 'public');
    }

        $id = DB::table('pantai')->insertGetId([
        'nama' => $validated['nama'],
        'lokasi' => $validated['lokasi'],
        'alamat_lengkap' => $validated['alamat_lengkap'] ?? '',
        'harga_weekday' => $validated['harga_weekday'],
        'harga_weekend' => $validated['harga_weekend'],
        'jam_buka' => $validated['jam_buka'] ?? '06:00',
        'jam_tutup' => $validated['jam_tutup'] ?? '18:00',
        'deskripsi' => $validated['deskripsi'] ?? '',
        'link_maps' => $validated['link_maps'] ?? '',
        'embed_maps' => $validated['embed_maps'] ?? '',
        'gambar_utama' => $gambarUtama,
    ]);


    // Simpan galeri (jika ada)
    $urutan = 1;
    if ($request->hasFile('galeri_files')) {
        foreach ($request->file('galeri_files') as $file) {
            if ($file && $file->isValid()) {
                $path = $file->store('pantai/galeri', 'public');
                DB::table('galeri_pantai')->insert([
                    'pantai_id' => $id,
                    'url_gambar' => $path,
                    'urutan' => $urutan++,
                ]);
            }
        }
    }

    if (!empty($validated['galeri_urls'])) {
        $urls = preg_split('/\R+/', trim($validated['galeri_urls'])) ?: [];
        foreach ($urls as $url) {
            $url = trim($url);
            if ($url !== '') {
                DB::table('galeri_pantai')->insert([
                    'pantai_id' => $id,
                    'url_gambar' => $url,
                    'urutan' => $urutan++,
                ]);
            }
        }
    }

    // Simpan fasilitas (pisahkan koma atau baris baru)
    if (!empty($validated['fasilitas'])) {
        $items = preg_split('/[\r\n,]+/', $validated['fasilitas']) ?: [];
        foreach ($items as $namaFasilitas) {
            $namaFasilitas = trim($namaFasilitas);
            if ($namaFasilitas !== '') {
                DB::table('fasilitas_pantai')->insert([
                    'pantai_id' => $id,
                    'nama_fasilitas' => $namaFasilitas,
                ]);
            }
        }
    }

return redirect()->route('admin.pantai.index')->with('admin_success', 'Pantai berhasil ditambahkan.');
})->name('admin.pantai.store');


/// FORM EDIT PANTAI ADMIN
Route::get('/admin/pantai/{id}/edit', function (Request $request, $id) {
    if ($resp = wajibAdmin($request)) {
        return $resp;
    }

    $pantai = DB::table('pantai')->where('id', (int) $id)->first();
    abort_unless($pantai !== null, 404);

    $fasilitasText = DB::table('fasilitas_pantai')
        ->where('pantai_id', $pantai->id)
        ->pluck('nama_fasilitas')
        ->implode(', ');

    $galeriRows = DB::table('galeri_pantai')
        ->where('pantai_id', $pantai->id)
        ->orderBy('urutan')
        ->orderBy('id')
        ->get()
        ->map(function ($g) {
            $g->url_tampil = resolveGambarUrl($g->url_gambar ?? '');
            return $g;
        });

    return view('admin.pantai_form', compact('pantai', 'fasilitasText', 'galeriRows'));
})->name('admin.pantai.edit');

/// UPDATE DATA PANTAI ADMIN
Route::put('/admin/pantai/{id}', function (Request $request, $id) {
    if ($resp = wajibAdmin($request)) {
        return $resp;
    }

    $pantaiId = (int) $id;

    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'lokasi' => 'required|string|max:255',
        'alamat_lengkap' => 'nullable|string',
        'harga_weekday' => 'required|string|max:100',
        'harga_weekend' => 'required|string|max:100',
        'jam_buka' => 'nullable|string|max:50',
        'jam_tutup' => 'nullable|string|max:50',
        'deskripsi' => 'nullable|string',
        'link_maps' => 'nullable|string',
        'embed_maps' => 'nullable|string',
        'gambar_utama' => 'nullable|string',
        'gambar_file' => 'nullable|image|max:4096',
        'galeri_files.*' => 'nullable|image|max:4096',
        'galeri_urls' => 'nullable|string',
        'fasilitas' => 'nullable|string',
        'hapus_galeri' => 'nullable|array',
        'hapus_galeri.*' => 'integer',
    ]);

    $pantaiLama = DB::table('pantai')->where('id', $pantaiId)->first();
    abort_unless($pantaiLama !== null, 404);

    $gambarUtama = trim((string) ($validated['gambar_utama'] ?? ($pantaiLama->gambar_utama ?? '')));

    if ($request->hasFile('gambar_file')) {
        $gambarUtama = $request->file('gambar_file')->store('pantai', 'public');
    }

    DB::table('pantai')->where('id', $pantaiId)->update([
        'nama' => $validated['nama'],
        'lokasi' => $validated['lokasi'],
        'alamat_lengkap' => $validated['alamat_lengkap'] ?? '',
        'harga_weekday' => $validated['harga_weekday'],
        'harga_weekend' => $validated['harga_weekend'],
        'jam_buka' => $validated['jam_buka'] ?? '06:00',
        'jam_tutup' => $validated['jam_tutup'] ?? '18:00',
        'deskripsi' => $validated['deskripsi'] ?? '',
        'link_maps' => $validated['link_maps'] ?? '',
        'embed_maps' => $validated['embed_maps'] ?? '',
        'gambar_utama' => $gambarUtama,
    ]);


    // 1. Hapus foto galeri yang ditandai (×)
    $hapusIds = collect($validated['hapus_galeri'] ?? [])
        ->map(fn ($v) => (int) $v)
        ->filter()
        ->unique()
        ->values();

    if ($hapusIds->isNotEmpty()) {
        $rowsHapus = DB::table('galeri_pantai')
            ->where('pantai_id', $pantaiId)
            ->whereIn('id', $hapusIds)
            ->get();

        foreach ($rowsHapus as $row) {
            $url = trim((string) ($row->url_gambar ?? ''));
            if ($url !== '' && !preg_match('#^https?://#i', $url)) {
                $path = preg_replace('#^(/storage/|storage/|public/)#', '', ltrim($url, '/'));
                \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
            }
        }

        DB::table('galeri_pantai')
            ->where('pantai_id', $pantaiId)
            ->whereIn('id', $hapusIds)
            ->delete();

        $sisa = DB::table('galeri_pantai')
            ->where('pantai_id', $pantaiId)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        foreach ($sisa as $idx => $item) {
            DB::table('galeri_pantai')
                ->where('id', $item->id)
                ->update(['urutan' => $idx + 1]);
        }
    }

    // 2. Tambah galeri baru (lanjutkan urutan terakhir)
    $urutan = ((int) DB::table('galeri_pantai')->where('pantai_id', $pantaiId)->max('urutan')) + 1;

    if ($request->hasFile('galeri_files')) {
        foreach ($request->file('galeri_files') as $file) {
            if ($file && $file->isValid()) {
                $path = $file->store('pantai/galeri', 'public');
                DB::table('galeri_pantai')->insert([
                    'pantai_id' => $pantaiId,
                    'url_gambar' => $path,
                    'urutan' => $urutan++,
                ]);
            }
        }
    }

    if (!empty($validated['galeri_urls'])) {
        $urls = preg_split('/\R+/', trim($validated['galeri_urls'])) ?: [];
        foreach ($urls as $url) {
            $url = trim($url);
            if ($url !== '') {
                DB::table('galeri_pantai')->insert([
                    'pantai_id' => $pantaiId,
                    'url_gambar' => $url,
                    'urutan' => $urutan++,
                ]);
            }
        }
    }

    return redirect()->route('admin.pantai.index')->with('admin_success', 'Data pantai berhasil diperbarui.');
})->name('admin.pantai.update');


//// HELPER UPLOAD GAMBAR UTAMA
if (!function_exists('resolveGambarUtama')) {
    function resolveGambarUtama(\Illuminate\Http\Request $request, ?string $fallback = null): string
    {
        if ($request->hasFile('gambar_utama_file')) {
            $path = $request->file('gambar_utama_file')->store('pantai', 'public');
            return '/storage/' . ltrim($path, '/');
        }

        $inputUrl = trim((string) $request->input('gambar_utama', ''));
        if ($inputUrl !== '') {
            return $inputUrl;
        }

        return (string) ($fallback ?? '');
    }
}


/// HAPUS PANTAI ADMIN
Route::delete('/admin/pantai/{id}', function (Request $request, $id) {
    if ($resp = wajibAdmin($request)) {
        return $resp;
    }

    $pantaiId = (int) $id;
    $adaPesanan = DB::table('pemesanan')->where('pantai_id', $pantaiId)->exists();
    if ($adaPesanan) {
        return back()->with('admin_error', 'Pantai tidak bisa dihapus karena sudah memiliki riwayat pemesanan.');
    }

    DB::table('pantai')->where('id', $pantaiId)->delete();

    return redirect()->route('admin.pantai.index')->with('admin_success', 'Pantai berhasil dihapus.');
})->name('admin.pantai.destroy');

/// UBAH STATUS PEMESANAN ADMIN
Route::post('/admin/pemesanan/{id}/status', function (Request $request, $id) {
    if ($resp = wajibAdmin($request)) {
        return $resp;
    }

    $validated = $request->validate([
        'status' => 'Selesai',
    ]);

    DB::table('pemesanan')->where('id', (int) $id)->update([
        'status' => 'Selesai',
        'diubah_pada' => now(),
    ]);

    return back()->with('admin_success', 'Status pemesanan diperbarui.');
})->name('admin.pemesanan.status');

/// HALAMAN UTAMA & KATALOG
Route::get('/', function () {
    $pantaiList = DB::table('pantai')->get();
    $pantaiIds = $pantaiList->pluck('id')->map(fn ($id) => (int) $id)->all();

    $statsUlasan = empty($pantaiIds)
        ? []
        : DB::table('ulasan_pantai')
            ->selectRaw('pantai_id, COUNT(*) as total_ulasan, COALESCE(SUM(rating), 0) as sum_rating')
            ->whereIn('pantai_id', $pantaiIds)
            ->groupBy('pantai_id')
            ->get()
            ->keyBy('pantai_id')
            ->all();

    $pantaiPopuler = $pantaiList
        ->map(function ($p) use ($statsUlasan) {
            $stat = $statsUlasan[$p->id] ?? null;

            $awalCount = max(0, (int) ($p->jumlah_ulasan_awal ?? 0));
            $awalRating = (float) ($p->rating ?? 0);
            $dbCount = (int) ($stat->total_ulasan ?? 0);
            $dbSum = (float) ($stat->sum_rating ?? 0);

            $totalUlasan = $awalCount + $dbCount;
            $ratingGabungan = $totalUlasan > 0
                ? round((($awalRating * $awalCount) + $dbSum) / $totalUlasan, 1)
                : 0.0;

            $p->rating = $ratingGabungan;
            $p->jumlah_ulasan = $totalUlasan;
            $p->gambar_tampil = function_exists('resolveGambarUrl')
                ? resolveGambarUrl($p->gambar_utama ?? '')
                : ($p->gambar_utama ?? '');

            return $p;
        })
        ->sortByDesc(fn ($p) => [$p->jumlah_ulasan, $p->rating])
        ->take(3)
        ->values();

    return view('landingpage', [
        'pantaiPopuler' => $pantaiPopuler,
    ]);
})->name('home');




/// KATALOG PANTAI
Route::get('/katalog-pantai', function (Request $request) {
    $pantais = collect(ambilDaftarPantai());
    $keyword = trim((string) $request->query('keyword', ''));

    if ($keyword !== '') {
        $search = mb_strtolower($keyword);
        $pantais = $pantais->filter(function ($item) use ($search) {
            return str_contains(mb_strtolower($item['nama']), $search)
                || str_contains(mb_strtolower($item['lokasi']), $search)
                || str_contains(mb_strtolower($item['deskripsi']), $search);
        })->values();
    }

    return view('katalog_pantai', compact('pantais', 'keyword'));
})->name('katalog.pantai');

/// WAJIB LOGIN UNTUK MELIHAT DETAIL
if (!function_exists('hitungHargaTiketPantai')) {
    function hitungHargaTiketPantai(array $pantai, string $tanggalKunjungan): int
    {
        $isWeekend = in_array(\Carbon\Carbon::parse($tanggalKunjungan)->dayOfWeekIso, [6, 7], true);

        $raw = $isWeekend
            ? ($pantai['harga_weekend_raw'] ?? $pantai['harga_weekend'] ?? $pantai['harga_weekday'] ?? 0)
            : ($pantai['harga_weekday_raw'] ?? $pantai['harga_weekday'] ?? $pantai['harga_weekend'] ?? 0);

        if (is_string($raw)) {
            // Buang desimal seperti ",00" sebelum mengambil digit agar 20000.00 tidak jadi 2000000
            $cleaned = preg_replace('/,\d{1,2}$/', '', trim($raw));
            $digits = preg_replace('/\D/', '', (string) $cleaned);
            $val = $digits !== '' ? (int) $digits : 0;
        } else {
            $val = (int) round((float) $raw);
        }

        return max(1000, $val);
    }
}

Route::get('/detail-pantai/{id}', function ($id) {
    if (!session()->has('auth_user')) {
        session(['url.intended' => url()->full()]);
        return redirect()->route('login')->with('auth_error', 'Silakan login terlebih dahulu untuk melihat detail dan memesan tiket pantai.');
    }

    $pantais = ambilDaftarPantai();
    $pantaiId = (int) $id;
    abort_unless(isset($pantais[$pantaiId]), 404);

    $pantai = $pantais[$pantaiId];
    $userId = (int) session('auth_user.id');

    $isSaved = DB::table('destinasi_tersimpan')
        ->where('pengguna_id', $userId)
        ->where('pantai_id', $pantaiId)
        ->exists();

    return view('detail_pantai', compact('id', 'pantai', 'isSaved'));
})->name('detail.pantai');

/// DESTINASI TERSIMPAN
Route::post('/destinasi-tersimpan/{id}', function ($id) {
    if (!session()->has('auth_user')) {
        session(['url.intended' => route('detail.pantai', $id)]);
        return redirect()->route('login')->with('auth_error', 'Silakan login terlebih dahulu untuk menyimpan destinasi pantai.');
    }

    $pantais = ambilDaftarPantai();
    $pantaiId = (int) $id;
    abort_unless(isset($pantais[$pantaiId]), 404);

    $userId = (int) session('auth_user.id');
    $existing = DB::table('destinasi_tersimpan')
        ->where('pengguna_id', $userId)
        ->where('pantai_id', $pantaiId)
        ->first();

    if ($existing) {
        DB::table('destinasi_tersimpan')->where('id', $existing->id)->delete();
        return back()->with('saved_success', $pantais[$pantaiId]['nama'] . ' dihapus dari destinasi tersimpan.');
    }

    DB::table('destinasi_tersimpan')->insert([
        'pengguna_id' => $userId,
        'pantai_id' => $pantaiId,
        'dibuat_pada' => now(),
    ]);

    return back()->with('saved_success', $pantais[$pantaiId]['nama'] . ' berhasil disimpan ke Destinasi Tersimpan!');
})->name('destinasi.toggle');

/// DAFTAR DESTINASI TERSIMPAN
Route::get('/destinasi-tersimpan', function () {
    if (!session()->has('auth_user')) {
        session(['url.intended' => url()->full()]);
        return redirect()->route('login')->with('auth_error', 'Silakan login terlebih dahulu untuk melihat destinasi tersimpan.');
    }

    $userId = (int) session('auth_user.id');
    $pantais = ambilDaftarPantai();

    $savedIds = DB::table('destinasi_tersimpan')
        ->where('pengguna_id', $userId)
        ->orderByDesc('dibuat_pada')
        ->pluck('pantai_id');

    $savedPantais = $savedIds
        ->filter(fn ($id) => isset($pantais[(int) $id]))
        ->map(fn ($id) => $pantais[(int) $id])
        ->values();

    return view('destinasi_tersimpan', compact('savedPantais'));
})->name('destinasi.tersimpan');

/// PEMESANAN TIKET & BAYAR
Route::get('/pemesanan/{id}', function (Request $request, $id) {
    if (!session()->has('auth_user')) {
        session(['url.intended' => url()->full()]);
        return redirect()->route('login')->with('auth_error', 'Silakan login terlebih dahulu untuk memesan tiket pantai.');
    }

    $pantais = ambilDaftarPantai();
    $pantaiId = (int) $id;
    abort_unless(isset($pantais[$pantaiId]), 404);

    $pantai = $pantais[$pantaiId];
    $user = session('auth_user');
    $tanggalDefault = (string) old('tanggal_kunjungan', $request->query('tanggal', now()->toDateString()));
    $hargaSatuan = hitungHargaTiketPantai($pantai, $tanggalDefault);

    return view('pemesanan', compact('pantai', 'user', 'hargaSatuan'));
})->name('pemesanan.create');

/// SIMPAN PEMESANAN TIKET
Route::post('/pemesanan/{id}', function (Request $request, $id) {
    if (!session()->has('auth_user')) {
        session(['url.intended' => route('pemesanan.create', $id)]);
        return redirect()->route('login')->with('auth_error', 'Silakan login terlebih dahulu untuk menyelesaikan pemesanan.');
    }

    $pantais = ambilDaftarPantai();
    $pantaiId = (int) $id;
    abort_unless(isset($pantais[$pantaiId]), 404);

    $pantai = $pantais[$pantaiId];
    $userId = (int) session('auth_user.id');

    $validated = $request->validate([
        'nama_lengkap' => ['required', 'string', 'max:120'],
        'tanggal_kunjungan' => ['required', 'date'],
        'email' => ['required', 'email', 'max:150'],
        'no_whatsapp' => ['required', 'string', 'min:8', 'max:25'],
        'jumlah_tiket' => ['required', 'integer', 'min:1', 'max:50'],
        'metode_pembayaran' => ['required', 'string', 'max:60'],
    ], [
        'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
        'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib dipilih.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
        'jumlah_tiket.min' => 'Minimal 1 tiket.',
        'metode_pembayaran.required' => 'Pilih metode pembayaran terlebih dahulu.',
    ]);

    $hargaSatuan = hitungHargaTiketPantai($pantai, $validated['tanggal_kunjungan']);
    $jumlahTiket = (int) $validated['jumlah_tiket'];
    $totalBayar = $hargaSatuan * $jumlahTiket;
    $kodePesanan = 'BCH-' . strtoupper(substr(uniqid(), -6));

    DB::table('pemesanan')->insert([
        'kode_pesanan' => $kodePesanan,
        'pengguna_id' => $userId,
        'pantai_id' => $pantaiId,
        'nama_pemesan' => $validated['nama_lengkap'],
        'email_pemesan' => $validated['email'],
        'no_whatsapp' => $validated['no_whatsapp'],
        'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
        'jumlah_tiket' => $jumlahTiket,
        'harga_satuan' => $hargaSatuan,
        'total_bayar' => $totalBayar,
        'metode_pembayaran' => $validated['metode_pembayaran'],
        'status' => 'Selesai',
        'dibuat_pada' => now(),
        'diubah_pada' => now(),
    ]);

    return redirect()
        ->route('history.booking')
        ->with('booking_success', 'Pembayaran tiket ' . $pantai['nama'] . ' berhasil diproses! Kode: ' . $kodePesanan);
})->name('pemesanan.store');

/// ULASAN PANTAI
Route::get('/ulasan/{id?}', function ($id = 1) {
    $pantais = ambilDaftarPantai();
    $pantaiId = (int) $id;

    if (!isset($pantais[$pantaiId])) {
        $pantaiId = array_key_first($pantais) ?? 1;
    }

    $pantai = $pantais[$pantaiId] ?? null;
    abort_unless($pantai !== null, 404);

    $user = session('auth_user');

    $rows = DB::table('ulasan_pantai')
        ->where('pantai_id', $pantaiId)
        ->orderByDesc('id')
        ->get();

    $allReviews = $rows->map(function ($rev) {
        $fotoUrl = null;
        if (!empty($rev->foto_ulasan)) {
            $fotoUrl = str_starts_with($rev->foto_ulasan, 'http')
                ? $rev->foto_ulasan
                : asset('storage/' . $rev->foto_ulasan);
        }

        return [
            'nama' => $rev->nama_pengulas,
            'rating' => (int) $rev->rating,
            'komentar' => $rev->komentar,
            'foto' => $fotoUrl,
        ];
    })->values();

    $totalUlasan = $allReviews->count();

    $countsByStar = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
    $totalSkor = 0;

    foreach ($allReviews as $rev) {
        $star = max(1, min(5, (int) $rev['rating']));
        $countsByStar[$star]++;
        $totalSkor += $star;
    }

    $ratingRata = $totalUlasan > 0
        ? number_format($totalSkor / $totalUlasan, 1, ',', '.')
        : '0,0';

    $bars = [];
    foreach ([5, 4, 3, 2, 1] as $star) {
        $count = $countsByStar[$star];
        $bars[$star] = [
            'count' => $count,
            'percent' => $totalUlasan > 0 ? round(($count / $totalUlasan) * 100) : 0,
        ];
    }

    return view('ulasan_pantai', compact(
        'pantais',
        'pantai',
        'pantaiId',
        'user',
        'allReviews',
        'totalUlasan',
        'ratingRata',
        'bars'
    ));
})->name('ulasan.pantai');


/// SIMPAN ULASAN PANTAI
Route::post('/ulasan/{id?}', function (Request $request, $id = 1) {
    if (!session()->has('auth_user')) {
        session(['url.intended' => route('ulasan.pantai', $id)]);
        return redirect()->route('login')->with('auth_error', 'Silakan login terlebih dahulu untuk mengirim ulasan.');
    }

    $pantais = ambilDaftarPantai();
    $pantaiId = (int) $id;
    abort_unless(isset($pantais[$pantaiId]), 404);

    $validated = $request->validate([
        'rating' => ['required', 'integer', 'min:1', 'max:5'],
        'komentar' => ['required', 'string', 'min:5', 'max:1000'],
        'foto' => ['nullable', 'image', 'max:2048'],
    ], [
        'rating.required' => 'Silakan pilih rating bintang 1 sampai 5.',
        'komentar.required' => 'Isi ulasan wajib diisi.',
        'komentar.min' => 'Ulasan minimal 5 karakter.',
        'foto.image' => 'File harus berupa gambar.',
        'foto.max' => 'Ukuran foto maksimal 2 MB.',
    ]);

    $fotoPath = null;
    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('ulasan', 'public');
    }

    $user = session('auth_user');

    DB::table('ulasan_pantai')->insert([
        'pantai_id' => $pantaiId,
        'pengguna_id' => (int) $user['id'],
        'nama_pengulas' => $user['name'] ?? 'Pengguna',
        'rating' => (int) $validated['rating'],
        'komentar' => $validated['komentar'],
        'foto_ulasan' => $fotoPath,
        'unggulan' => 0,
        'dibuat_pada' => now(),
    ]);

    return redirect()
        ->route('ulasan.pantai', $pantaiId)
        ->with('review_success', 'Ulasan Anda berhasil dikirim!');
})->name('ulasan.store');

/// PROFILE PENGGUNA
Route::get('/profile', function () {
    if (!session()->has('auth_user')) {
        session(['url.intended' => url()->full()]);
        return redirect()->route('login')->with('auth_error', 'Silakan login terlebih dahulu untuk membuka halaman profile.');
    }

    $userId = (int) session('auth_user.id');
    $dbUser = DB::table('pengguna')->where('id', $userId)->first();
    abort_unless($dbUser !== null, 404);

    simpanSessionPengguna($dbUser);
    $user = session('auth_user');

    $stats = [
        'bookings' => DB::table('pemesanan')->where('pengguna_id', $userId)->count(),
        'reviews' => DB::table('ulasan_pantai')->where('pengguna_id', $userId)->count(),
        'saved' => DB::table('destinasi_tersimpan')->where('pengguna_id', $userId)->count(),
    ];

    return view('profile', compact('user', 'stats'));
})->name('profile');

/// UPDATE PROFILE PENGGUNA
Route::post('/profile', function (Request $request) {
    if (!session()->has('auth_user')) {
        session(['url.intended' => route('profile')]);
        return redirect()->route('login')->with('auth_error', 'Silakan login terlebih dahulu untuk memperbarui profile.');
    }

    $userId = (int) session('auth_user.id');
    $dbUser = DB::table('pengguna')->where('id', $userId)->first();
    abort_unless($dbUser !== null, 404);

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:150', 'unique:pengguna,email,' . $userId],
        'phone' => ['required', 'string', 'min:8', 'max:25'],
        'password' => ['nullable', 'string', 'min:6', 'max:120'],
        'avatar' => ['nullable', 'image', 'max:2048'],
    ], [
        'name.required' => 'Nama lengkap wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan akun lain.',
        'phone.required' => 'Nomor telepon wajib diisi.',
        'phone.min' => 'Nomor telepon minimal 8 digit.',
        'password.min' => 'Password baru minimal 6 karakter.',
        'avatar.image' => 'File foto profil harus berupa gambar.',
        'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
    ]);

    $fotoPath = $dbUser->foto_profil;
    if ($request->hasFile('avatar')) {
        if (!empty($fotoPath) && !str_starts_with($fotoPath, 'http')) {
            Storage::disk('public')->delete($fotoPath);
        }
        $fotoPath = $request->file('avatar')->store('avatars', 'public');
    }

    $emailBaru = strtolower(trim($validated['email']));

    $updateData = [
        'nama' => $validated['name'],
        'email' => $emailBaru,
        'no_telepon' => $validated['phone'],
        'foto_profil' => $fotoPath,
        'diubah_pada' => now(),
    ];

   if (!empty($validated['password'])) {
    $updateData['kata_sandi'] = Hash::make($validated['password']);
}

    DB::table('pengguna')->where('id', $userId)->update($updateData);

    $updatedUser = DB::table('pengguna')->where('id', $userId)->first();
    simpanSessionPengguna($updatedUser);

    return redirect()
        ->route('profile')
        ->with('profile_success', !empty($validated['password'])
            ? 'Data pribadi dan password berhasil diperbarui.'
            : 'Data pribadi berhasil diperbarui.');
})->name('profile.update');

/// HISTORY BOOKING
Route::get('/history', function (Request $request) {
    if (!session()->has('auth_user')) {
        session(['url.intended' => url()->full()]);
        return redirect()->route('login')->with('auth_error', 'Silakan login terlebih dahulu untuk melihat riwayat pemesanan.');
    }

    $userId = (int) session('auth_user.id');

    $statusFilter = $request->query('status', 'Semua');
    $allowedStatuses = ['Semua', 'Akan datang', 'Selesai', 'Dibatalkan'];
    if (!in_array($statusFilter, $allowedStatuses, true)) {
        $statusFilter = 'Semua';
    }

    $query = DB::table('pemesanan as pm')
        ->join('pantai as p', 'p.id', '=', 'pm.pantai_id')
        ->where('pm.pengguna_id', $userId)
        ->select(
            'pm.*',
            'p.nama as pantai_nama',
            'p.lokasi',
            'p.gambar_utama'
        )
        ->orderByDesc('pm.id');

    if ($statusFilter !== 'Semua') {
        $query->where('pm.status', $statusFilter);
    }

    $perPage = 5;
    $currentPage = max(1, (int) $request->query('page', 1));
    $totalItems = (clone $query)->count();
    $lastPage = max(1, (int) ceil($totalItems / $perPage));
    $currentPage = min($currentPage, $lastPage);

    $rows = $query
        ->forPage($currentPage, $perPage)
        ->get();

    $reviewedBeachIds = DB::table('ulasan_pantai')
        ->where('pengguna_id', $userId)
        ->pluck('pantai_id')
        ->flip();

    $bookings = $rows->map(function ($item) use ($reviewedBeachIds) {
        return [
            'kode' => $item->kode_pesanan,
            'pantai_id' => (int) $item->pantai_id,
            'pantai_nama' => $item->pantai_nama,
            'lokasi' => $item->lokasi,
            'gambar' => $item->gambar_utama,
            'nama_lengkap' => $item->nama_pemesan,
            'tanggal' => $item->tanggal_kunjungan,
            'email' => $item->email_pemesan,
            'no_whatsapp' => $item->no_whatsapp,
            'jumlah' => (int) $item->jumlah_tiket,
            'metode' => $item->metode_pembayaran,
            'total' => 'Rp ' . number_format((int) $item->total_bayar, 0, ',', '.'),
            'status' => $item->status,
            'has_review' => $reviewedBeachIds->has((int) $item->pantai_id),
        ];
    });

    return view('history_booking', [
        'bookings' => $bookings,
        'statusFilter' => $statusFilter,
        'currentPage' => $currentPage,
        'lastPage' => $lastPage,
    ]);
})->name('history.booking');

/// BATALKAN PESANAN
Route::post('/history/{kode}/batal', function ($kode) {
    if (!session()->has('auth_user')) {
        return redirect()->route('login');
    }

    $userId = (int) session('auth_user.id');

    $updated = DB::table('pemesanan')
        ->where('kode_pesanan', $kode)
        ->where('pengguna_id', $userId)
        ->where('status', '!=', 'Selesai')
        ->update([
            'status' => 'Dibatalkan',
            'diubah_pada' => now(),
        ]);

    if ($updated === 0) {
        return back()->with('booking_success', 'Pesanan tidak dapat dibatalkan.');
    }

    return back()->with('booking_success', 'Pesanan ' . $kode . ' berhasil dibatalkan.');
})->name('history.cancel');

/// CETAK E-TIKET (PDF via Print Browser)
Route::get('/history/{kode}/etiket', function ($kode) {
    if (!session()->has('auth_user')) {
        session(['url.intended' => url()->full()]);
        return redirect()
            ->route('login')
            ->with('auth_error', 'Silakan login terlebih dahulu untuk mencetak E-tiket.');
    }

    $userId = (int) session('auth_user.id');

    $tiket = DB::table('pemesanan as pm')
        ->join('pantai as p', 'p.id', '=', 'pm.pantai_id')
        ->where('pm.kode_pesanan', $kode)
        ->where('pm.pengguna_id', $userId)
        ->select(
            'pm.*',
            'p.nama as pantai_nama',
            'p.lokasi',
            'p.alamat_lengkap',
            'p.jam_buka',
            'p.jam_tutup'
        )
        ->first();

    abort_unless($tiket !== null, 404);

    return view('etiket_pdf', compact('tiket'));
})->name('history.etiket');


//SIMPAN GALERI PANTAI
function resolveGambarUrl(?string $path): ?string
{
    if (empty($path)) {
        return null;
    }

    return str_starts_with($path, 'http')
        ? $path
        : asset('storage/' . ltrim($path, '/'));
}

function simpanGaleriPantai(Request $request, int $pantaiId, string $gambarUtama, bool $resetGaleri = false): void
{
    if ($resetGaleri) {
        $lama = DB::table('galeri_pantai')->where('pantai_id', $pantaiId)->pluck('url_gambar');
        foreach ($lama as $path) {
            if (!empty($path) && !str_starts_with($path, 'http')) {
                Storage::disk('public')->delete($path);
            }
        }
        DB::table('galeri_pantai')->where('pantai_id', $pantaiId)->delete();
    }

    $urutanMulai = (int) DB::table('galeri_pantai')
        ->where('pantai_id', $pantaiId)
        ->max('urutan');

    if ($urutanMulai === 0 && !DB::table('galeri_pantai')->where('pantai_id', $pantaiId)->exists()) {
        DB::table('galeri_pantai')->insert([
            'pantai_id' => $pantaiId,
            'url_gambar' => $gambarUtama,
            'urutan' => 1,
        ]);
        $urutanMulai = 1;
    }

    $urls = [];

    if ($request->hasFile('galeri_files')) {
        foreach ($request->file('galeri_files') as $file) {
            if ($file && $file->isValid()) {
                $urls[] = $file->store('galeri', 'public');
            }
        }

            // 1. Upload banyak file (galeri_files[])
    if ($request->hasFile('galeri_files')) {
        foreach ($request->file('galeri_files') as $file) {
            if ($file && $file->isValid()) {
                $path = $file->store('galeri', 'public');
                $urutan++;
                $rowsGaleri[] = [
                    'pantai_id'  => $pantaiId,
                    $kolomGaleri => '/storage/' . ltrim($path, '/'),
                    'urutan'     => $urutan,
                ];
            }
        }
    }

  if (!function_exists('hitungStatistikUlasanPantai')) {
    function hitungStatistikUlasanPantai(array $pantaiIds): array
    {
        if (empty($pantaiIds)) {
            return [];
        }

        return DB::table('ulasan_pantai')
            ->selectRaw('pantai_id, COUNT(*) as total_ulasan, COALESCE(SUM(rating), 0) as sum_rating')
            ->whereIn('pantai_id', $pantaiIds)
            ->groupBy('pantai_id')
            ->get()
            ->keyBy('pantai_id')
            ->all();
    }
}

if (!function_exists('hitungRatingGabungan')) {
    function hitungRatingGabungan($row, ?object $stat): array
    {
        $awalCount = max(0, (int) ($row->jumlah_ulasan_awal ?? 0));
        $awalRating = (float) ($row->rating ?? 0);

        $dbCount = (int) ($stat->total_ulasan ?? 0);
        $dbSum = (float) ($stat->sum_rating ?? 0);

        $totalUlasan = $awalCount + $dbCount;
        if ($totalUlasan <= 0) {
            return ['rating' => 0.0, 'jumlah_ulasan' => 0];
        }

        $totalNilai = ($awalRating * $awalCount) + $dbSum;

        return [
            'rating' => round($totalNilai / $totalUlasan, 1),
            'jumlah_ulasan' => $totalUlasan,
        ];
    }
}


    // 2. GANTI BAGIAN INI (pecah per baris saja, bukan per koma)
    $rawUrls = (string) ($validated['galeri_urls'] ?? '');
    if (trim($rawUrls) !== '') {
        foreach (preg_split('/\R+/', $rawUrls) as $url) {
            $urlBersih = trim($url);
            if ($urlBersih === '') {
                continue;
            }

            $bolehSimpan = str_starts_with($urlBersih, 'http://')
                || str_starts_with($urlBersih, 'https://')
                || str_starts_with($urlBersih, '/storage/')
                || str_starts_with($urlBersih, 'storage/');

            if (!$bolehSimpan) {
                continue;
            }

            $urutan++;
            $rowsGaleri[] = [
                'pantai_id'  => $pantaiId,
                $kolomGaleri => $urlBersih,
                'urutan'     => $urutan,
            ];
        }
    }

    if (!empty($rowsGaleri)) {
        DB::table('galeri_pantai')->insert($rowsGaleri);
    }

    }

    $urlLines = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('galeri_urls', '')))
        ->map(fn ($u) => trim($u))
        ->filter();

    foreach ($urlLines as $u) {
        $urls[] = $u;
    }

    $existingUrls = DB::table('galeri_pantai')
        ->where('pantai_id', $pantaiId)
        ->pluck('url_gambar')
        ->all();

    foreach (array_unique($urls) as $url) {
        if (in_array($url, $existingUrls, true)) {
            continue;
        }
        $urutanMulai++;
        DB::table('galeri_pantai')->insert([
            'pantai_id' => $pantaiId,
            'url_gambar' => $url,
            'urutan' => $urutanMulai,
        ]);
        $existingUrls[] = $url;
    }
}
