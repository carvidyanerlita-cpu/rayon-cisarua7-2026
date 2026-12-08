@extends('layouts.app')

@section('title', 'Profil Saya & Ganti Password')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-black rayon-text-main tracking-tight">
                Profil Saya &amp; Keamanan Akun
            </h2>
            <p class="text-xs rayon-text-muted mt-1">
                Informasi data diri anggota Rayon Cisarua 7 dan pengaturan kata sandi akun sekolah.
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="rayon-btn-secondary text-xs self-start sm:self-auto">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    @if($isUsingDefaultPassword)
        <div class="rayon-card-warm p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-0.5">
                <div class="text-xs font-extrabold rayon-text-accent">
                    Pengingat Keamanan: Password Masih Menggunakan NIS Bawaan
                </div>
                <p class="text-xs rayon-text-main">
                    Akun Anda terdeteksi masih memakai password awal (NIS). Demi keamanan akun, segera ubah password melalui formulir di bawah.
                </p>
            </div>
            <span class="rayon-badge rayon-badge-warning shrink-0">Perlu Diganti</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Kolom Kiri: Kartu Profil & Kredensial -->
        <div class="space-y-6">

            <!-- Kartu Profil & Data Diri -->
            <div class="rayon-card space-y-5">
                <div class="flex items-center gap-4 border-b rayon-divider pb-4">
                    <div class="w-16 h-16 rounded-full bg-[#111FA2] text-[#FFDE42] border-2 border-[#5478FF] flex items-center justify-center text-xl font-extrabold shrink-0 select-none">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base font-extrabold rayon-text-main truncate">{{ $user->name }}</h3>
                        <p class="text-xs rayon-text-muted truncate">{{ $user->email }}</p>
                        <div class="mt-1.5">
                            @if($user->isAdmin())
                                <span class="rayon-badge rayon-badge-warning">Admin / Pengurus Rayon</span>
                            @else
                                <span class="rayon-badge rayon-badge-info">Siswa Rayon Cisarua 7</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="space-y-3 text-xs">
                    <h4 class="text-xs font-extrabold rayon-text-accent uppercase tracking-wider">Data Diri Anggota</h4>

                    <div class="rayon-card-inner p-3 space-y-2.5">
                        <div class="flex justify-between gap-2">
                            <span class="rayon-text-muted">Nama Lengkap</span>
                            <span class="font-bold rayon-text-main text-right">{{ $member?->name ?? $user->name }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="rayon-text-muted">NIS</span>
                            <span class="font-mono font-bold rayon-text-main">{{ $member?->nis ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="rayon-text-muted">Email Sekolah</span>
                            <span class="font-semibold rayon-text-accent text-right break-all">{{ $user->email }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="rayon-text-muted">Role Akun</span>
                            <span class="font-bold rayon-text-main uppercase">{{ $user->role }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="rayon-text-muted">Hari Jadwal Piket</span>
                            @if($member)
                                <span class="rayon-badge rayon-badge-neutral">{{ $member->piket_day }}</span>
                            @else
                                <span class="rayon-text-muted">-</span>
                            @endif
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="rayon-text-muted">Status PKL</span>
                            @if($member)
                                @if($member->is_pkl)
                                    <span class="rayon-badge rayon-badge-info">Sedang PKL</span>
                                @else
                                    <span class="rayon-badge rayon-badge-success">Aktif Sekolah</span>
                                @endif
                            @else
                                <span class="rayon-text-muted">-</span>
                            @endif
                        </div>
                        <div class="flex justify-between gap-2 items-center">
                            <span class="rayon-text-muted">Status Sanksi Piket</span>
                            @if($member && $member->sanction_active)
                                <span class="rayon-badge rayon-badge-danger">
                                    Aktif {{ $member->sanction_until ? 's/d ' . \Carbon\Carbon::parse($member->sanction_until)->format('d M Y') : '(7 Hari)' }}
                                </span>
                            @elseif($member)
                                <span class="rayon-badge rayon-badge-success">Tidak Ada Sanksi</span>
                            @else
                                <span class="rayon-text-muted">-</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kotak Informasi Kredensial -->
            <div class="rayon-card space-y-2.5">
                <h4 class="text-sm font-extrabold rayon-text-accent">Informasi Kredensial Akun</h4>
                <div class="rayon-card-inner p-3 text-xs space-y-1.5">
                    <div>
                        <span class="rayon-text-muted block text-[11px]">Email Login Sekolah:</span>
                        <span class="font-mono font-bold rayon-text-main break-all">{{ $user->email }}</span>
                    </div>
                    <div>
                        <span class="rayon-text-muted block text-[11px]">Status Keamanan Password:</span>
                        @if($isUsingDefaultPassword)
                            <span class="font-bold rayon-text-danger">Masih Password Bawaan (NIS) &ndash; Segera Ganti</span>
                        @else
                            <span class="font-bold text-emerald-700">Sudah Diperbarui (Aman)</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Form Ganti Password -->
        <div class="lg:col-span-2 rayon-card space-y-5 h-fit">
            <div class="border-b rayon-divider pb-3">
                <h3 class="text-base font-extrabold rayon-text-accent">Ganti Password Akun</h3>
                <p class="text-xs rayon-text-muted mt-0.5">
                    Gunakan kombinasi huruf dan angka minimal 6 karakter yang mudah Anda ingat namun aman.
                </p>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Password Saat Ini -->
                <div>
                    <label for="current_password" class="rayon-label">Password Saat Ini</label>
                    <div class="relative">
                        <input type="password"
                               id="current_password"
                               name="current_password"
                               required
                               placeholder="Masukkan password saat ini (NIS jika belum diganti)"
                               class="rayon-input pr-10">
                        <button type="button"
                                onclick="togglePasswordVisibility('current_password', this)"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-[#111FA2]">
                            <svg class="w-4 h-4 eye-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg class="w-4 h-4 eye-closed hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="text-[11px] rayon-text-danger mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Baru -->
                <div>
                    <label for="new_password" class="rayon-label">Password Baru (Minimal 6 Karakter)</label>
                    <div class="relative">
                        <input type="password"
                               id="new_password"
                               name="password"
                               required
                               minlength="6"
                               placeholder="Masukkan password baru"
                               class="rayon-input pr-10">
                        <button type="button"
                                onclick="togglePasswordVisibility('new_password', this)"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-[#111FA2]">
                            <svg class="w-4 h-4 eye-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg class="w-4 h-4 eye-closed hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-[11px] rayon-text-danger mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konfirmasi Password Baru -->
                <div>
                    <label for="new_password_confirmation" class="rayon-label">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input type="password"
                               id="new_password_confirmation"
                               name="password_confirmation"
                               required
                               minlength="6"
                               placeholder="Ulangi password baru"
                               class="rayon-input pr-10">
                        <button type="button"
                                onclick="togglePasswordVisibility('new_password_confirmation', this)"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-[#111FA2]">
                            <svg class="w-4 h-4 eye-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg class="w-4 h-4 eye-closed hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="rayon-btn-yellow px-6 py-2.5 text-xs">
                        Simpan Password Baru
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const eyeOpen = btn.querySelector('.eye-open');
        const eyeClosed = btn.querySelector('.eye-closed');

        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            input.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    }
</script>
@endsection
