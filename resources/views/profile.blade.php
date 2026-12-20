@extends('layouts.app')

@section('title', 'Profile - BeachGo')

@section('content')
<section class="w-full max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Bar Atas Kembali -->
    <div class="flex items-center justify-between mb-4">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-ocean-600 transition">
            <span aria-hidden="true">‹</span>
            <span>Kembali</span>
        </a>
    </div>

    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-6">Profile</h1>

    @if (session('profile_success'))
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm" role="alert">
            {{ session('profile_success') }}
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

    <form id="profile-form" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Kartu Ringkasan Pengguna & Ubah Foto -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm mb-5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4 sm:gap-5">
                <div class="w-20 h-20 rounded-full bg-sky-200/80 text-ocean-700 flex items-center justify-center overflow-hidden shrink-0 border border-sky-200">
                    @if (!empty($user['avatar']))
                        <img id="avatar-preview" src="{{ $user['avatar'] }}" alt="Foto {{ $user['name'] }}" class="w-full h-full object-cover">
                    @else
                        <img id="avatar-preview" src="" alt="Foto {{ $user['name'] }}" class="hidden w-full h-full object-cover">
                        <svg id="avatar-placeholder" class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.5-1.632z"/>
                        </svg>
                    @endif
                </div>

                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">
                        {{ $user['name'] ?? 'Pengguna BeachGo' }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500">
                        {{ $user['email'] ?? 'email@contoh.com' }}
                    </p>
                </div>
            </div>

            <label class="cursor-pointer inline-flex items-center justify-center bg-sky-200/80 hover:bg-sky-300/80 text-ocean-800 font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-lg transition">
                <span>Ubah Foto</span>
                <input type="file" name="avatar" id="avatar-input" accept="image/*" class="hidden">
            </label>
        </div>

        <!-- 3 Kartu Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <a href="{{ route('history.booking') }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-ocean-300 transition">
                <p class="text-xs font-bold text-slate-800 mb-3">Riwayat Pemesanan</p>
                <p class="text-lg font-extrabold text-slate-900 text-center">{{ $stats['bookings'] }}</p>
            </a>

            <a href="" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-ocean-300 transition">
                <p class="text-xs font-bold text-slate-800 mb-3">Ulasan ditulis</p>
                <p class="text-lg font-extrabold text-slate-900 text-center">{{ $stats['reviews'] }}</p>
            </a>

            <a href="{{ route('destinasi.tersimpan') }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-ocean-300 transition">
                <p class="text-xs font-bold text-slate-800 mb-3">Destinasi Tersimpan</p>
                <p class="text-lg font-extrabold text-slate-900 text-center">{{ $stats['saved'] }}</p>
            </a>
        </div>

        <!-- Form Data Pribadi -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm mb-5">
            <h2 class="text-sm font-extrabold text-slate-900 mb-5">Data Pribadi</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-800 mb-2">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user['name'] ?? '') }}"
                        placeholder="Sesuai KTP"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ocean-500"
                    >
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-800 mb-2">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user['email'] ?? '') }}"
                        placeholder="nama@email.com"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ocean-500"
                    >
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-slate-800 mb-2">Nomor Telepon</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $user['phone'] ?? '') }}"
                        placeholder="08xx xxxx xxxx"
                        class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ocean-500"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-800 mb-2">Ubah Password</label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Kosongkan jika tidak ingin mengubah"
                            autocomplete="new-password"
                            class="w-full pl-3.5 pr-10 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ocean-500"
                        >
                        <button
                            type="button"
                            onclick="toggleProfilePassword('password', 'eye-profile-password')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600"
                            aria-label="Tampilkan atau sembunyikan password"
                        >
                            <svg id="eye-profile-password" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 mt-6">
                <button
                    type="button"
                    id="reset-profile-btn"
                    class="bg-sky-200/80 hover:bg-sky-300/80 text-ocean-800 font-semibold text-xs sm:text-sm px-6 py-2.5 rounded-lg transition"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="bg-ocean-700 hover:bg-ocean-800 text-white font-semibold text-xs sm:text-sm px-6 py-2.5 rounded-lg shadow-sm transition"
                >
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

    <!-- Tombol Keluar Akun -->
    <div class="flex justify-end">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                class="bg-white hover:bg-red-50 text-slate-900 hover:text-red-600 font-semibold text-xs sm:text-sm px-8 py-3 rounded-xl border border-slate-200 shadow-sm transition"
            >
                Keluar Akun
            </button>
        </form>
    </div>
</section>

<script>
    const EYE_SLASH_PATH = `
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
    `;
    const EYE_OPEN_PATH = `
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
    `;

    function toggleProfilePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input || !icon) return;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.innerHTML = isHidden ? EYE_OPEN_PATH : EYE_SLASH_PATH;
    }

    (function () {
        const avatarInput = document.getElementById('avatar-input');
        const avatarPreview = document.getElementById('avatar-preview');
        const avatarPlaceholder = document.getElementById('avatar-placeholder');
        const resetBtn = document.getElementById('reset-profile-btn');
        const form = document.getElementById('profile-form');

        if (avatarInput) {
            avatarInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    avatarPreview.src = e.target.result;
                    avatarPreview.classList.remove('hidden');
                    if (avatarPlaceholder) {
                        avatarPlaceholder.classList.add('hidden');
                    }
                };
                reader.readAsDataURL(file);
            });
        }

        if (resetBtn && form) {
            resetBtn.addEventListener('click', function () {
                form.reset();
                const icon = document.getElementById('eye-profile-password');
                if (icon) {
                    icon.innerHTML = EYE_SLASH_PATH;
                }
                if (!avatarPreview.getAttribute('src')) {
                    avatarPreview.classList.add('hidden');
                    if (avatarPlaceholder) {
                        avatarPlaceholder.classList.remove('hidden');
                    }
                }
            });
        }
    })();
</script>
@endsection