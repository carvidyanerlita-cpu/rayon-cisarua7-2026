@extends('layouts.app')
@section('title', 'Kas Rayon')

@section('content')
<div class="space-y-6">
    <h2 class="text-xl font-extrabold">Kas &amp; Keuangan Rayon</h2>

    <!-- Ringkasan Saldo -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="rayon-card">
            <p class="text-xs text-slate-500">Total Pemasukan</p>
            <p class="text-xl font-extrabold mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
        </div>
        <div class="rayon-card">
            <p class="text-xs text-slate-500">Total Pengeluaran</p>
            <p class="text-xl font-extrabold mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
        </div>
        <div class="rayon-card-warm">
            <p class="text-xs text-slate-600">Saldo Akhir</p>
            <p class="text-xl font-extrabold mt-1">Rp {{ number_format($saldoKas, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Form Input Singkat -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <form action="{{ route('kas.period.store') }}" method="POST" class="rayon-card space-y-3">
            @csrf
            <h3 class="font-bold text-sm">Buat Periode Kas</h3>
            <input type="text" name="name" placeholder="Nama Periode (mis: Minggu 1)" class="rayon-input" required>
            <input type="number" name="amount" placeholder="Nominal Wajib (Rp)" class="rayon-input" required>
            <input type="date" name="due_date" class="rayon-input" required>
            <button type="submit" class="rayon-btn-primary w-full text-xs">Simpan Periode</button>
        </form>

        <form action="{{ route('kas.payment.store') }}" method="POST" class="rayon-card space-y-3">
            @csrf
            <h3 class="font-bold text-sm">Catat Pembayaran Siswa</h3>
            <select name="kas_period_id" class="rayon-input" required>
                <option value="">-- Pilih Periode --</option>
                @foreach($periods as $p)
                    <option value="{{ $p->id }}">{{ $p->name }} (Rp {{ number_format($p->amount) }})</option>
                @endforeach
            </select>
            <select name="member_id" class="rayon-input" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($members as $m)
                    <option value="{{ $m->id }}">{{ $m->nis }} - {{ $m->name }}</option>
                @endforeach
            </select>
            <input type="number" name="amount_paid" placeholder="Jumlah Bayar (Rp)" class="rayon-input" required>
            <button type="submit" class="rayon-btn-primary w-full text-xs">Simpan Pembayaran</button>
        </form>

        <form action="{{ route('kas.expense.store') }}" method="POST" class="rayon-card space-y-3">
            @csrf
            <h3 class="font-bold text-sm">Catat Pengeluaran</h3>
            <input type="text" name="title" placeholder="Keperluan (mis: Beli Sapu)" class="rayon-input" required>
            <input type="number" name="amount" placeholder="Biaya (Rp)" class="rayon-input" required>
            <input type="date" name="expense_date" class="rayon-input" required>
            <select name="photocopy_id" class="rayon-input">
                <option value="">-- Tempat Fotokopi (Opsional) --</option>
                @foreach($photocopies as $fc)
                    <option value="{{ $fc->id }}">{{ $fc->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="rayon-btn-primary w-full text-xs">Simpan Pengeluaran</button>
        </form>
    </div>

    <!-- Tabel Riwayat Pengeluaran -->
    <div class="rayon-card overflow-x-auto">
        <h3 class="font-bold text-sm mb-3">Riwayat Pengeluaran</h3>
        <table class="rayon-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Keperluan</th>
                    <th>Tempat Cetak</th>
                    <th>Nominal</th>
                    <th>Penanggung Jawab</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $e)
                <tr>
                    <td>{{ $e->expense_date }}</td>
                    <td class="font-semibold">{{ $e->title }}</td>
                    <td>{{ $e->photocopy->name ?? '-' }}</td>
                    <td>Rp {{ number_format($e->amount, 0, ',', '.') }}</td>
                    <td>{{ $e->user->name ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-slate-500">Belum ada pengeluaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection