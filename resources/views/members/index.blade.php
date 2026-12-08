@extends('layouts.app')

@section('title', 'Data Anggota Rayon Cisarua 7')

@section('content')
<div class="space-y-6">

    <!-- Header-->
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
            onclick="bukaModal('modalTambahAnggota')"
            class="rayon-btn-yellow px-4 py-2.5 text-xs self-start md:self-auto shrink-0">
            + Tambah Anggota Baru
        </button>
        @endif
        @endauth
    </div>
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

    <!-- Filter -->
    <div class="rayon-card p-4">
        <form method="GET" action="{{ route('members.index') }}" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 flex-1">
                <div class="min-w-[220px] flex-1 sm:flex-initial">
                    <input type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama atau NIS siswa..."
                        class="rayon-input">
                </div>

                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach(['' => 'Semua', 'aktif' => 'Aktif Sekolah', 'pkl' => 'Sedang PKL', 'sanksi' => 'Sanksi'] as $val => $label)
                        <a href="{{ route('members.index', ['status' => $val, 'search' => $search]) }}"
                           class="rayon-filter-btn {{ request('status', '') === $val ? 'active' : '' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <button type="submit" class="rayon-btn-blue px-3.5 py-2 text-xs">
                    Cari
                </button>
            </div>

            <a href="{{ route('members.index') }}" class="rayon-btn-secondary px-3 py-2 text-xs">
                Reset
            </a>
        </form>
    </div>

    <!-- Tabel Anggota -->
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
                    @if($members->count() > 0)
                        @foreach($members as $m)
                        <tr>
                            <td class="font-mono font-bold rayon-text-muted">{{ $m->nis }}</td>
                            <td class="font-bold rayon-text-main">{{ $m->name }}</td>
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
                                    <!--PKL -->
                                    <form action="{{ route('members.toggle-pkl', $m->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" title="Ubah Status PKL" class="rayon-btn-icon text-xs">
                                            PKL
                                        </button>
                                    </form>

                                    <!--Sanction -->
                                    <form action="{{ route('members.toggle-sanction', $m->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" title="Ubah Status Sanksi" class="rayon-btn-icon text-xs {{ $m->sanction_active ? 'rayon-btn-icon-danger' : '' }}">
                                            Sanksi
                                        </button>
                                    </form>
                                    <button type="button"
                                        onclick="bukaModalEdit('{{ $m->id }}', '{{ $m->nis }}', '{{ e($m->name) }}', '{{ $m->piket_day }}', '{{ $m->is_pkl ? 1 : 0 }}', '{{ $m->sanction_active ? 1 : 0 }}')"
                                        class="rayon-btn-icon text-xs">
                                        Edit
                                    </button>
                                    @auth
                                    @if(Auth::user()->isAdmin())
                                    <form action="{{ route('members.destroy', $m->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus siswa {{ $m->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rayon-btn-icon rayon-btn-icon-danger text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                    @endauth
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="py-8 text-center rayon-text-muted">
                                Tidak ada data anggota yang sesuai dengan kriteria filter.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="pt-3 border-t rayon-divider">
            {{ $members->links() }}
        </div>
    </div>

    <!--Tambah Anggota-->
    <div id="modalTambahAnggota" style="display: none;" class="rayon-modal-backdrop">
        <div class="rayon-modal max-w-md space-y-4">
            <div class="flex items-center justify-between border-b rayon-divider pb-3">
                <h3 class="text-base font-bold rayon-text-main">Tambah Anggota Rayon</h3>
                <button type="button" onclick="tutupModal('modalTambahAnggota')" class="rayon-btn-secondary px-2.5 py-1 text-xs">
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
                    <input type="checkbox" name="is_pkl" value="1">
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

    <!--Edit Anggota-->
    <div id="modalEditAnggota" style="display: none;" class="rayon-modal-backdrop">
        <div class="rayon-modal max-w-md space-y-4">
            <div class="flex items-center justify-between border-b rayon-divider pb-3">
                <h3 class="text-base font-bold rayon-text-main">Edit Data Anggota</h3>
                <button type="button" onclick="tutupModal('modalEditAnggota')" class="rayon-btn-secondary px-2.5 py-1 text-xs">
                    Tutup
                </button>
            </div>

            <form id="formEditAnggota" action="" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label class="rayon-label">Nomor Induk Siswa (NIS)</label>
                    <input type="text" name="nis" id="edit_nis" required class="rayon-input">
                </div>

                <div>
                    <label class="rayon-label">Nama Lengkap Siswa</label>
                    <input type="text" name="name" id="edit_name" required class="rayon-input">
                </div>

                <div>
                    <label class="rayon-label">Jadwal Hari Piket</label>
                    <select name="piket_day" id="edit_piket_day" required class="rayon-select">
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                    </select>
                </div>

                <div class="space-y-2 pt-2 border-t rayon-divider">
                    <label class="flex items-center gap-2 text-xs rayon-text-muted cursor-pointer">
                        <input type="checkbox" name="is_pkl" id="edit_is_pkl" value="1">
                        <span>Status <strong class="rayon-text-main">Sedang PKL</strong></span>
                    </label>

                    <label class="flex items-center gap-2 text-xs rayon-text-muted cursor-pointer">
                        <input type="checkbox" name="sanction_active" id="edit_sanction_active" value="1">
                        <span>Aktifkan <strong class="rayon-text-main">Sanksi Piket 7 Hari</strong></span>
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="rayon-btn-yellow w-full py-2.5 text-xs">
                        Perbarui Data Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function bukaModal(id) {
    document.getElementById(id).style.display = 'flex';
}

function tutupModal(id) {
    document.getElementById(id).style.display = 'none';
}

function bukaModalEdit(id, nis, name, piketDay, isPkl, sanctionActive) {
    document.getElementById('formEditAnggota').action = "{{ url('members') }}/" + id;
    document.getElementById('edit_nis').value = nis;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_piket_day').value = piketDay;
    document.getElementById('edit_is_pkl').checked = (isPkl == '1');
    document.getElementById('edit_sanction_active').checked = (sanctionActive == '1');
    bukaModal('modalEditAnggota');
}
</script>
@endsection