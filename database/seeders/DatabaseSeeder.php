<?php

namespace Database\Seeders;

use App\Models\BkPost;
use App\Models\Member;
use App\Models\Photocopy;
use App\Models\PiketLog;
use App\Models\PulangBareng;
use App\Models\PulangComment;
use App\Models\SanctionTask;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin & Contoh Siswa
        User::updateOrCreate(
            ['email' => 'admin@rayon.com'],
            [
                'name' => 'Pengurus Rayon Cisarua 7',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa@rayon.com'],
            [
                'name' => 'Adinda Firly Septyani',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
            ]
        );

        // 2. Data Asli 44 Anggota Rayon Cisarua 7 (Sesuai Jadwal Spreadsheet)
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $students = [
            // --- 36 Siswa Kelas X & XI (Jadwal Piket Asli) ---
            ['nis' => '12611600', 'name' => 'Fathimah Asyi', 'piket_day' => 'Rabu', 'is_pkl' => false],
            ['nis' => '12611491', 'name' => 'Anifa Azka Azkiani', 'piket_day' => 'Senin', 'is_pkl' => false],
            ['nis' => '12510887', 'name' => 'Carvidya Nerlita', 'piket_day' => 'Senin', 'is_pkl' => false],
            ['nis' => '12611645', 'name' => 'Indriyani Rahmana Putri', 'piket_day' => 'Rabu', 'is_pkl' => false],
            ['nis' => '12611672', 'name' => 'Khadavi Jamaludin Tsaqib', 'piket_day' => 'Jumat', 'is_pkl' => false],
            ['nis' => '12611437', 'name' => 'Adinda Firly Septyani', 'piket_day' => 'Senin', 'is_pkl' => false],
            ['nis' => '12611520', 'name' => 'Azkayra Nadia Mulya', 'piket_day' => 'Selasa', 'is_pkl' => false],
            ['nis' => '12611532', 'name' => 'Bustan Ibadir Rahman', 'piket_day' => 'Selasa', 'is_pkl' => false],
            ['nis' => '12510888', 'name' => 'Catur Khaila Fahira', 'piket_day' => 'Selasa', 'is_pkl' => false],
            ['nis' => '12611545', 'name' => 'Daffa Oktaviansyah Pramudya', 'piket_day' => 'Rabu', 'is_pkl' => false],
            ['nis' => '12611590', 'name' => 'Faizha Adhyla Al Husna', 'piket_day' => 'Selasa', 'is_pkl' => false],
            ['nis' => '12611641', 'name' => 'Ihsanudin Al Zikri', 'piket_day' => 'Kamis', 'is_pkl' => false],
            ['nis' => '12611667', 'name' => 'Keiyla Anandia Putri', 'piket_day' => 'Kamis', 'is_pkl' => false],
            ['nis' => '12611799', 'name' => 'Muhammad Dido Pratama', 'piket_day' => 'Senin', 'is_pkl' => false],
            ['nis' => '12511169', 'name' => 'Muhammad Faisal Firmansyah', 'piket_day' => 'Senin', 'is_pkl' => false],
            ['nis' => '12611750', 'name' => 'Muhamad Fathir Al Fahrezy', 'piket_day' => 'Rabu', 'is_pkl' => false],
            ['nis' => '12611690', 'name' => 'M Nabani Almatiinu Bastian', 'piket_day' => 'Senin', 'is_pkl' => false],
            ['nis' => '12611833', 'name' => 'Muhammad Nursandy', 'piket_day' => 'Selasa', 'is_pkl' => false],
            ['nis' => '12611834', 'name' => 'Muhammad Panji Airlangga', 'piket_day' => 'Rabu', 'is_pkl' => false],
            ['nis' => '12611763', 'name' => 'Muhamad Ramadylan Pratama Noor', 'piket_day' => 'Kamis', 'is_pkl' => false],
            ['nis' => '12511131', 'name' => 'Muhamad Rizki Akbar', 'piket_day' => 'Kamis', 'is_pkl' => false],
            ['nis' => '12611851', 'name' => 'Muhammad Salman Adri Alfarizi', 'piket_day' => 'Kamis', 'is_pkl' => false],
            ['nis' => '12611774', 'name' => 'Muhamad Sukma Dirja Wijaya', 'piket_day' => 'Jumat', 'is_pkl' => false],
            ['nis' => '12511137', 'name' => 'Muhamad Zahran Habibi', 'piket_day' => 'Jumat', 'is_pkl' => false],
            ['nis' => '12511061', 'name' => 'Marisa Nalinski', 'piket_day' => 'Rabu', 'is_pkl' => false],
            ['nis' => '12611716', 'name' => 'Meisya Andara Putri', 'piket_day' => 'Kamis', 'is_pkl' => false],
            ['nis' => '12611728', 'name' => 'Mohamad Syahbani Ghifari', 'piket_day' => 'Selasa', 'is_pkl' => false],
            ['nis' => '12511276', 'name' => 'Pandu Satria Permana', 'piket_day' => 'Selasa', 'is_pkl' => false],
            ['nis' => '12511283', 'name' => 'Puti Fazrin Rahmatyani', 'piket_day' => 'Kamis', 'is_pkl' => false],
            ['nis' => '12611971', 'name' => 'Salsabila Asifa', 'piket_day' => 'Senin', 'is_pkl' => false],
            ['nis' => '12611974', 'name' => 'Satria Anargya Putra', 'piket_day' => 'Jumat', 'is_pkl' => false],
            ['nis' => '12612006', 'name' => 'Siti Nur Atriayati', 'piket_day' => 'Jumat', 'is_pkl' => false],
            ['nis' => '12612011', 'name' => 'Siti Quin Syachanum Irawan', 'piket_day' => 'Jumat', 'is_pkl' => false],
            ['nis' => '12511399', 'name' => 'Vandjalu Gani Albar', 'piket_day' => 'Rabu', 'is_pkl' => false],
            ['nis' => '12612050', 'name' => 'Wildan', 'piket_day' => 'Senin', 'is_pkl' => false],
            ['nis' => '12612062', 'name' => 'Zaidan Alfath Kautsar', 'piket_day' => 'Jumat', 'is_pkl' => false],

            // --- 8 Siswa Kelas XII (Sudah Kembali Sekolah Normal / Pasca-PKL) ---
            ['nis' => '12410299', 'name' => 'Gamma Alfatah', 'piket_day' => 'Senin', 'is_pkl' => false, 'is_xii' => true],
            ['nis' => '12410471', 'name' => 'Muhamad Salman Al-Farizi', 'piket_day' => 'Selasa', 'is_pkl' => false, 'is_xii' => true],
            ['nis' => '12410494', 'name' => 'Muhammad Alfan Agfa Rizky', 'piket_day' => 'Rabu', 'is_pkl' => false, 'is_xii' => true],
            ['nis' => '12410515', 'name' => 'Muhammad Faiz Afriza Kurniansyah', 'piket_day' => 'Kamis', 'is_pkl' => false, 'is_xii' => true],
            ['nis' => '12410521', 'name' => 'Muhammad Fathar Al Arsy', 'piket_day' => 'Jumat', 'is_pkl' => false, 'is_xii' => true],
            ['nis' => '12410525', 'name' => 'Muhammad Fedi Jaelani', 'piket_day' => 'Senin', 'is_pkl' => false, 'is_xii' => true],
            ['nis' => '12410578', 'name' => "Nadia Muholahtul Baedo'A", 'piket_day' => 'Selasa', 'is_pkl' => false, 'is_xii' => true],
            ['nis' => '12410704', 'name' => 'Shesa Davina Putri', 'piket_day' => 'Rabu', 'is_pkl' => false, 'is_xii' => true],
        ];

        foreach ($students as $student) {
            $member = Member::updateOrCreate(
                ['nis' => $student['nis']],
                [
                    'name' => $student['name'],
                    'piket_day' => $student['piket_day'],
                    'is_pkl' => $student['is_pkl'],
                    'sanction_active' => false,
                    'sanction_until' => null,
                ]
            );

            $note = isset($student['is_xii'])
                ? 'Aktif Sekolah / KBM Normal (Pasca-PKL - jadwal piket menyusul)'
                : 'Hadir tepat waktu dan menyelesaikan piket area rayon';

            PiketLog::updateOrCreate(
                ['member_id' => $member->id, 'date' => $today],
                ['status' => 'Hadir', 'notes' => $note]
            );

            // Buat akun login otomatis untuk setiap siswa (email sekolah & password awal = NIS)
            $studentEmail = Str::slug($member->name, '') . '@smkwikrama.sch.id';
            User::updateOrCreate(
                ['email' => $studentEmail],
                [
                    'name' => $member->name,
                    'password' => Hash::make($member->nis),
                    'role' => 'siswa',
                ]
            );
        }

        // 2b. Daftar Tugas Sanksi Default
        $defaultTasks = [
            ['name' => 'Menyapu Koridor & Buang Sampah Rayon', 'duration_days' => 7],
            ['name' => 'Membersihkan Ruang Rayon & Rak Sepatu', 'duration_days' => 7],
            ['name' => 'Merapikan Meja, Kursi & Jendela Rayon', 'duration_days' => 7],
        ];
        foreach ($defaultTasks as $task) {
            SanctionTask::firstOrCreate(['name' => $task['name']], $task);
        }

        // 3. Ruang Pulang Bareng
        $siswaUser = User::where('email', 'siswa@rayon.com')->first();
        PulangBareng::create([
            'user_id' => $siswaUser ? $siswaUser->id : null,
            'student_name' => 'Adinda Firly Septyani',
            'date' => $today,
            'jam_pulang' => '16:00',
            'titik_kumpul' => 'Gerbang Utama Wikrama',
            'tujuan' => 'Cisarua Atas (Pasar Cisarua)',
        ]);

        PulangBareng::create([
            'user_id' => null,
            'student_name' => 'Muhammad Faisal Firmansyah',
            'date' => $today,
            'jam_pulang' => '16:00',
            'titik_kumpul' => 'Halte Bus Kuntum',
            'tujuan' => 'Megamendung (Cipayung)',
        ]);

        PulangBareng::create([
            'user_id' => null,
            'student_name' => 'Muhammad Panji Airlangga',
            'date' => $today,
            'jam_pulang' => '17:30',
            'titik_kumpul' => 'Gerbang Wikrama',
            'tujuan' => 'Cisarua (Simpang Citeko)',
        ]);

        // 4. Diskusi Lalu Lintas & Angkot
        PulangComment::create([
            'author_name' => 'Faisal (Pengurus Piket)',
            'traffic_status' => 'Padat',
            'date' => $today,
            'comment' => 'Info rute: Tajur arah Ciawi padat di sekitar Ramayana Tajur karena antrean angkot ngetem. Rombongan 16:00 kumpul tepat waktu ya.',
        ]);

        PulangComment::create([
            'author_name' => 'Panji (Rayon Cis 7)',
            'traffic_status' => 'Lancar',
            'date' => $today,
            'comment' => 'Selepas simpang Ciawi ke arah Gadog terpantau lancar jaya, belum ada tanda-tanda one-way.',
        ]);

        PulangComment::create([
            'author_name' => 'Fathir',
            'traffic_status' => 'One Way',
            'date' => $today,
            'comment' => 'Info dari polantas Ciawi: Jalur Puncak normal 2 arah untuk sore ini. Angkot 02A biru banyak di simpang Ciawi.',
        ]);

        // 5. Bimbingan Konseling Posts
        BkPost::create([
            'type' => 'ARTICLE',
            'title' => 'Strategi Manajemen Waktu: Keseimbangan Tugas Kejuruan & Kedisiplinan Piket',
            'content' => 'Di SMK Wikrama, kedisiplinan dan tanggung jawab adalah nilai utama. Siswa yang mampu membagi waktu antara penuntasan projek kejuruan, piket kebersihan rayon, dan istirahat berkualitas akan terbentuk menjadi pribadi profesional yang siap kerja. Jangan menunda tugas piket, jadikan tanggung jawab ini sebagai latihan integritas harian!',
            'author' => 'Ibu Dra. Hj. Ratna, M.Pd (Guru BK)',
            'category' => 'Tips Belajar & Karakter',
            'status' => 'Dipublikasikan',
        ]);

        BkPost::create([
            'type' => 'ARTICLE',
            'title' => 'Mengenali Burnout & Menjaga Kesehatan Mental Remaja',
            'content' => 'Tuntutan deadline sertifikasi kejuruan terkadang memicu stres pada siswa. Kenali tanda-tanda kelelahan mental: susah tidur, hilangnya motivasi, dan mudah cemas. Bicarakan kendala dengan Guru BK atau teman sejawat di rayon. Ruang BK selalu terbuka untuk kalian tanpa penghakiman.',
            'author' => 'Ibu Dra. Hj. Ratna, M.Pd (Guru BK)',
            'category' => 'Kesehatan Mental',
            'status' => 'Dipublikasikan',
        ]);

        BkPost::create([
            'type' => 'ARTICLE',
            'title' => 'Panduan Parenting: Komunikasi Positif Orang Tua & Anak Menjelang PKL',
            'content' => 'Memasuki masa Praktek Kerja Lapangan (PKL), siswa membutuhkan dukungan mental yang kokoh dari lingkungan rumah. Orang tua diharapkan dapat memberikan apresiasi dan ruang diskusi terbuka mengenai pengalaman harian anak di industri, serta memantau kesehatan fisik putra-putrinya.',
            'author' => 'Ibu Dra. Hj. Ratna, M.Pd (Guru BK)',
            'category' => 'Parenting',
            'status' => 'Dipublikasikan',
        ]);

        // 6. Tempat Fotokopi Sekitar
        Photocopy::create([
            'name' => 'Fotokopi Barokah Jaya Wikrama',
            'distance' => '150 meter dari gerbang Wikrama',
            'hours' => '06:00 - 21:00 WIB',
            'map_url' => 'https://maps.google.com/?q=Fotokopi+Barokah+Jaya+Sindangsari+Bogor',
            'price_list' => [
                ['service' => 'Fotokopi Hitam Putih (B/W)', 'price' => 'Rp 250 / lembar', 'note' => 'Kertas 75gsm A4/F4'],
                ['service' => 'Print Hitam Putih', 'price' => 'Rp 500 / lembar', 'note' => 'Cocok untuk laporan & modul'],
                ['service' => 'Print Warna', 'price' => 'Rp 1.000 / lembar', 'note' => 'Kualitas tajam inkjet'],
                ['service' => 'Jilid Lakban Biasa', 'price' => 'Rp 3.000 / buku', 'note' => 'Termasuk mika transparan'],
                ['service' => 'Jilid Spiral Plastik', 'price' => 'Rp 8.000 / buku', 'note' => 'Rapi untuk portofolio'],
                ['service' => 'Laminating Pres', 'price' => 'Rp 4.000 / lembar', 'note' => 'Tahan air & rapi'],
            ],
        ]);

        Photocopy::create([
            'name' => 'Digital Print Fast Tajur',
            'distance' => '400 meter dari SMK Wikrama',
            'hours' => '07:00 - 22:00 WIB',
            'map_url' => 'https://maps.google.com/?q=Digital+Print+Fast+Tajur+Bogor',
            'price_list' => [
                ['service' => 'Fotokopi Hitam Putih', 'price' => 'Rp 300 / lembar', 'note' => 'Kecepatan tinggi mesin laser'],
                ['service' => 'Print Warna Glossy/Art Paper', 'price' => 'Rp 2.000 / lembar', 'note' => 'Kertas tebal 150gsm'],
                ['service' => 'Jilid Hardcover / Skripsi', 'price' => 'Rp 25.000 / buku', 'note' => 'Emboss foil emas'],
                ['service' => 'Jilid Softcover Mika', 'price' => 'Rp 5.000 / buku', 'note' => 'Paling laris untuk tugas siswa'],
                ['service' => 'Print Poster / Infografis A3', 'price' => 'Rp 6.000 / lembar', 'note' => 'Bahan art karton'],
            ],
        ]);

        Photocopy::create([
            'name' => 'Wikrama Mart & Student Copy Center',
            'distance' => '0 meter (Area Dalam Sekolah Wikrama)',
            'hours' => '06:45 - 16:30 WIB',
            'map_url' => 'https://maps.google.com/?q=SMK+Wikrama+Bogor',
            'price_list' => [
                ['service' => 'Fotokopi Hitam Putih Khusus Siswa', 'price' => 'Rp 200 / lembar', 'note' => 'Subsidi pelajar Wikrama'],
                ['service' => 'Print Dokumen Tugas', 'price' => 'Rp 500 / lembar', 'note' => 'Langsung dari flashdisk/HP'],
                ['service' => 'Print Warna Dokumen', 'price' => 'Rp 800 / lembar', 'note' => 'Hemat khusus tugas'],
                ['service' => 'Jilid Mika Sederhana', 'price' => 'Rp 2.500 / buku', 'note' => 'Praktis untuk lembar kerja'],
                ['service' => 'Kertas Folio Bergaris', 'price' => 'Rp 500 / 2 lembar', 'note' => 'Sedia di kasir'],
            ],
        ]);
    }
}