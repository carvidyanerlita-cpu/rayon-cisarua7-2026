@extends('layouts.app')

@section('title', 'Kas Rayon Cisarua 7')

@section('content')
@php
    $isAdmin = Auth::check() && Auth::user()->isAdmin();
@endphp

<div class="space-y-6">

    <!--Ringkasan Saldo -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-black rayon-text-main tracking-tight">
                Transparansi Kas Rayon Cisarua 7
            </h2>
            <p class="text-xs rayon-text-muted mt-1">
                Laporan pemasukan iuran kas anggota dan pengeluaran operasional rayon secara terbuka.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="rayon-stat-pill hadir">Masuk: Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</span>
            <span class="rayon-stat-pill alpa">Keluar: Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
            <span class="rayon-stat-pill pkl">Saldo: Rp {{ number_format($saldoKas, 0, ',', '.') }}</span>
            <a href="{{ route('kas.export-pdf') }}" class="rayon-btn-secondary px-3 py-1.5 text-xs">Export PDF</a>
        </div>
    </div>

    @if($isAdmin)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!--Periode Tagihan Kas -->
        <div class="rayon-card-warm space-y-3">
            <h3 class="text-sm font-extrabold rayon-text-accent">1. Buat Periode Kas</h3>
            <form action="{{ route('kas.period.store') }}" method="POST" class="space-y-2.5">
                @csrf
                <div>
                    <label class="rayon-label">Nama Periode</label>
                    <input type="text" name="name" required placeholder="Misal: Kas Minggu 1 Des" class="rayon-input">
                </div>
                <div>
                    <label class="rayon-label">Nominal Iuran (Rp)</label>
                    <input type="number" name="amount" required placeholder="5000" class="rayon-input">
                </div>
                <div>
                    <label class="rayon-label">Jatuh Tempo</label>
                    <input type="date" name="due_date" required class="rayon-input">
                </div>
                <button type="submit" class="rayon-btn-yellow w-full text-xs">Simpan Periode</button>
            </form>
        </div>

        <!--Pembayaran Siswa -->
        <div class="rayon-card space-y-3">
            <h3 class="text-sm font-extrabold rayon-text-accent">2. Catat Pembayaran Kas</h3>
            <form action="{{ route('kas.payment.store') }}" method="POST" class="space-y-2.5">
                @csrf
                <div>
                    <label class="rayon-label">Periode Kas</label>
                    <select name="kas_period_id" required class="rayon-select">
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} (Rp {{ number_format($p->amount, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="rayon-label">Nama Siswa</label>
                    <select name="member_id" required class="rayon-select">
                        @foreach($members as $m)
                            <option value="{{ $m->id }}">{{ $m->nis }} - {{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="rayon-label">Jumlah Dibayar (Rp)</label>
                    <input type="number" name="amount_paid" required placeholder="5000" class="rayon-input">
                </div>
                <button type="submit" class="rayon-btn-blue w-full text-xs">Catat Lunas</button>
            </form>
        </div>

        <!--Pengeluaran Kas -->
        <div class="rayon-card space-y-3">
            <h3 class="text-sm font-extrabold rayon-text-accent">3. Catat Pengeluaran</h3>
            <form action="{{ route('kas.expense.store') }}" method="POST" class="space-y-2.5">
                @csrf
                <div>
                    <label class="rayon-label">Keperluan Pengeluaran</label>
                    <input type="text" name="title" required placeholder="Misal: Cetak Absensi & Sapu" class="rayon-input">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="rayon-label">Nominal (Rp)</label>
                        <input type="number" name="amount" required placeholder="15000" class="rayon-input">
                    </div>
                    <div>
                        <label class="rayon-label">Tanggal</label>
                        <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required class="rayon-input">
                    </div>
                </div>
                <div>
                    <label class="rayon-label">Tempat Fotokopi (Opsional)</label>
                    <select name="photocopy_id" class="rayon-select">
                        <option value="">-- Bukan Fotokopi / Umum --</option>
                        @foreach($photocopies as $fc)
                            <option value="{{ $fc->id }}">{{ $fc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="rayon-btn-secondary w-full text-xs">Simpan Pengeluaran</button>
            </form>
        </div>
    </div>
    @endif

    <!-- TABEL LAPORAN-->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Tabel Pembayaran Masuk -->
        <div class="rayon-card space-y-3">
            <div class="flex items-center justify-between border-b rayon-divider pb-2">
                <h3 class="text-base font-bold rayon-text-main">Riwayat Pembayaran Kas Masuk</h3>
                @if(!$isAdmin)
                    <span class="rayon-badge rayon-badge-neutral">Mode Lihat</span>
                @endif
            </div>
            <div class="rayon-table-wrap max-h-96 overflow-y-auto">
                <table class="rayon-table">
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>Periode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($payments->count() > 0)
                            @foreach($payments as $pay)
                            <tr>
                                <td class="font-bold">{{ $pay->member ? $pay->member->name : '-' }}</td>
                                <td>{{ $pay->period ? $pay->period->name : '-' }}</td>
                                <td>Rp {{ number_format($pay->amount_paid, 0, ',', '.') }}</td>
                                <td><span class="rayon-badge rayon-badge-success">Lunas</span></td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="text-center py-6 rayon-text-muted">Belum ada data pembayaran kas.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Pengeluaran -->
        <div class="rayon-card space-y-3">
            <div class="flex items-center justify-between border-b rayon-divider pb-2">
                <h3 class="text-base font-bold rayon-text-main">Riwayat Pengeluaran Kas</h3>
                @if(!$isAdmin)
                    <span class="rayon-badge rayon-badge-neutral">Mode Lihat</span>
                @endif
            </div>
            <div class="rayon-table-wrap max-h-96 overflow-y-auto">
                <table class="rayon-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keperluan</th>
                            <th>Nominal</th>
                            @if($isAdmin)
                                <th class="text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @if($expenses->count() > 0)
                            @foreach($expenses as $exp)
                            <tr>
                                <td class="text-xs rayon-text-muted">{{ \Carbon\Carbon::parse($exp->expense_date)->format('d M Y') }}</td>
                                <td>
                                    <div class="font-bold">{{ $exp->title }}</div>
                                    @if($exp->photocopy)
                                        <div class="text-[10px] rayon-text-muted">Lokasi: {{ $exp->photocopy->name }}</div>
                                    @endif
                                </td>
                                <td class="rayon-text-danger font-bold">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                                @if($isAdmin)
                                    <td class="text-right">
                                        <form action="{{ route('kas.expense.destroy', $exp->id) }}" method="POST" onsubmit="return confirm('Hapus catatan pengeluaran ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rayon-btn-icon rayon-btn-icon-danger text-xs">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="{{ $isAdmin ? 4 : 3 }}" class="text-center py-6 rayon-text-muted">Belum ada data pengeluaran.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection