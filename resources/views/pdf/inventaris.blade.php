<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris &amp; Peminjaman - Rayon Cisarua 7</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 20px; }
        .kop { border-bottom: 3px solid #111FA2; padding-bottom: 10px; margin-bottom: 16px; text-align: center; }
        .kop h1 { margin: 0; font-size: 16px; color: #111FA2; text-transform: uppercase; letter-spacing: 0.5px; }
        .kop p { margin: 3px 0 0; font-size: 10px; color: #475569; }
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
        <p><strong>LAPORAN INVENTARIS &amp; PEMINJAMAN BARANG RAYON</strong></p>
    </div>

    <p style="font-size: 10px; margin-bottom: 10px;"><strong>Dicetak:</strong> {{ $printedAt }}</p>

    <h2>1. Daftar Barang Inventaris Rayon</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 85px;">Kode Barang</th>
                <th>Nama Barang</th>
                <th style="width: 70px;">Stok</th>
                <th style="width: 110px;">Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inventories as $index => $inv)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $inv->code }}</td>
                    <td>{{ $inv->name }}</td>
                    <td>{{ $inv->stock }}</td>
                    <td>{{ str_replace('_', ' ', ucfirst($inv->condition)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada barang inventaris tercatat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>2. Riwayat Peminjaman &amp; Pengembalian Barang</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th>Nama Barang</th>
                <th>Peminjam</th>
                <th style="width: 55px;">Jumlah</th>
                <th style="width: 85px;">Tgl Pinjam</th>
                <th style="width: 85px;">Tgl Kembali</th>
                <th style="width: 80px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $index => $loan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $loan->inventory?->name ?? '-' }}</td>
                    <td>{{ $loan->member?->name ?? '-' }}</td>
                    <td>{{ $loan->quantity }}</td>
                    <td>{{ $loan->loan_date }}</td>
                    <td>{{ $loan->return_date ?? '-' }}</td>
                    <td>{{ ucfirst($loan->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada riwayat peminjaman barang.</td>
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
                Penanggung Jawab Inventaris
                <div class="ttd-space"></div>
                ( ........................................ )
            </td>
        </tr>
    </table>
</body>
</html>
