@extends('layouts.app')
@section('title', 'Inventaris Rayon')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold">Inventaris &amp; Peminjaman Barang</h2>
            <p class="text-xs rayon-text-muted mt-0.5">Pengelolaan stok perlengkapan Rayon Cisarua 7 dan pencatatan peminjaman anggota.</p>
        </div>
        <a href="{{ route('inventaris.export-pdf') }}" class="rayon-btn-secondary px-3 py-1.5 text-xs self-start sm:self-auto">
            Export PDF
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <form action="{{ route('inventaris.store') }}" method="POST" class="rayon-card space-y-3">
            @csrf
            <h3 class="font-bold text-sm">Tambah Barang Rayon</h3>
            <input type="text" name="code" placeholder="Kode Barang (mis: INV-01)" class="rayon-input" required>
            <input type="text" name="name" placeholder="Nama Barang (mis: Sapu Ijuk)" class="rayon-input" required>
            <input type="number" name="stock" placeholder="Jumlah Stok" class="rayon-input" required>
            <select name="condition" class="rayon-input">
                <option value="baik">Baik</option>
                <option value="rusak_ringan">Rusak Ringan</option>
                <option value="rusak_berat">Rusak Berat</option>
            </select>
            <button type="submit" class="rayon-btn-primary text-xs">Simpan Barang</button>
        </form>

        <form action="{{ route('inventaris.loan.store') }}" method="POST" class="rayon-card space-y-3">
            @csrf
            <h3 class="font-bold text-sm">Pinjam Barang</h3>
            <select name="inventory_id" class="rayon-input" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($inventories as $inv)
                    <option value="{{ $inv->id }}">{{ $inv->name }} (Stok: {{ $inv->stock }})</option>
                @endforeach
            </select>
            <select name="member_id" class="rayon-input" required>
                <option value="">-- Pilih Peminjam --</option>
                @foreach($members as $m)
                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                @endforeach
            </select>
            <input type="number" name="quantity" value="1" min="1" class="rayon-input" required>
            <input type="date" name="loan_date" value="{{ \Carbon\Carbon::now('Asia/Jakarta')->toDateString() }}" class="rayon-input" required>
            <button type="submit" class="rayon-btn-primary text-xs">Catat Pinjaman</button>
        </form>
    </div>

    <div class="rayon-card overflow-x-auto">
        <h3 class="font-bold text-sm mb-3">Daftar Stok Barang Rayon</h3>
        <table class="rayon-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Stok Tersedia</th>
                    <th>Kondisi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inventories as $inv)
                <tr>
                    <td class="font-mono text-xs">{{ $inv->code }}</td>
                    <td class="font-semibold">{{ $inv->name }}</td>
                    <td>{{ $inv->stock }}</td>
                    <td>{{ str_replace('_', ' ', ucfirst($inv->condition)) }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-slate-500">Belum ada barang inventaris terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="rayon-card overflow-x-auto">
        <h3 class="font-bold text-sm mb-3">Daftar Peminjaman</h3>
        <table class="rayon-table">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Peminjam</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr>
                    <td class="font-semibold">{{ $loan->inventory?->name ?? '-' }}</td>
                    <td>{{ $loan->member?->name ?? '-' }}</td>
                    <td>{{ $loan->quantity }}</td>
                    <td>{{ $loan->loan_date }}</td>
                    <td>{{ ucfirst($loan->status) }}</td>
                    <td>
                        @if($loan->status === 'dipinjam')
                        <form action="{{ route('inventaris.loan.return', $loan->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="rayon-btn-primary text-xs">Kembalikan</button>
                        </form>
                        @else
                        <span class="text-xs text-slate-500">Selesai ({{ $loan->return_date }})</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-slate-500">Belum ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
