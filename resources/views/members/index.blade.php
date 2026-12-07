@extends('layouts.app')

@section('title', 'Data Anggota Rayon Cisarua 7')

@section('content')
<div class="space-y-6" x-data="{ openAddModal: false, editMember: null }">

    <!-- Header & Action Button -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-black rayon-text-main tracking-tight">
                Data Anggota Rayon Cisarua 7
            </h2>
            <p class="text-xs rayon-text-muted mt-1">
                Kelola data siswa, status PKL, dan sanksi piket secara terpusat.
            </p>
        </div>

        @auth
            @if(Auth::user()->isAdmin())
                <button type="button"
                        @click="openAddModal = true"
                        class="rayon-btn-yellow px-4 py-2.5 text-xs self-start md:self-auto shrink-0">
                    Tambah Anggota Baru
                </button>
            @endif
        @endauth
    </div>

    <!-- Metrics Strip -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="rayon-card rayon-card-interactive p-4 space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-wider rayon-text-accent">Total Anggota</span>
            <div class="text-2xl font-black rayon-text-main">{{ $totalMembers }}</div>
            <span class="text-[10px] rayon-text-muted">Rayon Cisarua 7</span>
        </div>

        <div class="rayon-card rayon-card-interactive p-4 space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-wider rayon-text-accent">Aktif di Sekolah</span>
            <div class="text-2xl font-black rayon-text-main">{{ $totalMembers - $totalPkl }}</div>
            <span class="text-[10px] rayon-text-muted">Piket Reguler</span>
        </div>

        <div class="rayon-card rayon-card-interactive p-4 space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-wider rayon-text-accent">Sedang PKL</span>
            <div class="text-2xl font-black rayon-text-main">{{ $totalPkl }}</div>
            <span class="text-[10px] rayon-text-muted">Bebas Tugas Piket</span>
        </div>

        <div class="rayon-card rayon-card-interactive p-4 space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-wider rayon-text-accent">Sanksi Aktif</span>
            <div class="text-2xl font-black {{ $totalSanctioned > 0 ? 'rayon-text-danger' : 'rayon-text-main' }}">
                {{ $totalSanctioned }}
            </div>
            <span class="text-[10px] rayon-text-muted">Piket 7 Hari</span>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="rayon-card p-4">
        <form method="GET" action="{{ route('members.index') }}" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
                <div class="min-w-[220px] flex-1 sm:flex-initial">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari nama atau NIS siswa..."
                           class="rayon-input">
                </div>

                <select name="piket_day" onchange="this.form.submit()" class="rayon-select !w-auto">
                    <option value="Semua" {{ empty($piketDay) || $piketDay === 'Semua' ? 'selected' : '' }}>Semua Hari Piket</option>
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $day)
                        <option value="{{ $day }}" {{ $piketDay === $day ? 'selected' : '' }}>Piket {{ $day }}</option>
                    @endforeach
                </select>

                <select name="is_pkl" onchange="this.form.submit()" class="rayon-select !w-auto">
                    <option value="" {{ $statusPkl === null || $statusPkl === '' ? 'selected' : '' }}>Semua Status Siswa</option>
                    <option value="1" {{ $statusPkl === '1' ? 'selected' : '' }}>Sedang PKL</option>
                    <option value="0" {{ $statusPkl === '0' ? 'selected' : '' }}>Siswa Aktif Sekolah</option>
                </select>

                <button type="submit" class="rayon-btn-primary px-3.5 py-2 text-xs">
                    Terapkan
                </button>
            </div>

            <div>
                <a href="{{ route('members.index') }}" class="rayon-btn-secondary px-3 py-2 text-xs">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Members Table -->
    <div class="rayon-card p-5 space-y-4">
        <div class="rayon-table-wrap">
            <table class="rayon-table">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Anggota</th>
                        <th>Jadwal Piket</th>
                        <th>Status</th>
                        <th>Sanksi</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $m)
                        <tr>
                            <td class="font-mono font-bold rayon-text-muted">{{ $m->nis }}</td>

                            <td>
                                <div class="font-bold rayon-text-main">{{ $m->name }}</div>
                            </td>

                            <td>
                                <span class="rayon-badge rayon-badge-neutral">{{ $m->piket_day }}</span>
                            </td>

                            <td>
                                @if($m->is_pkl)
                                    <span class="rayon-badge rayon-badge-pill rayon-badge-info">Sedang PKL</span>
                                @else
                                    <span class="rayon-badge rayon-badge-pill rayon-badge-success">Aktif Sekolah</span>
                                @endif
                            </td>

                            <td>
                                @if($m->sanction_active)
                                    <div class="space-y-0.5">
                                        <span class="rayon-badge rayon-badge-danger">Piket 7 Hari</span>
                                        @if($m->sanction_until)
                                            <p class="text-[10px] rayon-text-danger">
                                                s/d {{ \Carbon\Carbon::parse($m->sanction_until)->format('d M Y') }}
                                            </p>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-[11px] rayon-text-muted">-</span>
                                @endif
                            </td>

                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Toggle PKL -->
                                    <form action="{{ route('members.toggle-pkl', $m->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                title="{{ $m->is_pkl ? 'Ubah ke Aktif Sekolah' : 'Ubah ke Sedang PKL' }}"
                                                class="rayon-btn-icon text-xs">
                                            <i class="fa-solid fa-briefcase"></i>
                                        </button>
                                    </form>

                                    <!-- Toggle Sanction -->
                                    <form action="{{ route('members.toggle-sanction', $m->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                title="{{ $m->sanction_active ? 'Cabut Sanksi' : 'Beri Sanksi 7 Hari' }}"
                                                class="rayon-btn-icon text-xs {{ $m->sanction_active ? 'rayon-btn-icon-danger' : '' }}">
                                            <i class="fa-solid fa-gavel"></i>
                                        </button>
                                    </form>

                                    <!-- Edit Button -->
                                    <button type="button"
                                            @click="editMember = @js($m)"
                                            title="Edit Data Siswa"
                                            class="rayon-btn-icon text-xs">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>

                                    <!-- Delete Button -->
                                    @auth
                                        @if(Auth::user()->isAdmin())
                                            <form action="{{ route('members.destroy', $m->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus siswa {{ $m->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus Siswa" class="rayon-btn-icon rayon-btn-icon-danger text-xs">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center rayon-text-muted">
                                Tidak ada data anggota yang sesuai dengan kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-3 border-t rayon-divider">
            {{ $members->links() }}
        </div>
    </div>

    <!-- Modal Tambah Anggota -->
    <div x-show="openAddModal" x-cloak class="rayon-modal-backdrop">
        <div @click.away="openAddModal = false" class="rayon-modal max-w-md space-y-4">
            <div class="flex items-center justify-between border-b rayon-divider pb-3">
                <h3 class="text-base font-bold rayon-text-main">Tambah Anggota Rayon</h3>
                <button type="button" @click="openAddModal = false" class="rayon-text-muted hover:text-white text-xs font-bold">
                    Tutup
                </button>
            </div>

            <form action="{{ route('members.store') }}" method="POST" class="space-y-3.5">
                @csrf

                <div>
                    <label class="rayon-label">Nomor Induk Siswa (NIS)</label>
                    <input type="text" name="nis" required placeholder="Misal: 12100046" class="rayon-input">
                </div>

                <div>
                    <label class="rayon-label">Nama Lengkap Siswa</label>
                    <input type="text" name="name" required placeholder="Misal: Ahmad Zaky" class="rayon-input">
                </div>

                <div>
                    <label class="rayon-label">Jadwal Hari Piket</label>
                    <select name="piket_day" required class="rayon-select">
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                    </select>
                </div>

                <label class="flex items-center gap-2 pt-1 text-xs rayon-text-muted cursor-pointer">
                    <input type="checkbox" name="is_pkl" value="1" class="rayon-checkbox">
                    <span>Set sebagai <strong class="rayon-text-main">Sedang PKL</strong> (Bebas Alpa Piket)</span>
                </label>

                <div class="pt-2">
                    <button type="submit" class="rayon-btn-yellow w-full py-2.5 text-xs">
                        Simpan Anggota Baru
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Anggota -->
    <div x-show="editMember !== null" x-cloak class="rayon-modal-backdrop">
        <div @click.away="editMember = null" class="rayon-modal max-w-md space-y-4">
            <div class="flex items-center justify-between border-b rayon-divider pb-3">
                <h3 class="text-base font-bold rayon-text-main">Edit Data Anggota</h3>
                <button type="button" @click="editMember = null" class="rayon-text-muted hover:text-white text-xs font-bold">
                    Tutup
                </button>
            </div>

            <template x-if="editMember">
                <form :action="'{{ url('members') }}/' + editMember.id" method="POST" class="space-y-3.5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="rayon-label">Nomor Induk Siswa (NIS)</label>
                        <input type="text" name="nis" x-model="editMember.nis" required class="rayon-input">
                    </div>

                    <div>
                        <label class="rayon-label">Nama Lengkap Siswa</label>
                        <input type="text" name="name" x-model="editMember.name" required class="rayon-input">
                    </div>

                    <div>
                        <label class="rayon-label">Jadwal Hari Piket</label>
                        <select name="piket_day" x-model="editMember.piket_day" required class="rayon-select">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                        </select>
                    </div>

                    <div class="space-y-2 pt-2 border-t rayon-divider">
                        <label class="flex items-center gap-2 text-xs rayon-text-muted cursor-pointer">
                            <input type="checkbox" name="is_pkl" value="1" :checked="editMember.is_pkl" class="rayon-checkbox">
                            <span>Status <strong class="rayon-text-main">Sedang PKL</strong></span>
                        </label>

                        <label class="flex items-center gap-2 text-xs rayon-text-muted cursor-pointer">
                            <input type="checkbox" name="sanction_active" value="1" :checked="editMember.sanction_active" class="rayon-checkbox">
                            <span>Aktifkan <strong class="rayon-text-main">Sanksi Piket 7 Hari</strong></span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="rayon-btn-yellow w-full py-2.5 text-xs">
                            Perbarui Data Siswa
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>

</div>
@endsection
