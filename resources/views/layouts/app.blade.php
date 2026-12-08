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
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <span class="font-bold">SiCisarua7 | SMK Wikrama Bogor</span>
            <div class="flex gap-2">
                <a href="{{ route('quick-login', 'admin') }}" class="underline font-semibold">Admin</a>
                <span>|</span>
                <a href="{{ route('quick-login', 'siswa') }}" class="underline font-semibold">Siswa</a>
            </div>
        </div>
    </div>

    <header class="rayon-header">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-c7.jpeg') }}" alt="Logo" class="h-10 w-10 rounded-full object-cover border border-slate-300">
                <div>
                    <h1 class="text-xl font-extrabold">SiCisarua7</h1>
                    <p class="text-xs text-[#FFDE42] font-semibold">Portal Rayon Cisarua 7</p>
                </div>
            </a>

            <div>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <span class="text-xs font-semibold text-white mr-2">{{ Auth::user()->name }}</span>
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

</body>
</html>