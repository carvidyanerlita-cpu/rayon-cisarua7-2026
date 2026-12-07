@extends('layouts.app')
@section('title', 'Prestasi Anggota')

@section('content')
<div class="space-y-6">
    <h2 class="text-xl font-extrabold">Prestasi &amp; Poin Positif</h2>

    <form action="{{ route('prestasi.store') }}" method="POST" class="rayon-card grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
        @csrf
        <div>
            <label class="text-xs font-semibold">Siswa</label>
            <select name="member_id" class="rayon-input mt-1" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($members as $m)
                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-semibold">Keterangan Prestasi</label>
            <input type="text" name="title" placeholder="Mis: Petugas Upacara" class="rayon-input mt-1" required>
        </div>
        <div>
            <label class="text-xs font-semibold">Poin &amp; Tanggal</label>
            <div class="flex gap-2 mt-1">
                <input type="number" name="points" value="10" class="rayon-input" required>
                <input type="date" name="achieved_at" class="rayon-input" required>
            </div>
        </div>
        <button type="submit" class="rayon-btn-primary text-xs">Tambah Prestasi</button>
    </form>

    <div class="rayon-card overflow-x-auto">
        <table class="rayon-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>Prestasi</th>
                    <th>Poin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($achievements as $item)
                <tr>
                    <td>{{ $item->achieved_at }}</td>
                    <td class="font-semibold">{{ $item->member->name }}</td>
                    <td>{{ $item->title }}</td>
                    <td class="font-bold">+{{ $item->points }}</td>
                    <td>
                        <form action="{{ route('prestasi.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-slate-500">Belum ada data prestasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection