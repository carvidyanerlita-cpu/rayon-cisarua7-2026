<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Piket &amp; Sanksi - Rayon Cisarua 7</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 20px; }
        .kop { border-bottom: 3px solid #111FA2; padding-bottom: 10px; margin-bottom: 16px; text-align: center; }
        .kop h1 { margin: 0; font-size: 16px; color: #111FA2; text-transform: uppercase; letter-spacing: 0.5px; }
        .kop p { margin: 3px 0 0; font-size: 10px; color: #475569; }
        .meta { margin-bottom: 14px; font-size: 10px; }
        .meta table { width: 100%; border-collapse: collapse; }
        .meta td { padding: 2px 0; }
        .summary-box { background: #f4f7ff; border: 1px solid #cbd5e1; padding: 8px 12px; margin-bottom: 14px; font-size: 10px; }
        h2 { font-size: 12px; color: #111FA2; margin: 14px 0 6px; border-left: 3px solid #FFDE42; padding-left: 6px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.data th { background: #111FA2; color: #ffffff; text-align: left; padding: 6px 8px; font-size: 10px; border: 1px solid #111FA2; }
        table.data td { padding: 5px 8px; border: 1px solid #cbd5e1; font-size: 10px; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        .badge-danger { color: #b91c1c; font-weight: bold; }
        .ttd { margin-top: 28px; width: 100%; border-collapse: collapse; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; font-size: 10px; }
        .ttd-space { height: 55px; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Rayon Cisarua 7 &ndash; SMK Wikrama Bogor</h1>
        <p>Jl. Raya Wangun, Kelurahan Sindangsari, Bogor Timur 16146</p>
        <p><strong>LAPORAN REKAP ABSENSI PIKET HARIAN &amp; DAFTAR SANKSI AKTIF</strong></p>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td><strong>Tanggal Piket:</strong> {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}</td>
                <td style="text-align: right;"><strong>Filter Hari:</strong> {{ $selectedDay }}</td>
            </tr>
            <tr>
                <td><strong>Tingkat Kehadiran Aktif:</strong> {{ $attendanceRate }}%</td>
                <td style="text-align: right;"><strong>Dicetak:</strong> {{ $printedAt }}</td>
            </tr>
        </table>
    </div>

    <div class="summary-box">
        <strong>Ringkasan Kehadiran:</strong>
        Hadir: {{ $hadirCount }} |
        Izin: {{ $izinCount }} |
        Sakit: {{ $sakitCount }} |
        Alpa: {{ $alpaCount }} |
        Sedang PKL: {{ $pklCount }}
    </div>

    <h2>1. Rekapitulasi Kehadiran Piket Anggota</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 75px;">NIS</th>
                <th>Nama Anggota</th>
                <th style="width: 65px;">Hari Piket</th>
                <th style="width: 85px;">Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $index => $member)
                @php
                    $log = $member->piketLogs->first();
                    $status = $log ? $log->status : ($member->is_pkl ? 'PKL' : 'Belum Diabsen');
                    $notes = $log?->notes ?? ($member->is_pkl ? 'Praktek Kerja Lapangan' : '-');
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $member->nis }}</td>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->piket_day }}</td>
                    <td class="{{ $status === 'Alpa' ? 'badge-danger' : '' }}">{{ $status }}</td>
                    <td>{{ $notes ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data anggota.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>2. Daftar Siswa Terkena Sanksi Piket 7 Hari Aktif</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 80px;">NIS</th>
                <th>Nama Anggota</th>
                <th style="width: 80px;">Jadwal Asli</th>
                <th style="width: 110px;">Berlaku Hingga</th>
                <th style="width: 90px;">Sisa Hari</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sanctionedMembers as $index => $sMember)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $sMember->nis }}</td>
                    <td>{{ $sMember->name }}</td>
                    <td>{{ $sMember->piket_day }}</td>
                    <td>{{ $sMember->sanction_until ? \Carbon\Carbon::parse($sMember->sanction_until)->translatedFormat('d F Y') : '-' }}</td>
                    <td class="badge-danger">{{ $sMember->remainingSanctionDays() }} Hari</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada siswa dengan sanksi aktif saat ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                Pembimbing Rayon Cisarua 7
                <div class="ttd-space"></div>
                ( ........................................ )
            </td>
            <td>
                Bogor, {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y') }}<br>
                Pengurus Piket Rayon Cisarua 7
                <div class="ttd-space"></div>
                ( ........................................ )
            </td>
        </tr>
    </table>
</body>
</html>
