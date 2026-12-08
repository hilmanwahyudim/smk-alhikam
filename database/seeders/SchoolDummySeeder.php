<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\ActivityPhoto;
use App\Models\Major;
use App\Models\NewsPost;
use App\Models\SchoolSetting;
use App\Models\Teacher;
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
                'name' => 'Administrator SMK AL HIKAM',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        SchoolSetting::query()->updateOrCreate(
            ['name' => 'SMK AL HIKAM'],
            [
                'tagline' => 'Unggul dalam Teknologi, Berakhlak Mulia',
                'founded_year' => 2012,
                'history' => 'Didirikan pada tahun 2012, SMK AL HIKAM hadir untuk menjawab kebutuhan pendidikan vokasi yang memadukan penguasaan rekayasa perangkat lunak modern dengan pembinaan karakter islami. Sejak awal berdiri, sekolah ini terus bermitra dengan industri teknologi dan mengembangkan ekosistem belajar digital.',
                'vision' => 'Menjadi Sekolah Menengah Kejuruan unggul yang melahirkan talenta teknologi kompeten, inovatif, dan berakhlak mulia.',
                'mission' => "1. Menyelenggarakan pembelajaran berbasis proyek nyata dan standar industri.\n2. Membina karakter siswa yang disiplin, amanah, dan kolaboratif.\n3. Mengintegrasikan platform digital CBT dan E-Learning dalam proses belajar mengajar.",
                'address' => 'Jl. Pendidikan No. 45, Kota Malang, Jawa Timur',
                'phone' => '(0341) 555-0192',
                'email' => 'info@smk-alhikam.me',
                'logo_path' => '/images/dummy/logo-smk-alhikam.svg',
                'cbt_url' => 'https://ujiancbt.smk-alhikam.me',
                'elearning_url' => 'https://elarning.smk-alhikam.me',
            ]
        );

        $majors = [
            [
                'name' => 'Pengembangan Perangkat Lunak dan Gim',
                'code' => 'PPLG',
                'slug' => 'pplg',
                'summary' => 'Kompetensi keahlian unggulan yang berfokus pada rekayasa web, aplikasi mobile, basis data, dan pengembangan gim interaktif.',
                'description' => 'Program Keahlian PPLG SMK AL HIKAM membekali siswa dengan keterampilan full-stack web development, mobile app development, UI/UX design, serta arsitektur cloud dan pengujian perangkat lunak berbasis proyek industri.',
                'career_prospects' => "Full-Stack Web Developer\nMobile Application Developer\nUI/UX Designer\nSoftware Quality Assurance\nGame Developer",
                'image_path' => '/images/dummy/major-pplg.svg',
                'is_featured' => true,
                'sort_order' => 1,
            ],
        ];

        Major::query()->whereNotIn('slug', ['pplg'])->delete();

        foreach ($majors as $major) {
            Major::query()->updateOrCreate(['slug' => $major['slug']], $major);
        }

        ActivityPhoto::query()->where('title', 'Pelatihan Jaringan Fiber Optik & Mikrotik')->delete();

        $photos = [
            [
                'title' => 'Bootcamp Pemrograman Web Laravel Kelas XI PPLG',
                'category' => 'Akademik',
                'activity_date' => '2026-10-14',
                'description' => 'Siswa PPLG mengikuti sesi coding intensif membangun aplikasi manajemen sekolah bersama mentor industri.',
                'image_path' => '/images/dummy/activity-1.svg',
            ],
            [
                'title' => 'Kunjungan Industri ke Software House Nasional',
                'category' => 'Praktik Industri',
                'activity_date' => '2026-09-22',
                'description' => 'Pengenalan alur kerja tim engineering, version control, dan agile sprint di perusahaan mitra.',
                'image_path' => '/images/dummy/major-pplg.svg',
            ],
            [
                'title' => 'Workshop UI/UX & Pengembangan Gim Edukasi',
                'category' => 'Praktik Industri',
                'activity_date' => '2026-08-19',
                'description' => 'Praktikum merancang antarmuka aplikasi dan prototipe gim interaktif oleh siswa kelas X dan XI PPLG.',
                'image_path' => '/images/dummy/activity-1.svg',
            ],
            [
                'title' => 'Pekan Kreativitas & Expo Karya Siswa',
                'category' => 'Ekstrakurikuler',
                'activity_date' => '2026-11-05',
                'description' => 'Pameran aplikasi web, gim edukasi, dan karya digital siswa PPLG hasil proyek akhir semester.',
                'image_path' => '/images/dummy/achievement-1.svg',
            ],
        ];

        foreach ($photos as $photo) {
            ActivityPhoto::query()->updateOrCreate(['title' => $photo['title']], $photo);
        }

        Achievement::query()->where('title', 'LKS IT Network Systems Administration')->delete();

        $achievements = [
            [
                'title' => 'Lomba Kompetensi Siswa (LKS) Web Technologies',
                'rank' => 'Juara 1',
                'level' => 'Provinsi',
                'year' => 2026,
                'recipient' => 'Ahmad Fauzan (XII PPLG)',
                'description' => 'Meraih peringkat pertama bidang Web Technologies tingkat Provinsi Jawa Timur.',
                'image_path' => '/images/dummy/achievement-1.svg',
            ],
            [
                'title' => 'Kompetisi Aplikasi Mobile Inovatif Pelajar',
                'rank' => 'Juara 2',
                'level' => 'Nasional',
                'year' => 2025,
                'recipient' => 'Tim Dev Al Hikam (PPLG)',
                'description' => 'Mengembangkan aplikasi manajemen bank sampah sekolah berbasis Android dan web.',
                'image_path' => '/images/dummy/major-pplg.svg',
            ],
            [
                'title' => 'Hackathon Gim Edukasi Islami Pelajar',
                'rank' => 'Juara 1',
                'level' => 'Kabupaten/Kota',
                'year' => 2026,
                'recipient' => 'Rizky Pratama & Tim (XI PPLG)',
                'description' => 'Meraih juara pertama lewat karya gim edukasi interaktif berbasis web dan mobile.',
                'image_path' => '/images/dummy/major-pplg.svg',
            ],
        ];

        foreach ($achievements as $achievement) {
            Achievement::query()->updateOrCreate(
                ['title' => $achievement['title'], 'year' => $achievement['year']],
                $achievement
            );
        }

        $posts = [
            [
                'title' => 'Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2027/2028 Dibuka',
                'slug' => 'ppdb-tahun-ajaran-2027-2028-dibuka',
                'type' => 'announcement',
                'excerpt' => 'Pendaftaran siswa baru SMK AL HIKAM untuk program keahlian unggulan PPLG resmi dibuka melalui jalur prestasi dan reguler.',
                'content' => "SMK AL HIKAM resmi membuka Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2027/2028.\n\nCalon peserta didik akan dibina secara fokus pada program keahlian unggulan Pengembangan Perangkat Lunak dan Gim (PPLG) yang memadukan praktik industri dan karakter islami.\n\nInformasi jadwal seleksi dan persyaratan berkas dapat diakses melalui sekretariat sekolah atau kanal resmi kami.",
                'thumbnail_path' => '/images/dummy/news-1.svg',
                'status' => 'published',
                'published_at' => '2026-11-28 08:00:00',
            ],
            [
                'title' => 'Siswa PPLG SMK AL HIKAM Raih Juara 1 LKS Web Technologies Provinsi',
                'slug' => 'siswa-pplg-raih-juara-1-lks-web-technologies',
                'type' => 'news',
                'excerpt' => 'Prestasi membanggakan diraih oleh siswa kelas XII PPLG dalam ajang Lomba Kompetensi Siswa tingkat provinsi.',
                'content' => "Alhamdulillah, delegasi jurusan PPLG SMK AL HIKAM berhasil meraih Juara 1 pada cabang lomba Web Technologies di ajang LKS tingkat provinsi.\n\nPenilaian meliputi perancangan antarmuka responsif, pengembangan REST API, keamanan aplikasi, serta ketepatan waktu pengerjaan studi kasus industri.",
                'thumbnail_path' => '/images/dummy/achievement-1.svg',
                'status' => 'published',
                'published_at' => '2026-11-20 10:30:00',
            ],
            [
                'title' => 'Jadwal Pelaksanaan Ujian Berbasis Komputer (CBT) Semester Ganjil',
                'slug' => 'jadwal-ujian-cbt-semester-ganjil',
                'type' => 'announcement',
                'excerpt' => 'Seluruh siswa diharapkan memastikan akun portal ujian CBT aktif sebelum pelaksanaan penilaian akhir semester.',
                'content' => "Penilaian Akhir Semester Ganjil akan dilaksanakan menggunakan platform Ujian CBT SMK AL HIKAM.\n\nSiswa diimbau melakukan uji coba login terlebih dahulu melalui portal https://ujiancbt.smk-alhikam.me sesuai jadwal masing-masing kelas.",
                'thumbnail_path' => '/images/dummy/news-1.svg',
                'status' => 'published',
                'published_at' => '2026-11-15 07:30:00',
            ],
            [
                'title' => 'Workshop Industry Readiness Bersama Praktisi Software Engineering',
                'slug' => 'workshop-industry-readiness-software-engineering',
                'type' => 'news',
                'excerpt' => 'Membekali siswa kelas XI dan XII dengan praktik Git workflow, code review, dan kesiapan magang industri.',
                'content' => "Siswa jurusan PPLG SMK AL HIKAM mengikuti Workshop Industry Readiness bersama praktisi teknologi.\n\nKegiatan ini bertujuan menjembatani kurikulum sekolah dengan kebutuhan nyata dunia usaha dan dunia industri (DUDI).",
                'thumbnail_path' => '/images/dummy/activity-1.svg',
                'status' => 'published',
                'published_at' => '2026-11-02 13:00:00',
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

        $teachers = [
            [
                'name' => 'Drs. H. Abdullah Karim, M.Pd.',
                'position' => 'Kepala Sekolah',
                'subject' => 'Manajemen Pendidikan & Kepemimpinan',
                'bio' => 'Memimpin pengembangan kurikulum vokasi berbasis karakter dan kemitraan industri sejak 2018.',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 1,
            ],
            [
                'name' => 'Rizki Ramadhan, S.Kom., M.T.',
                'position' => 'Ketua Kompetensi Keahlian PPLG',
                'subject' => 'Pemrograman Web & Arsitektur Perangkat Lunak',
                'bio' => 'Praktisi rekayasa perangkat lunak dan pembimbing tim LKS Web Technologies SMK AL HIKAM.',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 2,
            ],
            [
                'name' => 'Siti Nurhaliza, S.T.',
                'position' => 'Guru Produktif PPLG',
                'subject' => 'Basis Data, Cloud & Keamanan Aplikasi',
                'bio' => 'Pembimbing praktikum backend, pengelolaan basis data, dan deployment aplikasi web siswa PPLG.',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 3,
            ],
            [
                'name' => 'Fajar Nugroho, S.Sn.',
                'position' => 'Guru Produktif PPLG',
                'subject' => 'Desain UI/UX & Pengembangan Gim',
                'bio' => 'Mengajar prinsip desain antarmuka aplikasi, aset visual, dan pengembangan gim edukasi interaktif.',
                'photo_path' => '/images/dummy/teacher-1.svg',
                'sort_order' => 4,
            ],
        ];

        foreach ($teachers as $teacher) {
            Teacher::query()->updateOrCreate(['name' => $teacher['name']], $teacher);
        }
    }
}
