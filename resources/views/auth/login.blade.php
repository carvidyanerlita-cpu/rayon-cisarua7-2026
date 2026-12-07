@extends('layouts.app')

@section('title', 'Login Portal Akses')

@section('content')
<div class="flex items-center justify-center min-h-[70vh] py-4">
    <div class="w-full max-w-md rayon-card p-6 sm:p-8 space-y-6">

        <!-- Header Logo C7 -->
        <div class="text-center space-y-3">
            <div class="flex justify-center">
                <img src="{{ asset('images/logo-c7.jpeg') }}"
                     alt="Logo Rayon Cisarua 7"
                     class="w-16 h-16 object-cover rounded-xl rayon-logo-frame">
            </div>
            <div>
                <h2 class="text-lg sm:text-xl font-black rayon-text-main tracking-tight">
                    Portal SiCisarua7
                </h2>
                <p class="text-xs rayon-text-muted mt-0.5">
                    SMK Wikrama Bogor &bull; Silakan masuk ke akun Anda
                </p>
            </div>
        </div>

        <!-- Akses Cepat (Akun Uji) -->
        <div class="rayon-card-inner p-3 space-y-2">
            <div class="text-[10px] font-bold rayon-text-accent uppercase tracking-wider text-center">
                Akses Cepat (Akun Uji / Evaluasi)
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button"
                        onclick="fillCredentials('admin@rayon.com', 'password123')"
                        class="rayon-btn-secondary flex-col py-2 px-3 text-center">
                    <span class="text-xs font-bold rayon-text-yellow">Admin</span>
                    <span class="text-[9px] rayon-text-muted font-normal">Pengurus</span>
                </button>
                <button type="button"
                        onclick="fillCredentials('siswa@rayon.com', 'password123')"
                        class="rayon-btn-secondary flex-col py-2 px-3 text-center">
                    <span class="text-xs font-bold rayon-text-accent">Siswa</span>
                    <span class="text-[9px] rayon-text-muted font-normal">Anggota</span>
                </button>
            </div>
        </div>

        <!-- Form Login -->
        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="rayon-label">Alamat Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       placeholder="admin@rayon.com"
                       class="rayon-input py-2.5">
                @error('email')
                    <p class="text-[10px] rayon-text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="rayon-label">Kata Sandi</label>
                <input type="password"
                       id="password"
                       name="password"
                       required
                       placeholder="••••••••"
                       class="rayon-input py-2.5">
                @error('password')
                    <p class="text-[10px] rayon-text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs rayon-text-muted pt-1">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="rayon-checkbox">
                    <span>Ingat sesi saya</span>
                </label>
                <span class="text-[10px]">Default: password123</span>
            </div>

            <div class="pt-2">
                <button type="submit" class="rayon-btn-yellow w-full py-3 text-xs">
                    Masuk ke Dashboard
                </button>
            </div>
        </form>

        <div class="pt-3 text-center text-[10px] rayon-text-muted border-t rayon-divider">
            SiCisarua7 &bull; Wikrama Disiplin, Jujur &amp; Berintegritas
        </div>

    </div>
</div>

<script>
    function fillCredentials(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection
