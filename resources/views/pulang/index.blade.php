@extends('layouts.app')

@section('title', 'Ruang Pulang Bareng & Transportasi Angkot')

@section('content')
<div class="space-y-6" x-data="{ openJoinModal: false, selectedJam: '16:00' }">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-black rayon-text-main tracking-tight">
                Ruang Pulang Bareng &amp; Transportasi Angkot Rayon Cisarua 7
            </h2>
            <p class="text-xs rayon-text-muted max-w-2xl mt-1 leading-relaxed">
                Koordinasi rombongan pulang bersama sesama anak Cisarua agar lebih aman, hemat ongkos, dan saling menjaga di perjalanan angkot rute Tajur &ndash; Ciawi &ndash; Megamendung &ndash; Cisarua.
            </p>
        </div>

        <button type="button"
                @click="openJoinModal = true"
                class="rayon-btn-yellow px-4 py-2.5 text-xs self-start md:self-auto shrink-0">
            Gabung / Ubah Rombongan
        </button>
    </div>

    <!-- Seksi 1: Panduan Angkot Cisarua -->
    <div class="rayon-card p-6 space-y-4">
        <div>
            <h3 class="text-sm font-bold rayon-text-main">Panduan Angkot Cisarua</h3>
            <p class="text-xs rayon-text-muted mt-0.5">
                Estimasi ongkos resmi dan tips praktis transportasi siswa SMK Wikrama.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Angkot 02 / 21 -->
            <div class="rayon-card-inner p-4 space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <h4 class="text-xs font-bold rayon-text-main">Angkot 02 / 21 (Hijau)</h4>
                    <span class="rayon-badge rayon-badge-yellow-soft">Rp 4.000 (Pelajar)</span>
                </div>
                <p class="text-[11px] rayon-text-main">
                    <strong>Rute:</strong> Tajur (Wikrama) &rightleftharpoons; Ciawi
                </p>
                <p class="text-[10px] rayon-text-muted leading-relaxed">
                    Titik naik di seberang gerbang Wikrama. Estimasi waktu tempuh 5-10 menit tergantung antrean lampu merah Tajur.
                </p>
            </div>

            <!-- Angkot 02A -->
            <div class="rayon-card-inner p-4 space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <h4 class="text-xs font-bold rayon-text-main">Angkot 02A (Biru Cisarua)</h4>
                    <span class="rayon-badge rayon-badge-info">Rp 5.000 &ndash; 10.000</span>
                </div>
                <p class="text-[11px] rayon-text-main">
                    <strong>Rute:</strong> Ciawi &rightleftharpoons; Gadog &rightleftharpoons; Cipayung &rightleftharpoons; Pasar Cisarua &rightleftharpoons; Tugu
                </p>
                <p class="text-[10px] rayon-text-muted leading-relaxed">
                    Tarif pelajar hingga Cipayung/Cisarua Rp5.000&ndash;Rp7.000, hingga Tugu Rp10.000 (dapat disesuaikan).
                </p>
            </div>

            <!-- Info Jadwal One Way -->
            <div class="rayon-card-inner p-4 space-y-2 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="text-xs font-bold rayon-text-main">Info Jadwal One Way Puncak</h4>
                        <span class="rayon-badge rayon-badge-neutral">Buka-Tutup Jalur</span>
                    </div>
                    <p class="text-[10px] rayon-text-muted mt-2 leading-relaxed">
                        Pantauan lalu lintas &amp; jadwal buka-tutup jalur Puncak secara mandiri via Story Instagram resmi.
                    </p>
                </div>

                <a href="https://www.instagram.com/infopuncak.bgr"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="rayon-btn-secondary w-full py-1.5 text-[11px] mt-3">
                    Cek Story IG @infopuncak.bgr
                </a>
            </div>
        </div>
    </div>

    <!-- Seksi 2: Rombongan Pulang -->
    <div id="rombongan" class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Rombongan Pulang Cepat (16:00 WIB) -->
        <div class="rayon-card p-5 space-y-4 flex flex-col justify-between">
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-2 border-b rayon-divider pb-3">
                    <div>
                        <h4 class="text-sm font-bold rayon-text-main">Rombongan Pulang Cepat</h4>
                        <p class="text-[11px] rayon-text-muted mt-0.5">16:00 WIB (Selesai Pembelajaran)</p>
                    </div>
                    <span class="rayon-badge rayon-badge-pill rayon-badge-yellow-soft">
                        {{ $rombongan1600->count() }} Anggota
                    </span>
                </div>

                <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                    @forelse($rombongan1600 as $item)
                        <div class="rayon-card-inner p-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div class="text-xs font-bold rayon-text-main truncate">
                                    {{ $loop->iteration }}. {{ $item->student_name }}
                                </div>
                                <div class="text-[10px] rayon-text-muted mt-0.5">
                                    Kumpul: <strong class="rayon-text-main">{{ $item->titik_kumpul }}</strong>
                                    &bull;
                                    Tujuan: <strong class="rayon-text-main">{{ $item->tujuan }}</strong>
                                </div>
                            </div>

                            @auth
                                @if(Auth::user()->isAdmin() || $item->user_id === Auth::id())
                                    <form action="{{ route('pulang.cancel', $item->id) }}" method="POST" onsubmit="return confirm('Batal ikut rombongan ini?');">
                                        @csrf
                                        <button type="submit" class="rayon-btn-icon rayon-btn-icon-danger text-[10px]" title="Batal Ikut">
                                            Batal
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs rayon-text-muted">
                            Belum ada siswa yang mendaftar di rombongan 16:00 WIB hari ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <button type="button"
                    @click="selectedJam = '16:00'; openJoinModal = true"
                    class="rayon-btn-yellow w-full py-2.5 text-xs">
                Gabung Rombongan 16:00 WIB
            </button>
        </div>

        <!-- Rombongan Ekstrakurikuler / Reguler Sore (17:30 WIB) -->
        <div class="rayon-card p-5 space-y-4 flex flex-col justify-between">
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-2 border-b rayon-divider pb-3">
                    <div>
                        <h4 class="text-sm font-bold rayon-text-main">Rombongan Ekstrakurikuler / Senibudaya</h4>
                        <p class="text-[11px] rayon-text-muted mt-0.5">17:30 WIB (Selesai Ekstrakurikuler / Remidial)</p>
                    </div>
                    <span class="rayon-badge rayon-badge-pill rayon-badge-info">
                        {{ $rombongan1730->count() }} Anggota
                    </span>
                </div>

                <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                    @forelse($rombongan1730 as $item)
                        <div class="rayon-card-inner p-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div class="text-xs font-bold rayon-text-main truncate">
                                    {{ $loop->iteration }}. {{ $item->student_name }}
                                </div>
                                <div class="text-[10px] rayon-text-muted mt-0.5">
                                    Kumpul: <strong class="rayon-text-main">{{ $item->titik_kumpul }}</strong>
                                    &bull;
                                    Tujuan: <strong class="rayon-text-main">{{ $item->tujuan }}</strong>
                                </div>
                            </div>

                            @auth
                                @if(Auth::user()->isAdmin() || $item->user_id === Auth::id())
                                    <form action="{{ route('pulang.cancel', $item->id) }}" method="POST" onsubmit="return confirm('Batal ikut rombongan ini?');">
                                        @csrf
                                        <button type="submit" class="rayon-btn-icon rayon-btn-icon-danger text-[10px]" title="Batal Ikut">
                                            Batal
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs rayon-text-muted">
                            Belum ada siswa yang mendaftar di rombongan 17:30 WIB hari ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <button type="button"
                    @click="selectedJam = '17:30'; openJoinModal = true"
                    class="rayon-btn-primary w-full py-2.5 text-xs">
                Gabung Rombongan 17:30 WIB
            </button>
        </div>

    </div>

    <!-- Seksi 3: Papan Informasi Kemacetan -->
    <div class="rayon-card p-5 space-y-4">
        <div class="flex items-center justify-between border-b rayon-divider pb-3">
            <div>
                <h3 class="text-sm font-bold rayon-text-main">Papan Informasi Kemacetan</h3>
                <p class="text-[11px] rayon-text-muted mt-0.5">
                    Kirim laporan langsung kondisi lalu lintas Jalur Tajur &ndash; Ciawi &ndash; Cisarua untuk membantu teman serayon.
                </p>
            </div>
            <span class="text-[10px] rayon-text-accent font-semibold">Update Realtime Siswa</span>
        </div>

        <form action="{{ route('pulang.comment') }}" method="POST" class="rayon-card-inner p-4 space-y-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="rayon-label">Nama Pengirim</label>
                    <input type="text"
                           name="author_name"
                           value="{{ Auth::check() ? Auth::user()->name : old('author_name', 'Siswa Cisarua 7') }}"
                           required
                           class="rayon-input">
                </div>

                <div>
                    <label class="rayon-label">Status Lalu Lintas</label>
                    <select name="traffic_status" required class="rayon-select">
                        <option value="Lancar">Lancar</option>
                        <option value="Padat" selected>Padat</option>
                        <option value="Macet">Macet</option>
                        <option value="One Way">Sistem One Way</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="rayon-btn-yellow w-full py-2 text-xs">
                        Kirim Laporan
                    </button>
                </div>
            </div>

            <div>
                <label class="rayon-label">Kondisi Jalan / Titik Kemacetan</label>
                <input type="text"
                       name="comment"
                       required
                       placeholder="Tulis info kondisi jalan (misal: Ciawi macet padat arah Puncak)..."
                       class="rayon-input">
            </div>
        </form>

        <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
            @forelse($comments as $comment)
                <div class="rayon-card-inner p-3.5 space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold rayon-text-main">{{ $comment->author_name }}</span>
                        <span class="rayon-badge {{ $comment->traffic_status === 'Lancar' ? 'rayon-badge-success' : ($comment->traffic_status === 'Macet' ? 'rayon-badge-danger' : ($comment->traffic_status === 'One Way' ? 'rayon-badge-info' : 'rayon-badge-warning')) }}">
                            {{ $comment->traffic_status }}
                        </span>
                        <span class="text-[10px] rayon-text-muted">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-xs rayon-text-muted leading-relaxed">{{ $comment->comment }}</p>
                </div>
            @empty
                <div class="py-6 text-center text-xs rayon-text-muted">
                    Belum ada laporan kondisi kemacetan hari ini.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal Gabung Rombongan -->
    <div x-show="openJoinModal" x-cloak class="rayon-modal-backdrop">
        <div @click.away="openJoinModal = false" class="rayon-modal max-w-md space-y-4">
            <div class="flex items-center justify-between border-b rayon-divider pb-3">
                <h3 class="text-base font-bold rayon-text-main">Formulir Rombongan Pulang</h3>
                <button type="button" @click="openJoinModal = false" class="rayon-text-muted hover:text-white text-xs font-bold">
                    Tutup
                </button>
            </div>

            <form action="{{ route('pulang.join') }}" method="POST" class="space-y-3.5">
                @csrf

                <div>
                    <label class="rayon-label">Nama Siswa / Panggilan</label>
                    <input type="text"
                           name="student_name"
                           value="{{ Auth::check() ? Auth::user()->name : old('student_name') }}"
                           required
                           placeholder="Misal: Siswa Cisarua 7 #12"
                           class="rayon-input">
                </div>

                <div>
                    <label class="rayon-label">Pilihan Jam Pulang</label>
                    <select name="jam_pulang" x-model="selectedJam" required class="rayon-select">
                        <option value="16:00">16:00 WIB (Pulang Cepat / Reguler)</option>
                        <option value="17:30">17:30 WIB (Pulang Sore / Ekstrakurikuler)</option>
                    </select>
                </div>

                <div>
                    <label class="rayon-label">Titik Kumpul / Tunggu</label>
                    <input type="text"
                           name="titik_kumpul"
                           value="Gerbang Utama Wikrama"
                           required
                           placeholder="Misal: Gerbang Wikrama, Simpang Tajur"
                           class="rayon-input">
                </div>

                <div>
                    <label class="rayon-label">Tujuan Akhir</label>
                    <input type="text"
                           name="tujuan"
                           value="Pasar Cisarua"
                           required
                           placeholder="Misal: Megamendung, Pasar Cisarua, Tugu"
                           class="rayon-input">
                </div>

                <div class="pt-2">
                    <button type="submit" class="rayon-btn-yellow w-full py-2.5 text-xs">
                        Konfirmasi Keikutsertaan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
