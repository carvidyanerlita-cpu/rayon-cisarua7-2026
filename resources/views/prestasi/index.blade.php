@extends('layouts.app')

@section('title', 'Prestasi Anggota Rayon Cisarua 7')

@section('content')
@php
    $isAdmin = Auth::check() && Auth::user()->isAdmin();
@endphp

<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-black rayon-text-main tracking-tight">
                Catatan Prestasi &amp; Apresiasi Siswa
            </h2>
            <p class="text-xs rayon-text-muted mt-1">
                Daftar pencapaian akademik, non-akademik, dan kedisiplinan anggota Rayon Cisarua 7.
            </p>
        </div>

        <span class="rayon-stat-pill hadir">Total Prestasi Tercatat: {{ $achievements->count() }}</span>
    </div>

    <!-- FORM TAMBAH PRESTASI HANYA TAMPIL UNTUK ADMIN -->
    @if($isAdmin)
    <div class="rayon-card-warm p-5 space-y-3">
        <h3 class="text-sm font-extrabold rayon-text-accent">+ Tambah Catatan Prestasi Baru (Admin)</h3>
        <form action="{{ route('prestasi.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            @csrf
            <div>
                <label class="rayon-label">Pilih Siswa</label>
                <select name="member_id" required class="rayon-select">
                    @foreach($members as $m)
                        <option value="{{ $m->id }}">{{ $m->nis }} - {{ $m->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="rayon-label">Judul Prestasi / Penghargaan</label>
                <input type="text" name="title" required placeholder="Misal: Juara 1 LKS Web Tech" class="rayon-input">
            </div>

            <div>
                <label class="rayon-label">Poin &amp; Tanggal</label>
                <div class="flex gap-2">
                    <input type="number" name="points" value="10" required placeholder="Poin" class="rayon-input w-24">
                    <input type="date" name="achieved_at" value="{{ date('Y-m-d') }}" required class="rayon-input">
                </div>
            </div>

            <div>
                <button type="submit" class="rayon-btn-yellow w-full py-2 text-xs">
                    Simpan Prestasi
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- TABEL PRESTASI (TAMPIL UNTUK ADMIN, SISWA, & GUEST) -->
    <div class="rayon-card p-5 space-y-4">
        <div class="flex items-center justify-between border-b rayon-divider pb-3">
            <h3 class="text-base font-bold rayon-text-main">Daftar Prestasi Anggota Rayon</h3>
            @if(!$isAdmin)
                <span class="rayon-badge rayon-badge-neutral">Mode Lihat (Read-Only)</span>
            @endif
        </div>

        <div class="rayon-table-wrap">
            <table class="rayon-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Prestasi / Pencapaian</th>
                        <th>Tanggal</th>
                        <th>Poin</th>
                        @if($isAdmin)
                            <th class="text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @if($achievements->count() > 0)
                        @foreach($achievements as $item)
                        <tr>
                            <td class="rayon-text-muted">{{ $loop->iteration }}</td>
                            <td class="font-mono text-xs rayon-text-muted">{{ $item->member ? $item->member->nis : '-' }}</td>
                            <td class="font-bold rayon-text-main">{{ $item->member ? $item->member->name : '-' }}</td>
                            <td>{{ $item->title }}</td>
                            <td class="text-xs rayon-text-muted">{{ \Carbon\Carbon::parse($item->achieved_at)->translatedFormat('d M Y') }}</td>
                            <td>
                                <span class="rayon-badge rayon-badge-yellow-soft">+{{ $item->points }} Poin</span>
                            </td>
                            @if($isAdmin)
                                <td class="text-right">
                                    <form action="{{ route('prestasi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus catatan prestasi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rayon-btn-icon rayon-btn-icon-danger text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="{{ $isAdmin ? 7 : 6 }}" class="py-8 text-center rayon-text-muted">
                                Belum ada data prestasi yang tercatat.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection