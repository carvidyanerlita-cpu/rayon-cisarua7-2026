<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SiCisarua7</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/rayon-theme.css') }}">
</head>
<body class="rayon-body">

    <div class="rayon-topbar px-4 py-2 text-xs">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-bold">SiCisarua7 | SMK Wikrama Bogor</span>
                <span class="hidden sm:inline opacity-60">|</span>
                <span class="wib-live-clock font-semibold text-[#FFDE42]">Memuat waktu WIB...</span>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('quick-login', 'admin') }}" class="underline font-semibold">Admin</a>
                <span>|</span>
                <a href="{{ route('quick-login', 'siswa') }}" class="underline font-semibold">Siswa</a>
            </div>
        </div>
    </div>

    <header class="rayon-header">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-c7.jpeg') }}" alt="Logo" class="h-10 w-10 rounded-full object-cover border border-slate-300">
                <div>
                    <h1 class="text-xl font-extrabold">SiCisarua7</h1>
                    <p class="text-xs text-[#FFDE42] font-semibold">Sistem Informasi Rayon Cisarua 7</p>
                </div>
            </a>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('profile.index') }}"
                       class="text-xs font-semibold text-white bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-lg border border-white/25 transition">
                        {{ Auth::user()->name }} &bull; Profil Saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="rayon-btn-primary text-xs">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rayon-btn-primary text-xs">Masuk</a>
                @endauth
            </div>
        </div>

        <nav class="rayon-navbar px-4 py-2">
            <div class="max-w-7xl mx-auto flex gap-2 overflow-x-auto">
                <a href="{{ route('dashboard') }}" class="rayon-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('piket.index') }}" class="rayon-nav-link {{ request()->routeIs('piket.*') ? 'active' : '' }}">Sanksi Piket</a>
                <a href="{{ route('kas.index') }}" class="rayon-nav-link {{ request()->routeIs('kas.*') ? 'active' : '' }}">Kas Rayon</a>
                <a href="{{ route('inventaris.index') }}" class="rayon-nav-link {{ request()->routeIs('inventaris.*') ? 'active' : '' }}">Inventaris</a>
                <a href="{{ route('prestasi.index') }}" class="rayon-nav-link {{ request()->routeIs('prestasi.*') ? 'active' : '' }}">Prestasi</a>
                <a href="{{ route('pulang.index') }}" class="rayon-nav-link {{ request()->routeIs('pulang.*') ? 'active' : '' }}">Pulang &amp; Angkot</a>
                <a href="{{ route('members.index') }}" class="rayon-nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">Anggota</a>
                <a href="{{ route('photocopy.index') }}" class="rayon-nav-link {{ request()->routeIs('photocopy.*') ? 'active' : '' }}">Fotokopi</a>
                <a href="{{ route('bk.index') }}" class="rayon-nav-link {{ request()->routeIs('bk.*') ? 'active' : '' }}">BK / Parenting</a>
            </div>
        </nav>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6">
        @if (session('success'))
            <div class="rayon-alert-success text-sm font-semibold">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="rayon-alert-danger text-sm font-semibold">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="rayon-alert-danger text-xs">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="rayon-footer py-4 text-xs text-center font-medium">
        SiCisarua7 - SMK Wikrama Bogor
    </footer>

    <script>
        (function () {
            const hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            function updateWibClock() {
                const now = new Date();
                const jakarta = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
                const hari = hariList[jakarta.getDay()];
                const dd = String(jakarta.getDate()).padStart(2, '0');
                const bulan = bulanList[jakarta.getMonth()];
                const yyyy = jakarta.getFullYear();
                const hh = String(jakarta.getHours()).padStart(2, '0');
                const mm = String(jakarta.getMinutes()).padStart(2, '0');
                const ss = String(jakarta.getSeconds()).padStart(2, '0');

                const formatted = hari + ', ' + dd + ' ' + bulan + ' ' + yyyy + ' • ' + hh + ':' + mm + ':' + ss + ' WIB';
                document.querySelectorAll('.wib-live-clock').forEach(function (el) {
                    el.textContent = formatted;
                });
            }

            updateWibClock();
            setInterval(updateWibClock, 1000);
        })();
    </script>
</body>
</html>
