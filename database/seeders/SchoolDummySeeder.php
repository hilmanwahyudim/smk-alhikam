<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\ActivityPhoto;
use App\Models\IndustryPartner;
use App\Models\Major;
use App\Models\NewsPost;
use App\Models\SchoolSetting;
use App\Models\StudentWork;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SchoolDummySeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@smk-alhikam.me'],
            [
                'name' => 'Administrator SMK PLUS AL-HIKAM',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Bersihkan entri setting lama agar hanya ada satu profil resmi SMK PLUS AL-HIKAM
        SchoolSetting::query()->where('name', 'SMK AL HIKAM')->update(['name' => 'SMK PLUS AL-HIKAM']);

        SchoolSetting::query()->updateOrCreate(
            ['name' => 'SMK PLUS AL-HIKAM'],
            [
                'tagline' => 'PANJI TEKNO KARYA — Pandai Mengaji, Pandai Berteknologi, Terampil Berkarya',
                'founded_year' => 2016,
                'history' => 'SMK Plus Al-Hikam (NPSN 69955220, Terakreditasi "B" No. SK 477/BAN-SM/SK/2023) berada di bawah naungan Yayasan Pendidikan Islam Mohammad Aliyuddin Pondok Pesantren Al-Hikamussalafiyyah Sumedang. Dengan Program Wajib Mondok, sekolah mengintegrasikan pendidikan formal kejuruan (PPLG, Manajemen Perkantoran & Layanan Bisnis, serta Agribisnis Ternak) dengan pembinaan kepesantrenan seperti Tahfidz Al-Qur\'an, Tahsin, Muroja\'ah, dan Kitab Kuning.',
                'vision' => 'Terbentuknya generasi yang berilmu amaliah, beramal ilmiah, berakhlak karimah, berjiwa qur\'ani, bertaqwa dan berwawasan global.',
                'mission' => "1. Mendidik santri untuk memiliki kecakapan dalam ilmu sosial, ilmu pasti dan ilmu agama islam.\n2. Menanamkan nilai-nilai agama islam secara baik dan benar, sehingga tertanam secara mendalam dalam diri pribadi dan tercermin dalam sikap akhlaqul karimah.\n3. Menanamkan dan melestarikan Al-Qur'an baik hafalan, pemahaman maupun pengalaman sehingga selalu dapat mengikuti dan menyikapi perkembangan zaman.",
                'address' => 'Jl. Sukamantri No. 85, Kec. Tanjungkerta, Kab. Sumedang, Jawa Barat 45354 (Komplek 2 PP. Al-Hikamussalafiyyah)',
                'phone' => '+62 821 1787 2516',
                'email' => 'info@smk-alhikam.me',
                'logo_path' => '/images/dummy/logo-smk-alhikam.svg',
                'cbt_url' => 'https://ujiancbt.smk-alhikam.me',
                'elearning_url' => 'https://elarning.smk-alhikam.me',
                ...SchoolSetting::spmbDefaults(),
            ]
        );

        $majors = [
            [
                'name' => 'Pengembangan Perangkat Lunak & GIM',
                'code' => 'PPLG',
                'slug' => 'pplg',
                'summary' => 'Konsentrasi keahlian di bidang rekayasa web, aplikasi mobile, UI/UX design, basis data, IoT Smart Home, dan gim interaktif.',
                'description' => 'Program keahlian PPLG SMK Plus Al-Hikam membekali santri dengan keterampilan pemrograman web, aplikasi mobile, desain UI/UX, serta pelatihan kompetensi berkala dan praktik kerja lapangan berbasis industri teknologi.',
                'career_prospects' => "Full-Stack Web Developer\nMobile Application Developer\nUI/UX Designer\nIoT & Smart Home Technician\nGame Developer",
                'image_path' => '/images/dummy/major-pplg.svg',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Manajemen Perkantoran & Layanan Bisnis',
                'code' => 'MPLB',
                'slug' => 'mplb',
                'summary' => 'Konsentrasi keahlian administrasi perkantoran modern, tata kelola arsip digital, layanan pelanggan, dan manajemen bisnis.',
                'description' => 'Program keahlian MPLB mempersiapkan santri menjadi tenaga administrasi profesional yang terampil mengoperasikan sistem perkantoran digital, korespondensi bisnis, dan pelayanan prima.',
                'career_prospects' => "Staf Administrasi Perkantoran\nSekretaris & Asisten Eksekutif\nCustomer Service & Front Office\nArsiparis Digital\nWirausaha Jasa Bisnis",
                'image_path' => '/images/dummy/activity-1.svg',
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'name' => 'Agribisnis Ternak',
                'code' => 'AT',
                'slug' => 'agribisnis-ternak',
                'summary' => 'Konsentrasi keahlian budidaya ternak unggas dan ruminansia, manajemen pakan, kesehatan hewan, serta wirausaha agribisnis.',
                'description' => 'Program keahlian Agribisnis Ternak membekali santri dengan praktik langsung pengelolaan peternakan modern, pengendalian mutu pakan dan kandang, serta kemandirian ekonomi berbasis agribisnis.',
                'career_prospects' => "Teknisi Budidaya Peternakan\nManajer Kandang & Pakan\nPengusaha Agribisnis Ternak\nPenyuluh & Quality Control Ternak",
                'image_path' => '/images/dummy/news-1.svg',
                'is_featured' => false,
                'sort_order' => 3,
            ],
        ];

        Major::query()->whereNotIn('slug', ['pplg', 'mplb', 'agribisnis-ternak'])->delete();

        foreach ($majors as $major) {
            Major::query()->updateOrCreate(['slug' => $major['slug']], $major);
        }

        ActivityPhoto::query()
            ->whereIn('title', [
                'Bootcamp Pemrograman Web Laravel Kelas XI PPLG',
                'Kunjungan Industri ke Software House Nasional',
                'Pelatihan Jaringan Fiber Optik & Mikrotik',
                'Workshop UI/UX & Pengembangan Gim Edukasi',
                'Pekan Kreativitas & Expo Karya Siswa',
            ])
            ->orWhere('image_path', '/images/dummy/news-1.svg')
            ->delete();

        $photos = [
            [
                'title' => 'Tahfidz Al-Qur\'an & Setoran Hafalan',
                'category' => 'Keasramaan',
                'activity_date' => '2026-10-14',
                'description' => 'Program Wajib Mondok dengan metode pembelajaran hafalan Al-Qur\'an terarah dan efektif (Buku 9 Cara Cepat Menghafal Al-Qur\'an).',
                'image_path' => '/images/dummy/activity-1.svg',
            ],
            [
                'title' => 'Pembelajaran Kitab Kuning & Majelis Simaan',
                'category' => 'Keasramaan',
                'activity_date' => '2026-09-22',
                'description' => 'Kajian Nahwu Shorof, Fiqih, Tauhid, serta Majelis Simaan Al-Qur\'an rutin di lingkungan Pondok Pesantren Al-Hikamussalafiyyah.',
                'image_path' => '/images/dummy/activity-1.svg',
            ],
            [
                'title' => 'Sidang Laporan PKL, Fiber Optik & IoT Smart Home',
                'category' => 'Praktik Industri',
                'activity_date' => '2026-10-28',
                'description' => 'Presentasi laporan Praktik Kerja Lapangan dan praktik kompetensi kejuruan teknologi bersama pembimbing.',
                'image_path' => '/images/dummy/major-pplg.svg',
            ],
            [
                'title' => 'Praktikum Agribisnis Ternak & Ekstrakurikuler Pramuka',
                'category' => 'Kejuruan & Ekskul',
                'activity_date' => '2026-11-05',
                'description' => 'Kegiatan praktik langsung peternakan serta pembinaan karakter kedisiplinan melalui ekstrakurikuler Pramuka.',
                'image_path' => '/images/dummy/achievement-1.svg',
            ],
            [
                'title' => 'Praktik Administrasi Digital & Layanan Bisnis MPLB',
                'category' => 'Kejuruan',
                'activity_date' => '2026-11-12',
                'description' => 'Simulasi tata kelola arsip digital, korespondensi perkantoran, dan layanan bisnis modern santri konsentrasi MPLB.',
                'image_path' => '/images/dummy/major-tkj.svg',
            ],
            [
                'title' => 'Seminar Penguatan Karakter Qur\'ani & Kesiapan Industri',
                'category' => 'Seminar & Karakter',
                'activity_date' => '2026-11-18',
                'description' => 'Pembekalan kesiapan kerja dunia industri yang berpadu dengan akhlak mulia bagi santri kelas XII.',
                'image_path' => '/images/dummy/activity-1.svg',
            ],
        ];

        foreach ($photos as $photo) {
            ActivityPhoto::query()->updateOrCreate(['title' => $photo['title']], $photo);
        }

        Achievement::query()->whereIn('title', [
            'Lomba Kompetensi Siswa (LKS) Web Technologies',
            'Kompetisi Aplikasi Mobile Inovatif Pelajar',
            'LKS IT Network Systems Administration',
            'Hackathon Gim Edukasi Islami Pelajar',
        ])->delete();

        $achievements = [
            [
                'title' => 'Olimpiade PAI Nasional (OPLAIN)',
                'rank' => 'Juara 1',
                'level' => 'Nasional',
                'year' => 2025,
                'recipient' => 'Santri SMK Plus Al-Hikam',
                'description' => 'Meraih peringkat pertama pada ajang Olimpiade Pendidikan Agama Islam tingkat Nasional.',
                'image_path' => '/images/dummy/achievement-1.svg',
            ],
            [
                'title' => 'Indonesian Student Achievement Olympiad',
                'rank' => 'Medali Emas & Perak',
                'level' => 'Nasional',
                'year' => 2025,
                'recipient' => 'Tim Olimpiade SMK Plus Al-Hikam',
                'description' => 'Meraih Medali Emas dan Medali Perak pada ajang Indonesian Student Achievement Olympiad tingkat Nasional.',
                'image_path' => '/images/dummy/achievement-1.svg',
            ],
            [
                'title' => 'Lomba Menulis Sastra Tingkat Nasional',
                'rank' => 'Juara 1',
                'level' => 'Nasional',
                'year' => 2025,
                'recipient' => 'Santri SMK Plus Al-Hikam',
                'description' => 'Meraih Juara 1 kategori karya sastra pelajar tingkat Nasional.',
                'image_path' => '/images/dummy/news-1.svg',
            ],
            [
                'title' => 'Lomba UI/UX Design PT. Telkom Indonesia',
                'rank' => 'Delegasi & Prestasi Kejuruan',
                'level' => 'Provinsi',
                'year' => 2025,
                'recipient' => 'Siswa Konsentrasi PPLG',
                'description' => 'Berpartisipasi aktif dan mengukir prestasi pada kompetisi desain antarmuka UI/UX di PT. Telkom Indonesia.',
                'image_path' => '/images/dummy/major-pplg.svg',
            ],
            [
                'title' => 'Paduan Suara & Badminton O2SN',
                'rank' => 'Juara 2 & Juara 3',
                'level' => 'Kabupaten/Kota',
                'year' => 2025,
                'recipient' => 'Kontingen Kab. Sumedang',
                'description' => 'Meraih Juara 2 Paduan Suara dan Juara 3 Badminton O2SN tingkat Kabupaten Sumedang.',
                'image_path' => '/images/dummy/activity-1.svg',
            ],
            [
                'title' => 'MSQ Tingkat Kecamatan Tanjungkerta',
                'rank' => 'Juara 2',
                'level' => 'Kabupaten/Kota',
                'year' => 2025,
                'recipient' => 'Tim MSQ SMK Plus Al-Hikam',
                'description' => 'Meraih Juara 2 Musabaqah Syarhil Qur\'an (MSQ) tingkat Kecamatan Tanjungkerta.',
                'image_path' => '/images/dummy/achievement-1.svg',
            ],
        ];

        foreach ($achievements as $achievement) {
            Achievement::query()->updateOrCreate(
                ['title' => $achievement['title'], 'year' => $achievement['year']],
                $achievement
            );
        }

        NewsPost::query()->whereIn('slug', [
            'ppdb-tahun-ajaran-2027-2028-dibuka',
            'siswa-pplg-raih-juara-1-lks-web-technologies',
            'workshop-industry-readiness-software-engineering',
        ])->delete();

        $posts = [
            [
                'title' => 'SPMB Tahun Ajaran 2027-2028 SMK Plus Al-Hikam Resmi Dibuka',
                'slug' => 'spmb-tahun-ajaran-2027-2028-resmi-dibuka',
                'type' => 'announcement',
                'excerpt' => 'Sistem Penerimaan Murid Baru (SPMB) Tahun Ajaran 2027-2028 dibuka dalam 3 gelombang untuk konsentrasi keahlian PPLG, MPLB, dan Agribisnis Ternak.',
                'content' => "SMK Plus Al-Hikam (Terakreditasi \"B\" • NPSN 69955220) membuka Sistem Penerimaan Murid Baru (SPMB) Tahun Ajaran 2027-2028.\n\nJadwal Pendaftaran & Tes Seleksi:\n- Gelombang 1: 01 November 2026 s.d. 31 Januari 2027 (Tes Seleksi: 01 Februari 2027, 08.00 WIB s.d. selesai)\n- Gelombang 2: 02 Februari 2027 s.d. 28 April 2027 (Tes Seleksi: 28 April 2027, 08.00 WIB s.d. selesai)\n- Gelombang 3: 29 April 2027 s.d. 01 Juni 2027 (Tes Seleksi: 01 Juni 2027, 08.00 WIB s.d. selesai)\n\nSyarat Pendaftaran (Fotocopy berkas masing-masing 2 lembar): Mengisi formulir pendaftaran (bit.ly/pendaftaran-smkalhikam), Fc. Akta Kelahiran, Fc. Kartu Keluarga, Fc. KTP Orang Tua, Fc. Ijazah dilegalisir, Fc. NISN, dan Fc. Rapor Semester Akhir dilegalisir.\n\nNarahubung: M Taufik H, S.Pd (+62 821 1787 2516) dan Amelisa (+62 813 1862 7177).",
                'thumbnail_path' => '/images/dummy/news-1.svg',
                'status' => 'published',
                'published_at' => '2026-11-28 08:00:00',
            ],
            [
                'title' => 'Program Wajib Mondok & Tahfidz Al-Qur\'an di PP. Al-Hikamussalafiyyah',
                'slug' => 'program-wajib-mondok-dan-tahfidz-al-quran',
                'type' => 'news',
                'excerpt' => 'Seluruh siswa/i SMK Plus Al-Hikam menempati asrama Pondok Pesantren Al-Hikamussalafiyyah untuk pembinaan Tahfidz, Tahsin, Muroja\'ah, dan Kitab Kuning.',
                'content' => "SMK Plus Al-Hikam mengintegrasikan pendidikan formal kejuruan dengan Program Wajib Mondok di Pondok Pesantren Al-Hikamussalafiyyah Sumedang.\n\nProgram unggulan kepesantrenan meliputi Tahfidz Al-Qur'an (didukung Buku 9 Cara Cepat Menghafal Al-Qur'an karya KH. Sa'dulloh, SQ.), Tahsin, Muroja'ah, Kitab Kuning, Khitobah, Simaan Al-Qur'an, Majelis Dzikir, Majelis Al Barzanji, dan Bahtsul Masail.",
                'thumbnail_path' => '/images/dummy/activity-1.svg',
                'status' => 'published',
                'published_at' => '2026-11-20 10:30:00',
            ],
            [
                'title' => 'Program Beasiswa Prestasi, Tahfidz & Afirmasi Pendidikan',
                'slug' => 'program-beasiswa-prestasi-tahfidz-afirmasi',
                'type' => 'announcement',
                'excerpt' => 'Tersedia program beasiswa bagi calon murid berprestasi akademik, hafalan Al-Qur\'an, dan afirmasi pendidikan.',
                'content' => "Sebagai bentuk komitmen mencetak generasi Qur'ani yang terampil berkarya, SMK Plus Al-Hikam menyediakan 3 jalur beasiswa:\n1. Beasiswa Prestasi Akademik\n2. Beasiswa Tahfidz Al-Qur'an\n3. Beasiswa Afirmasi Pendidikan\n\nInformasi ketentuan beasiswa dapat dikonsultasikan langsung di Kantor SMK Plus Al-Hikam (Komplek 2 PP. Al-Hikamussalafiyyah) setiap hari pukul 08.00–16.00 WIB.",
                'thumbnail_path' => '/images/dummy/achievement-1.svg',
                'status' => 'published',
                'published_at' => '2026-11-18 09:00:00',
            ],
            [
                'title' => 'Jadwal Pelaksanaan Ujian Berbasis Komputer (CBT) Semester Ganjil',
                'slug' => 'jadwal-ujian-cbt-semester-ganjil',
                'type' => 'announcement',
                'excerpt' => 'Seluruh siswa diharapkan memastikan akun portal ujian CBT aktif sebelum pelaksanaan penilaian akhir semester.',
                'content' => "Penilaian Akhir Semester Ganjil akan dilaksanakan menggunakan platform Ujian CBT SMK Plus Al-Hikam.\n\nSiswa diimbau melakukan uji coba login terlebih dahulu melalui portal https://ujiancbt.smk-alhikam.me sesuai jadwal masing-masing kelas.",
                'thumbnail_path' => '/images/dummy/news-1.svg',
                'status' => 'published',
                'published_at' => '2026-11-15 07:30:00',
            ],
            [
                'title' => 'Rencana Kalender Akademik Semester Genap (Draf Internal)',
                'slug' => 'rencana-kalender-akademik-semester-genap',
                'type' => 'announcement',
                'excerpt' => 'Draf jadwal kegiatan belajar mengajar dan praktik kerja lapangan semester genap.',
                'content' => 'Dokumen internal untuk penyelarasan jadwal guru dan wali kelas sebelum dipublikasikan secara resmi.',
                'thumbnail_path' => '/images/dummy/news-1.svg',
                'status' => 'draft',
                'published_at' => null,
            ],
        ];

        foreach ($posts as $post) {
            NewsPost::query()->updateOrCreate(['slug' => $post['slug']], $post);
        }

        Teacher::query()->whereIn('name', [
            'Drs. H. Abdullah Karim, M.Pd.',
            'Rizki Ramadhan, S.Kom., M.T.',
            'Siti Nurhaliza, S.T.',
            'Fajar Nugroho, S.Sn.',
        ])->delete();

        $teachers = [
            [
                'name' => 'KH. Muhammad Aliyuddin',
                'position' => 'Sesepuh Pesantren',
                'subject' => 'Pondok Pesantren Al-Hikamussalafiyyah',
                'bio' => 'Sesepuh Pondok Pesantren Al-Hikamussalafiyyah yang membimbing nilai keislaman dan karakter santri.',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 1,
            ],
            [
                'name' => 'KH. Sa\'dulloh, SQ.',
                'position' => 'Pimpinan Pesantren',
                'subject' => 'Tahfidz Al-Qur\'an (Metode 9 Cara Cepat)',
                'bio' => 'Pimpinan Pondok Pesantren Al-Hikamussalafiyyah sekaligus penulis Buku 9 Cara Cepat Menghafal Al-Qur\'an.',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 2,
            ],
            [
                'name' => 'M Ali Nurdin, S.Psi.I., M.Pd',
                'position' => 'Kepala Sekolah',
                'subject' => 'Manajemen Pendidikan & Kepemimpinan',
                'bio' => 'Kepala SMK Plus Al-Hikam yang mengarahkan integrasi pendidikan vokasi dan kepesantrenan.',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 3,
            ],
            [
                'name' => 'Irfan Tuhaebi, S.E',
                'position' => 'Wk. Bid. Kurikulum',
                'subject' => 'Pengembangan Kurikulum Kejuruan',
                'bio' => 'Mengelola penyelarasan kurikulum nasional dan kurikulum kepesantrenan di SMK Plus Al-Hikam.',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 4,
            ],
            [
                'name' => 'Sarif Hidayatulloh, S.Pd.I',
                'position' => 'Wk. Bid. Hubin',
                'subject' => 'Hubungan Industri & PKL',
                'bio' => 'Membina kemitraan dunia usaha/industri dan pelaksanaan Praktik Kerja Lapangan (PKL) siswa.',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 5,
            ],
            [
                'name' => 'Abdul Haris Herdiana, S.Pd.',
                'position' => 'Kepala Jurusan',
                'subject' => 'Konsentrasi Keahlian',
                'bio' => 'Membimbing pengembangan kompetensi kejuruan dan kesiapan kerja lulusan.',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 6,
            ],
            [
                'name' => 'M Taufik Hidayah, S.Pd.',
                'position' => 'Kepala Tata Usaha & Panitia SPMB',
                'subject' => 'Administrasi & Layanan SPMB',
                'bio' => 'Koordinator tata usaha dan narahubung resmi Sistem Penerimaan Murid Baru (SPMB).',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 7,
            ],
            [
                'name' => 'M Basry Gaffar, S.Kom',
                'position' => 'Tenaga Pendidik Produktif',
                'subject' => 'Pengembangan Perangkat Lunak & GIM',
                'bio' => 'Pengajar kejuruan bidang rekayasa perangkat lunak dan teknologi informasi.',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 8,
            ],
        ];

        foreach ($teachers as $teacher) {
            Teacher::query()->updateOrCreate(['name' => $teacher['name']], $teacher);
        }

        $majorsBySlug = Major::query()->pluck('id', 'slug');

        $studentWorks = [
            [
                'title' => 'Aplikasi Manajemen Hafalan & Absensi Santri',
                'slug' => 'aplikasi-manajemen-hafalan-absensi-santri',
                'major_id' => $majorsBySlug['pplg'] ?? null,
                'student_name' => 'Ahmad Fauzan & Tim XII PPLG',
                'class_year' => 'XII PPLG / 2026',
                'summary' => 'Aplikasi web untuk pencatatan setoran tahfidz, muroja\'ah harian, serta rekap kehadiran santri asrama secara terintegrasi.',
                'description' => 'Dikembangkan oleh santri konsentrasi keahlian PPLG SMK Plus Al-Hikam untuk memudahkan musyrif dan wali santri memantau capaian hafalan Al-Qur\'an, target juz, serta kedisiplinan absensi harian di lingkungan Pondok Pesantren Al-Hikamussalafiyyah.',
                'image_path' => '/images/dummy/major-pplg.svg',
                'project_url' => 'https://smk-alhikam.me',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Sistem Arsip Digital Surat Menyurat Sekolah',
                'slug' => 'sistem-arsip-digital-surat-menyurat-sekolah',
                'major_id' => $majorsBySlug['mplb'] ?? null,
                'student_name' => 'Siti Rahmawati & Tim XII MPLB',
                'class_year' => 'XII MPLB / 2026',
                'summary' => 'Tata kelola penomoran otomatis, indeks klasifikasi arsip, dan disposisi surat masuk-keluar sekolah berbasis katalog digital.',
                'description' => 'Karya terapan siswa konsentrasi Manajemen Perkantoran & Layanan Bisnis (MPLB) yang menyusun standar operasional administrasi tata naskah dinas sekolah, pencarian arsip cepat, serta rekap laporan surat bulanan.',
                'image_path' => '/images/dummy/activity-1.svg',
                'project_url' => null,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Monitoring Pakan & Ternak Berbasis Catatan Digital',
                'slug' => 'monitoring-pakan-ternak-berbasis-catatan-digital',
                'major_id' => $majorsBySlug['agribisnis-ternak'] ?? null,
                'student_name' => 'Rizki Maulana & Tim XII AT',
                'class_year' => 'XII Agribisnis Ternak / 2026',
                'summary' => 'Pencatatan digital jadwal ransum pakan, pertumbuhan bobot ternak, serta pemantauan kesehatan kandang praktik sekolah.',
                'description' => 'Dirancang oleh santri konsentrasi Agribisnis Ternak untuk mendukung efisiensi pengelolaan kandang praktik melalui pencatatan rasio konversi pakan (FCR), jadwal vaksinasi, dan evaluasi hasil panen secara berkala.',
                'image_path' => '/images/dummy/news-1.svg',
                'project_url' => null,
                'is_featured' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($studentWorks as $work) {
            StudentWork::query()->updateOrCreate(['slug' => $work['slug']], $work);
        }

        $industryPartners = [
            [
                'name' => 'PT. Telkom Indonesia (Witel Bandung)',
                'sector' => 'Telekomunikasi & Infrastruktur Digital',
                'major_focus' => 'PPLG',
                'city' => 'Bandung',
                'logo_path' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'CV. Nusantara Digital Studio',
                'sector' => 'Software House & Pengembangan Aplikasi',
                'major_focus' => 'PPLG',
                'city' => 'Bandung',
                'logo_path' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Bank BJB Cabang Sumedang',
                'sector' => 'Perbankan & Layanan Keuangan',
                'major_focus' => 'MPLB',
                'city' => 'Sumedang',
                'logo_path' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Kantor Kecamatan Tanjungkerta',
                'sector' => 'Administrasi Pemerintahan & Pelayanan Publik',
                'major_focus' => 'MPLB',
                'city' => 'Sumedang',
                'logo_path' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'PT. Charoen Pokphand Jaya Farm',
                'sector' => 'Agribisnis & Pembibitan Unggas Modern',
                'major_focus' => 'Agribisnis Ternak',
                'city' => 'Sumedang',
                'logo_path' => null,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'KPS Tanjungsari Sumedang',
                'sector' => 'Peternakan Ruminansia & Koperasi Susu',
                'major_focus' => 'Agribisnis Ternak',
                'city' => 'Sumedang',
                'logo_path' => null,
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($industryPartners as $partner) {
            IndustryPartner::query()->updateOrCreate(['name' => $partner['name']], $partner);
        }

        $testimonials = [
            [
                'name' => 'Muhammad Fajar Sidik',
                'role' => 'Alumni PPLG 2024 • Junior Web Developer',
                'quote' => 'Belajar di SMK Plus Al-Hikam membuat saya punya bekal ganda: terbiasa membangun proyek web dan UI/UX saat PKL, sekaligus menjaga hafalan Al-Qur\'an dan kedisiplinan pesantren.',
                'photo_path' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Hj. Siti Aminah',
                'role' => 'Wali Santri Kelas XII MPLB',
                'quote' => 'Sebagai orang tua, saya sangat tenang menitipkan anak di Program Wajib Mondok SMK Plus Al-Hikam. Akhlaknya terjaga, ibadahnya tertib, dan keterampilan administrasi digitalnya sangat siap untuk dunia kerja.',
                'photo_path' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Rendi Kurniawan',
                'role' => 'Alumni Agribisnis Ternak 2023 • Wirausaha Peternakan',
                'quote' => 'Praktikum langsung di kandang sekolah dan pengalaman PKL di mitra industri memberi saya kepercayaan diri untuk merintis usaha budidaya ternak mandiri setelah lulus.',
                'photo_path' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['name' => $testimonial['name'], 'role' => $testimonial['role']],
                $testimonial
            );
        }
    }
}
