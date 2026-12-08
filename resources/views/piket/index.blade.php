@extends('layouts.app')

@section('title', 'Absensi Piket & Sanksi Otomatis')

@section('content')
<div class="space-y-6">

    <!-- Header & Ringkasan Status -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-black rayon-text-main tracking-tight">
                Absensi Piket &amp; Sanksi Otomatis 7 Hari
            </h2>
            <p class="text-xs rayon-text-muted max-w-2xl mt-1 leading-relaxed">
                Pengurus rayon mengelola kehadiran piket harian. Siswa yang berstatus Alpa otomatis dijatuhi Sanksi Piket 7 Hari Berturut-turut, sedangkan anggota PKL dikunci bebas alpa.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="rayon-stat-pill hadir">{{ $hadirCount ?? 0 }} Hadir</span>
            <span class="rayon-stat-pill izin">{{ $izinCount ?? 0 }} Izin</span>
            <span class="rayon-stat-pill sakit">{{ $sakitCount ?? 0 }} Sakit</span>
            <span class="rayon-stat-pill alpa">{{ $alpaCount ?? 0 }} Alpa (Sanksi)</span>
            <span class="rayon-stat-pill pkl">{{ $pklCount ?? 0 }} Sedang PKL</span>
        </div>
    </div>

    <!-- Filter Tanggal & Hari Piket -->
    <div class="rayon-card p-4">
        <form method="GET" action="{{ route('piket.index') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex items-center gap-2">
                    <label for="date" class="text-[11px] font-bold uppercase tracking-wider rayon-text-accent whitespace-nowrap">
                        Pilih Tanggal:
                    </label>
                    <input type="date"
                        id="date"
                        name="date"
                        value="{{ $selectedDate }}"
                        onchange="this.form.submit()"
                        class="rayon-input !w-auto">
                </div>

                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-xs font-bold text-slate-600 mr-1">FILTER HARI:</span>
                    @foreach(['Semua', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $hari)
                    <a href="{{ route('piket.index', ['day' => $hari, 'date' => request('date')]) }}"
                        class="rayon-filter-btn {{ (request('day', 'Semua') === $hari) ? 'active' : '' }}">
                        {{ $hari }}
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-3 self-end md:self-auto">
                <span class="text-xs rayon-text-muted font-medium">Menampilkan {{ $members->count() }} Siswa</span>
                <a href="{{ route('piket.index') }}" class="rayon-btn-secondary px-3 py-1.5 text-xs">
                    Refresh
                </a>
            </div>
        </form>
    </div>

    <!-- Konten Utama: Tabel Piket & WhatsApp Generator -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Tabel Daftar Anggota -->
        <div class="lg:col-span-2 rayon-card p-5 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b rayon-divider pb-3">
                <div>
                    <h3 class="text-base font-bold rayon-text-main">Daftar Anggota Rayon Cisarua 7</h3>
                    <p class="text-xs rayon-text-muted mt-0.5">
                        Jadwal Tanggal: {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}
                    </p>
                </div>
                <span class="rayon-badge rayon-badge-info">
                    Terkunci PKL ({{ $members->where('is_pkl', true)->count() }} Siswa)
                </span>
            </div>

            <div class="rayon-table-wrap max-h-[600px] overflow-y-auto">
                <table class="rayon-table">
                    <thead class="sticky top-0 z-10">
                        <tr>
                            <th>NIS</th>
                            <th>Nama Anggota</th>
                            <th>Hari</th>
                            <th>Status Piket</th>
                            <th>Catatan</th>
                            <th class="text-center">Simpan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($members->count() > 0)
                            @foreach($members as $member)
                            @php
                                $log = $member->piketLogs->first();
                                if ($log) {
                                    $currentStatus = $log->status;
                                    $currentNotes = $log->notes;
                                } else {
                                    $currentStatus = $member->is_pkl ? 'PKL' : 'Hadir';
                                    $currentNotes = '';
                                }
                            @endphp
                            <tr>
                                <td class="font-mono rayon-text-muted">{{ $member->nis }}</td>

                                <td>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-bold rayon-text-main">{{ $member->name }}</span>
                                        @if($member->is_pkl)
                                            <span class="rayon-badge rayon-badge-info text-[9px]">PKL</span>
                                        @endif
                                        @if($member->sanction_active)
                                            <span class="rayon-badge rayon-badge-danger text-[9px]">SANKSI</span>
                                        @endif
                                    </div>
                                    @if($member->sanction_active && $member->sanction_until)
                                        <div class="text-[10px] rayon-text-danger mt-0.5">
                                            Sanksi s/d {{ \Carbon\Carbon::parse($member->sanction_until)->format('d M Y') }} ({{ $member->remainingSanctionDays() }} hari lagi)
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <span class="rayon-badge rayon-badge-neutral">{{ $member->piket_day }}</span>
                                </td>

                                <td>
                                    <form id="form-piket-{{ $member->id }}" action="{{ route('piket.update-status') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="member_id" value="{{ $member->id }}">
                                        <input type="hidden" name="date" value="{{ $selectedDate }}">

                                        @if($member->is_pkl)
                                            <input type="hidden" name="status" value="PKL">
                                            <span class="rayon-badge rayon-badge-info cursor-not-allowed">
                                                Sedang PKL
                                            </span>
                                        @else
                                            <select name="status" class="rayon-select !w-auto !py-1.5 !px-2.5">
                                                <option value="Hadir" {{ $currentStatus === 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                                <option value="Izin" {{ $currentStatus === 'Izin' ? 'selected' : '' }}>Izin</option>
                                                <option value="Sakit" {{ $currentStatus === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                                <option value="Alpa" {{ $currentStatus === 'Alpa' ? 'selected' : '' }}>Alpa (Sanksi 7 Hari)</option>
                                            </select>
                                        @endif
                                    </form>
                                </td>

                                <td>
                                    @if($member->is_pkl)
                                        <span class="text-[11px] rayon-text-muted italic">Praktek Kerja Lapangan</span>
                                    @else
                                        <input type="text"
                                            name="notes"
                                            form="form-piket-{{ $member->id }}"
                                            value="{{ $currentNotes }}"
                                            placeholder="Keterangan dispensasi..."
                                            class="rayon-input !py-1.5 min-w-[140px]">
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($member->is_pkl)
                                        <span class="text-[11px] rayon-text-muted">Terkunci</span>
                                    @else
                                        <button type="submit"
                                            form="form-piket-{{ $member->id }}"
                                            class="rayon-btn-yellow px-3 py-1.5 text-xs">
                                            Simpan
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="py-8 text-center rayon-text-muted">
                                    Tidak ada data anggota ditemukan untuk filter ini.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- WhatsApp Generator -->
        <div class="rayon-card flex flex-col justify-between h-full">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <div>
                        <h3 class="font-extrabold text-base text-[#111FA2]">WhatsApp Generator</h3>
                        <p class="text-xs text-slate-500">Format Laporan Otomatis Rayon</p>
                    </div>
                    <button type="button" onclick="salinLaporanWA()" class="rayon-btn-primary text-xs">
                        Salin Teks
                    </button>
                </div>

                <textarea id="wa-report-text" class="rayon-wa-box" readonly>{{ $waText }}</textarea>
            </div>
        </div>

    </div>

</div>

<script>
function salinLaporanWA() {
    const teks = document.getElementById('wa-report-text');
    teks.select();
    navigator.clipboard.writeText(teks.value);
    alert('Laporan piket berhasil disalin!');
}
</script>
@endsection