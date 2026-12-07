@extends('layouts.app')

@section('title', 'Lokasi Fotokopi & Percetakan Sekitar')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div>
        <h2 class="text-xl sm:text-2xl font-black rayon-text-main tracking-tight">
            Rekomendasi Tempat Fotokopi &amp; Percetakan
        </h2>
        <p class="text-xs rayon-text-muted max-w-2xl mt-1">
            Daftar lokasi fotokopi, print, dan cetak dokumen terdekat di sekitar Tajur, Wangun, hingga jalur Puncak untuk kebutuhan tugas siswa.
        </p>
    </div>

    <!-- Seksi 1: Fasilitas Internal Sekolah -->
    <div class="space-y-3">
        <h3 class="text-xs font-bold rayon-text-yellow uppercase tracking-wider">
            Internal Sekolah
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="rayon-card rayon-card-interactive p-5 space-y-3 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="text-base font-bold rayon-text-main">Koperasi Mas Den</h4>
                        <span class="rayon-badge rayon-badge-pill rayon-badge-success">Buka Jam Sekolah</span>
                    </div>
                    <p class="text-[11px] rayon-text-accent font-semibold">
                        Area Dalam SMK Wikrama Bogor
                    </p>

                    <div class="rayon-card-inner p-3 text-xs rayon-text-muted space-y-1.5">
                        <p><strong class="rayon-text-main">Jam Operasional:</strong> 06.45 &ndash; 16.30 WIB</p>
                        <p><strong class="rayon-text-main">Layanan:</strong> Fotokopi dokumen, cetak tugas sekolah, pembelian kertas folio, dan ATK harian siswa.</p>
                        <p><strong class="rayon-text-main">Kisaran Harga:</strong> Tarif terjangkau ramah kantong pelajar (Khusus Siswa).</p>
                    </div>
                </div>

                <a href="https://maps.google.com/?q=SMK+Wikrama+Bogor" target="_blank" rel="noopener noreferrer" class="rayon-btn-secondary w-full py-2 text-xs">
                    Petunjuk Google Maps
                </a>
            </div>
        </div>
    </div>

    <!-- Seksi 2: Area Tajur & Wangun -->
    <div class="space-y-3">
        <h3 class="text-xs font-bold rayon-text-yellow uppercase tracking-wider">
            Area Tajur &amp; Wangun (Dekat Rute Sekolah)
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="rayon-card rayon-card-interactive p-5 space-y-3 flex flex-col justify-between">
                <div class="space-y-2">
                    <h4 class="text-sm font-bold rayon-text-main">KIA ATK - Fotocopy - Printing</h4>
                    <p class="text-[11px] rayon-text-muted leading-relaxed">
                        Jl. Raya Tajur, Wangun Lebaksari No.12, RT.02/RW.06, Sindangsari, Bogor Timur.
                    </p>
                    <div class="rayon-card-inner p-3 text-xs rayon-text-muted space-y-1">
                        <p>Terletak di koridor utama dekat area Wangun &amp; rute SMK Wikrama.</p>
                        <p>Menyediakan fotokopi dokumen &amp; ATK standar.</p>
                    </div>
                </div>

                <a href="https://maps.google.com/?q=KIA+ATK+Wangun+Tajur+Bogor" target="_blank" rel="noopener noreferrer" class="rayon-btn-secondary w-full py-2 text-xs">
                    Petunjuk Google Maps
                </a>
            </div>

            <div class="rayon-card rayon-card-interactive p-5 space-y-3 flex flex-col justify-between">
                <div class="space-y-2">
                    <h4 class="text-sm font-bold rayon-text-main">Digital Print Fast Tajur</h4>
                    <p class="text-[11px] rayon-text-muted leading-relaxed">
                        Area Jalan Raya Tajur, Bogor Timur.
                    </p>
                    <div class="rayon-card-inner p-3 text-xs rayon-text-muted space-y-1">
                        <p><strong class="rayon-text-main">Jam Operasional:</strong> 07.00 &ndash; 22.00 WIB</p>
                        <p>Cetak cepat, jilid mika/hardcover, hingga print A3.</p>
                    </div>
                </div>

                <a href="https://maps.google.com/?q=Digital+Print+Fast+Tajur+Bogor" target="_blank" rel="noopener noreferrer" class="rayon-btn-secondary w-full py-2 text-xs">
                    Petunjuk Google Maps
                </a>
            </div>
        </div>
    </div>

    <!-- Seksi 3: Area Puncak, Megamendung & Cisarua -->
    <div class="space-y-3">
        <h3 class="text-xs font-bold rayon-text-yellow uppercase tracking-wider">
            Area Puncak, Megamendung &amp; Cisarua
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="rayon-card rayon-card-interactive p-5 space-y-3 flex flex-col justify-between">
                <div class="space-y-2">
                    <h4 class="text-sm font-bold rayon-text-main">PASUNDAN FOTOCOPY &amp; PRINT A3+</h4>
                    <p class="text-[11px] rayon-text-muted">Jl. Raya Puncak - Cianjur No.29, Cipayung Girang, Megamendung.</p>
                    <div class="rayon-card-inner p-3 text-xs rayon-text-muted space-y-1">
                        <p>07.00 &ndash; 21.00 WIB</p>
                        <p>Fotokopi, ATK, jilid, kartu BPJS/NPWP, hingga print A3+.</p>
                        <p class="rayon-text-success font-semibold">+62 851-8300-5541</p>
                    </div>
                </div>
                <a href="https://maps.google.com/?q=Pasundan+Fotocopy+Cipayung+Megamendung" target="_blank" rel="noopener noreferrer" class="rayon-btn-secondary w-full py-2 text-xs">
                    Petunjuk Google Maps
                </a>
            </div>

            <div class="rayon-card rayon-card-interactive p-5 space-y-3 flex flex-col justify-between">
                <div class="space-y-2">
                    <h4 class="text-sm font-bold rayon-text-main">SafariCrew Digital Foto copy</h4>
                    <p class="text-[11px] rayon-text-muted">Jl. Raya Puncak - Cianjur No.01, Leuwimalang, Cisarua.</p>
                    <div class="rayon-card-inner p-3 text-xs rayon-text-muted space-y-1">
                        <p>07.00 &ndash; 21.00 WIB</p>
                        <p>Pas foto kilat, cetak warna, jilid hard cover.</p>
                        <p class="rayon-text-success font-semibold">+62 812-9115-4535</p>
                    </div>
                </div>
                <a href="https://maps.google.com/?q=SafariCrew+Fotocopy+Leuwimalang+Cisarua" target="_blank" rel="noopener noreferrer" class="rayon-btn-secondary w-full py-2 text-xs">
                    Petunjuk Google Maps
                </a>
            </div>

            <div class="rayon-card rayon-card-interactive p-5 space-y-3 flex flex-col justify-between">
                <div class="space-y-2">
                    <h4 class="text-sm font-bold rayon-text-main">Bintang Print</h4>
                    <p class="text-[11px] rayon-text-muted">Jl. Raya Puncak No.38, Cisarua (Depan Royal Safari Garden).</p>
                    <div class="rayon-card-inner p-3 text-xs rayon-text-muted space-y-1">
                        <p>Sen-Sab: 08.00-20.00 | Min: 08.00-17.00</p>
                        <p>Digital printing cepat, banner, stiker, sablon DTF.</p>
                    </div>
                </div>
                <a href="https://maps.google.com/?q=Bintang+Print+Cisarua+Bogor" target="_blank" rel="noopener noreferrer" class="rayon-btn-secondary w-full py-2 text-xs">
                    Petunjuk Google Maps
                </a>
            </div>

            <div class="rayon-card rayon-card-interactive p-5 space-y-3 flex flex-col justify-between">
                <div class="space-y-2">
                    <h4 class="text-sm font-bold rayon-text-main">Bale Creatives Foto Copy</h4>
                    <p class="text-[11px] rayon-text-muted">Jl. Desa Cilember, Kemang Gede No. 99, Cisarua.</p>
                    <div class="rayon-card-inner p-3 text-xs rayon-text-muted space-y-1">
                        <p>07.00 &ndash; 20.00 WIB</p>
                        <p>Cetak foto, fotokopi berkas, dan kebutuhan ATK.</p>
                    </div>
                </div>
                <a href="https://maps.google.com/?q=Bale+Creatives+Cilember+Cisarua" target="_blank" rel="noopener noreferrer" class="rayon-btn-secondary w-full py-2 text-xs">
                    Petunjuk Google Maps
                </a>
            </div>

            <div class="rayon-card rayon-card-interactive p-5 space-y-3 flex flex-col justify-between">
                <div class="space-y-2">
                    <h4 class="text-sm font-bold rayon-text-main">Foto Copy Mentari</h4>
                    <p class="text-[11px] rayon-text-muted">Jl. Raya Puncak No.75, Cipayung Datar, Megamendung.</p>
                    <div class="rayon-card-inner p-3 text-xs rayon-text-muted space-y-1">
                        <p>Sen-Sab: 06.30-19.00 | Min: 12.00-19.00</p>
                        <p>Print, scan, lamaran kerja, agen transfer digital.</p>
                    </div>
                </div>
                <a href="https://maps.google.com/?q=Foto+Copy+Mentari+Cipayung+Megamendung" target="_blank" rel="noopener noreferrer" class="rayon-btn-secondary w-full py-2 text-xs">
                    Petunjuk Google Maps
                </a>
            </div>

            <div class="rayon-card rayon-card-interactive p-5 space-y-3 flex flex-col justify-between">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="text-sm font-bold rayon-text-main">PM Fotocopy &amp; Printing</h4>
                        <span class="rayon-badge rayon-badge-pill rayon-badge-danger text-[9px]">24 JAM</span>
                    </div>
                    <p class="text-[11px] rayon-text-muted">Jl. Raya Puncak KM 72, Gadog, Megamendung.</p>
                    <div class="rayon-card-inner p-3 text-xs rayon-text-muted space-y-1">
                        <p>Buka 24 Jam Nonstop</p>
                        <p>Solusi darurat cetak &amp; fotokopi malam hari.</p>
                        <p class="rayon-text-success font-semibold">0812-3600-6998</p>
                    </div>
                </div>
                <a href="https://maps.google.com/?q=PM+Fotocopy+Gadog+Megamendung" target="_blank" rel="noopener noreferrer" class="rayon-btn-secondary w-full py-2 text-xs">
                    Petunjuk Google Maps
                </a>
            </div>
        </div>
    </div>

    <!-- Seksi 4: Tabel Estimasi Harga Umum -->
    <div class="rayon-card p-6 space-y-4">
        <div>
            <h3 class="text-sm font-bold rayon-text-main">
                Perkiraan Kisaran Tarif Jasa Cetak &amp; Jilid (Wilayah Puncak - Cisarua)
            </h3>
            <p class="text-xs rayon-text-muted mt-0.5">
                *Tarif bersifat estimasi rata-rata umum. Harga asli dapat bervariasi sesuai jumlah halaman dan kebijakan masing-masing toko.
            </p>
        </div>

        <div class="rayon-table-wrap">
            <table class="rayon-table">
                <thead>
                    <tr>
                        <th>Jenis Layanan</th>
                        <th>Estimasi Kisaran Harga</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="font-semibold rayon-text-main">Fotokopi Hitam Putih (B/W)</td>
                        <td class="rayon-text-yellow font-semibold">Rp200 &ndash; Rp500 / lembar</td>
                        <td class="rayon-text-muted">Kertas A4 / Folio (F4)</td>
                    </tr>
                    <tr>
                        <td class="font-semibold rayon-text-main">Fotokopi Warna</td>
                        <td class="rayon-text-yellow font-semibold">Rp1.500 &ndash; Rp3.000 / lembar</td>
                        <td class="rayon-text-muted">Tergantung kepekatan warna</td>
                    </tr>
                    <tr>
                        <td class="font-semibold rayon-text-main">Print Dokumen Hitam Putih</td>
                        <td class="rayon-text-yellow font-semibold">Rp500 &ndash; Rp1.000 / lembar</td>
                        <td class="rayon-text-muted">Kertas standar HVS</td>
                    </tr>
                    <tr>
                        <td class="font-semibold rayon-text-main">Print Warna Teks / Gambar</td>
                        <td class="rayon-text-yellow font-semibold">Rp2.000 &ndash; Rp5.000 / lembar</td>
                        <td class="rayon-text-muted">Tergantung jenis kertas/gambar</td>
                    </tr>
                    <tr>
                        <td class="font-semibold rayon-text-main">Print Digital A3+</td>
                        <td class="rayon-text-yellow font-semibold">Rp2.500 &ndash; Rp5.000 / lembar</td>
                        <td class="rayon-text-muted">Umumnya brosur, poster, stiker</td>
                    </tr>
                    <tr>
                        <td class="font-semibold rayon-text-main">Laminating</td>
                        <td class="rayon-text-yellow font-semibold">Rp4.000 &ndash; Rp6.000 / lembar</td>
                        <td class="rayon-text-muted">Ukuran KTP hingga Folio</td>
                    </tr>
                    <tr>
                        <td class="font-semibold rayon-text-main">Jilid Mika / Lakban Standard</td>
                        <td class="rayon-text-yellow font-semibold">Rp5.000 &ndash; Rp15.000 / buku</td>
                        <td class="rayon-text-muted">Tergantung ketebalan berkas</td>
                    </tr>
                    <tr>
                        <td class="font-semibold rayon-text-main">Jilid Hard Cover</td>
                        <td class="rayon-text-yellow font-semibold">Rp25.000 &ndash; Rp50.000 / buku</td>
                        <td class="rayon-text-muted">Proses pengerjaan butuh waktu</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
