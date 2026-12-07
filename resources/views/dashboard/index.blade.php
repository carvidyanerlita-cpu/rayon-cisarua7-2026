@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Banner Pengumuman -->
    <div class="rayon-card p-6 space-y-2">
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight rayon-text-main">
            Selamat Datang di SiCisarua7 !
        </h2>
        <p class="text-xs sm:text-sm rayon-text-muted max-w-4xl leading-relaxed">
            Piket harian wajib dimulai pukul 16:00 WIB setelah bel pulang berbunyi. Anggota yang alpa tanpa keterangan secara otomatis dikenakan Sanksi Piket 7 Hari Berturut-turut. Selalu pantau polling pulang bareng dan lalu lintas angkot Cisarua.
        </p>
    </div>

    <!-- Statistik Ringkasan -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="rayon-card rayon-card-interactive p-4 space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-wider rayon-text-accent">Total Anggota</span>
            <div class="text-2xl font-black rayon-text-main">{{ $totalMembers }}</div>
            <p class="text-[10px] rayon-text-muted">NIS 12100001 - 12100045</p>
        </div>

        <div class="rayon-card rayon-card-interactive p-4 space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-wider rayon-text-accent">Aktif Sekolah</span>
            <div class="text-2xl font-black rayon-text-main">{{ $activeMembersCount }}</div>
            <p class="text-[10px] rayon-text-muted">Jadwal Piket Reguler</p>
        </div>

        <div class="rayon-card rayon-card-interactive p-4 space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-wider rayon-text-accent">Sedang PKL</span>
            <div class="text-2xl font-black rayon-text-main">{{ $pklMembersCount }}</div>
            <p class="text-[10px] rayon-text-muted">Bebas Alpa Piket</p>
        </div>

        <div class="rayon-card rayon-card-interactive p-4 space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-wider rayon-text-accent">Tingkat Hadir</span>
            <div class="text-2xl font-black rayon-text-main">{{ $attendanceRate }}%</div>
            <p class="text-[10px] rayon-text-muted">Kehadiran Anggota Aktif</p>
        </div>

        <div class="rayon-card rayon-card-interactive p-4 space-y-1 col-span-2 md:col-span-1">
            <span class="text-[10px] font-bold uppercase tracking-wider rayon-text-accent">Kena Sanksi</span>
            <div class="text-2xl font-black {{ $sanctionedCount > 0 ? 'rayon-text-danger' : 'rayon-text-main' }}">
                {{ $sanctionedCount }}
            </div>
            <p class="text-[10px] rayon-text-muted">Sanksi 7 Hari Aktif</p>
        </div>
    </div>

    <!-- Panel Penegakan Sanksi Piket -->
    <div class="rayon-card p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b rayon-divider pb-3">
            <div>
                <h3 class="text-base font-bold rayon-text-main">Panel Peringatan Penegakan Sanksi Piket</h3>
                <p class="text-xs rayon-text-muted mt-0.5">
                    Aturan: Siswa yang alpa otomatis dikenakan sanksi piket 7 hari berturut-turut di minggu berikutnya.
                </p>
            </div>
            <a href="{{ route('piket.index') }}" class="text-xs rayon-link shrink-0">
                Kelola di Absensi &rarr;
            </a>
        </div>

        @if($sanctionedMembers->isNotEmpty())
            <div class="rayon-table-wrap">
                <table class="rayon-table">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama Anggota</th>
                            <th>Jadwal Asli</th>
                            <th>Sanksi Berlaku Hingga</th>
                            <th>Sisa Hukuman</th>
                            <th class="text-right">Aksi / Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sanctionedMembers as $sMember)
                            <tr>
                                <td class="font-mono rayon-text-muted">{{ $sMember->nis }}</td>
                                <td class="font-bold rayon-text-main">{{ $sMember->name }}</td>
                                <td>
                                    <span class="rayon-badge rayon-badge-neutral">{{ $sMember->piket_day }}</span>
                                </td>
                                <td>
                                    {{ $sMember->sanction_until ? \Carbon\Carbon::parse($sMember->sanction_until)->translatedFormat('d F Y') : '7 Hari Aktif' }}
                                </td>
                                <td>
                                    <span class="rayon-badge rayon-badge-danger">
                                        {{ $sMember->remainingSanctionDays() }} Hari Tersisa
                                    </span>
                                </td>
                                <td class="text-right">
                                    @auth
                                        @if(Auth::user()->isAdmin() || Auth::user()->isGuruBk())
                                            <form action="{{ route('piket.resolve-sanction', $sMember->id) }}" method="POST" class="inline" onsubmit="return confirm('Selesaikan sanksi untuk {{ $sMember->name }}?');">
                                                @csrf
                                                <button type="submit" class="rayon-btn-yellow px-3 py-1 text-xs">
                                                    Selesaikan
                                                </button>
                                            </form>
                                        @else
                                            <span class="rayon-text-muted text-[11px]">Wajib Piket Tiap Hari</span>
                                        @endif
                                    @else
                                        <span class="rayon-text-muted text-[11px]">Wajib Piket Tiap Hari</span>
                                    @endauth
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="py-6 text-center text-xs rayon-text-muted">
                Tidak ada siswa yang sedang menjalani sanksi piket saat ini.
            </div>
        @endif
    </div>

    <!-- Petugas Piket & Rombongan Pulang -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Petugas Piket Hari Ini -->
        <div class="lg:col-span-2 rayon-card p-5 space-y-4">
            <div class="flex items-center justify-between gap-2 border-b rayon-divider pb-3">
                <div>
                    <h3 class="text-base font-bold rayon-text-main">Petugas Piket Hari Ini: {{ $todayPiketDay }}</h3>
                    <p class="text-xs rayon-text-muted mt-0.5">Total {{ $todayPiketMembers->count() }} Petugas terjadwal di hari {{ $todayPiketDay }}</p>
                </div>
                <a href="{{ route('piket.index', ['day' => $todayPiketDay]) }}" class="rayon-btn-secondary px-3 py-1.5 text-xs shrink-0">
                    Isi Kehadiran
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach($todayPiketMembers as $pMember)
                    @php
                        $latestStatus = $pMember->latestPiketLog?->status ?? ($pMember->is_pkl ? 'PKL' : null);
                    @endphp
                    <div class="rayon-card-inner p-3 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-[10px] rayon-text-muted font-mono">{{ $pMember->nis }}</div>
                            <div class="text-xs font-bold rayon-text-main truncate">{{ $pMember->name }}</div>
                        </div>

                        @if($latestStatus === 'Hadir')
                            <span class="rayon-badge rayon-badge-success">Hadir</span>
                        @elseif($latestStatus === 'Izin')
                            <span class="rayon-badge rayon-badge-warning">Izin</span>
                        @elseif($latestStatus === 'Sakit')
                            <span class="rayon-badge rayon-badge-primary">Sakit</span>
                        @elseif($latestStatus === 'Alpa')
                            <span class="rayon-badge rayon-badge-danger">Alpa</span>
                        @elseif($latestStatus === 'PKL')
                            <span class="rayon-badge rayon-badge-info">PKL</span>
                        @else
                            <span class="rayon-badge rayon-badge-neutral">Belum</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Rombongan Pulang Bareng & Lalu Lintas Ringkas -->
        <div class="rayon-card p-5 space-y-4 flex flex-col justify-between">
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b rayon-divider pb-3">
                    <h3 class="text-base font-bold rayon-text-main">Rombongan Pulang Bareng</h3>
                    <span class="text-xs rayon-text-muted">Hari ini</span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="rayon-card-inner p-3 text-center">
                        <div class="text-[10px] rayon-text-accent uppercase font-bold">Pulang Cepat</div>
                        <div class="text-xs font-bold rayon-text-main mt-0.5">16:00 WIB</div>
                        <div class="text-sm font-black rayon-text-yellow mt-1">{{ $pulangCepatCount }} Siswa</div>
                    </div>

                    <div class="rayon-card-inner p-3 text-center">
                        <div class="text-[10px] rayon-text-accent uppercase font-bold">Ekstrakurikuler</div>
                        <div class="text-xs font-bold rayon-text-main mt-0.5">17:30 WIB</div>
                        <div class="text-sm font-black rayon-text-yellow mt-1">{{ $pulangRegulerCount }} Siswa</div>
                    </div>
                </div>

                <div class="rayon-card-inner p-3 space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold rayon-text-main">Lalu Lintas Terkini</span>
                        @if($latestComment)
                            <span class="rayon-badge {{ $latestComment->traffic_status === 'Lancar' ? 'rayon-badge-success' : ($latestComment->traffic_status === 'Macet' ? 'rayon-badge-danger' : 'rayon-badge-warning') }}">
                                {{ $latestComment->traffic_status }}
                            </span>
                        @endif
                    </div>
                    @if($latestComment)
                        <p class="text-[11px] rayon-text-muted leading-relaxed">
                            {{ $latestComment->comment }}
                        </p>
                    @else
                        <p class="text-[11px] rayon-text-muted leading-relaxed">
                            Belum ada laporan kondisi jalan Tajur – Ciawi – Cisarua hari ini.
                        </p>
                    @endif
                </div>
            </div>

            <a href="{{ route('pulang.index') }}" class="rayon-btn-yellow w-full py-2.5 text-xs">
                Gabung Rombongan Sekarang
            </a>
        </div>

    </div>

    <!-- Parenting & Fotokopi -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Literasi / Parenting -->
        <div class="lg:col-span-2 rayon-card p-5 space-y-4">
            <div class="flex items-center justify-between gap-2 border-b rayon-divider pb-3">
                <div>
                    <h3 class="text-base font-bold rayon-text-main">Literasi &amp; Infografis Parenting</h3>
                    <p class="text-xs rayon-text-muted mt-0.5">Tips belajar, motivasi, dan pendampingan karakter</p>
                </div>
                <a href="{{ route('bk.index') }}" class="text-xs rayon-link shrink-0">
                    Semua Materi &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @forelse($recentArticles as $article)
                    <div class="rayon-card-inner p-3.5 space-y-2">
                        <span class="rayon-badge rayon-badge-yellow-soft">{{ $article->category }}</span>
                        <h4 class="text-xs font-bold rayon-text-main line-clamp-2">{{ $article->title }}</h4>
                        @if($article->content)
                            <p class="text-[11px] rayon-text-muted line-clamp-2">{{ $article->content }}</p>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full py-6 text-center text-xs rayon-text-muted">
                        Belum ada materi literasi yang dipublikasikan.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Fotokopi Sekitar -->
        <div class="rayon-card p-5 space-y-4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b rayon-divider pb-3">
                    <h3 class="text-base font-bold rayon-text-main">Fotokopi &amp; Cetak Tugas</h3>
                    <span class="text-xs rayon-text-muted">{{ $photocopiesCount }} Lokasi</span>
                </div>

                <div class="space-y-2 mt-3">
                    <div class="rayon-card-inner p-2.5 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-xs font-bold rayon-text-main truncate">Koperasi Mas Den</div>
                            <div class="text-[10px] rayon-text-muted">Area Dalam SMK Wikrama</div>
                        </div>
                        <span class="text-xs font-bold rayon-text-yellow shrink-0">Pelajar</span>
                    </div>

                    <div class="rayon-card-inner p-2.5 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-xs font-bold rayon-text-main truncate">Digital Print Fast Tajur</div>
                            <div class="text-[10px] rayon-text-muted">Jalan Raya Tajur • 07:00 - 22:00</div>
                        </div>
                        <span class="text-xs font-bold rayon-text-yellow shrink-0">Rp300/lbr</span>
                    </div>

                    <div class="rayon-card-inner p-2.5 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-xs font-bold rayon-text-main truncate">PM Fotocopy &amp; Printing</div>
                            <div class="text-[10px] rayon-text-muted">Gadog, Megamendung</div>
                        </div>
                        <span class="text-xs font-bold rayon-text-yellow shrink-0">24 Jam</span>
                    </div>
                </div>
            </div>

            <a href="{{ route('photocopy.index') }}" class="rayon-btn-secondary w-full py-2 text-xs">
                Buka Katalog &amp; Matriks Harga
            </a>
        </div>

    </div>

</div>
@endsection
