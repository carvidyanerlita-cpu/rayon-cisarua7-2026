<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Kas - Rayon Cisarua 7</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 20px; }
        .kop { border-bottom: 3px solid #111FA2; padding-bottom: 10px; margin-bottom: 16px; text-align: center; }
        .kop h1 { margin: 0; font-size: 16px; color: #111FA2; text-transform: uppercase; letter-spacing: 0.5px; }
        .kop p { margin: 3px 0 0; font-size: 10px; color: #475569; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary td { border: 1px solid #cbd5e1; background: #f4f7ff; padding: 8px 10px; width: 33.33%; }
        .summary .label { font-size: 9px; text-transform: uppercase; color: #475569; display: block; }
        .summary .val { font-size: 13px; font-weight: bold; color: #111FA2; }
        h2 { font-size: 12px; color: #111FA2; margin: 14px 0 6px; border-left: 3px solid #FFDE42; padding-left: 6px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.data th { background: #111FA2; color: #ffffff; text-align: left; padding: 6px 8px; font-size: 10px; border: 1px solid #111FA2; }
        table.data td { padding: 5px 8px; border: 1px solid #cbd5e1; font-size: 10px; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        .ttd { margin-top: 28px; width: 100%; border-collapse: collapse; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; font-size: 10px; }
        .ttd-space { height: 55px; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Rayon Cisarua 7 &ndash; SMK Wikrama Bogor</h1>
        <p>Jl. Raya Wangun, Kelurahan Sindangsari, Bogor Timur 16146</p>
        <p><strong>LAPORAN KEUANGAN KAS RAYON (PEMASUKAN, PENGELUARAN &amp; SALDO AKHIR)</strong></p>
    </div>

    <p style="font-size: 10px; margin-bottom: 10px;"><strong>Dicetak:</strong> {{ $printedAt }}</p>

    <table class="summary">
        <tr>
            <td>
                <span class="label">Total Pemasukan</span>
                <span class="val" style="color: #065f46;">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="label">Total Pengeluaran</span>
                <span class="val" style="color: #b91c1c;">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="label">Saldo Akhir Kas</span>
                <span class="val">Rp {{ number_format($saldoKas, 0, ',', '.') }}</span>
            </td>
        </tr>
    </table>

    <h2>1. Riwayat Pemasukan Kas Anggota</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th>Nama Anggota</th>
                <th>Periode Kas</th>
                <th style="width: 110px;">Nominal Dibayar</th>
                <th style="width: 75px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $index => $pay)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $pay->member?->name ?? '-' }}</td>
                    <td>{{ $pay->period?->name ?? '-' }}</td>
                    <td>Rp {{ number_format($pay->amount_paid, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($pay->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data pemasukan kas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>2. Riwayat Pengeluaran Operasional Rayon</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 85px;">Tanggal</th>
                <th>Keperluan Pengeluaran</th>
                <th>Keterangan / Lokasi</th>
                <th style="width: 110px;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $index => $exp)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($exp->expense_date)->format('d M Y') }}</td>
                    <td>{{ $exp->title }}</td>
                    <td>{{ $exp->photocopy?->name ?? ($exp->note ?: '-') }}</td>
                    <td>Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data pengeluaran kas.</td>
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
                Bendahara Rayon Cisarua 7
                <div class="ttd-space"></div>
                ( ........................................ )
            </td>
        </tr>
    </table>
</body>
</html>
