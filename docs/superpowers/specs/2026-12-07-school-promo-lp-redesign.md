# Redesign Landing Page Promosi & Pusat Informasi SMK AL HIKAM

**Tanggal:** 2026-12-07  
**Pendekatan Terpilih:** Pendekatan A — *Modern School Light + Tech Accent*

## 1. Tujuan & Posisi Sekolah

- **Peran Halaman Awal:** Pusat informasi resmi sekaligus halaman promosi sekolah (PPDB) bagi calon siswa, orang tua, dan masyarakat umum.
- **Keunikan Sekolah:** SMK AL HIKAM saat ini berfokus pada **1 program keahlian unggulan yaitu PPLG (Pengembangan Perangkat Lunak dan Gim)**, sehingga seluruh pesan promosi menonjolkan keunggulan sekolah vokasi yang fokus/spesialis di bidang rekayasa perangkat lunak, karakter islami, dan kesiapan kerja/kuliah.
- **Portal Siswa Aktif:** Tautan ke `ujiancbt.smk-alhikam.me` dan `elarning.smk-alhikam.me` tetap tersedia di **Top Portal Bar** (dan footer), tidak lagi mendominasi tombol utama Hero promosi.
- **CMS Admin (`/admin`):** Tetap menggunakan tema **Glassmorphism V22** tanpa perubahan arah desain.

## 2. Arah Visual (Modern School Light + Tech Accent)

- **Palet Warna Publik:**
  - Latar utama terang bersih (`#f8fafc` / `bg-slate-50` dan `#ffffff`), teks utama gelap kontras tinggi (`#0f172a` / `text-slate-900`), teks sekunder `text-slate-600`.
  - Aksen tekno khas PPLG: biru langit / cyan (`sky-600`, `cyan-600`) dan indigo (`indigo-600`) dengan kartu *soft-elevated* (`bg-white`, `border-slate-200`, bayangan halus).
  - **Top Portal Bar** tetap menggunakan bar kontras gelap (`bg-slate-900 text-slate-200`) di paling atas agar tautan *Portal Ujian CBT* & *Portal E-Learning* mudah dibedakan oleh siswa aktif.
- **Parallax:** Tetap dipertahankan secara halus (`data-parallax`) pada elemen dekoratif latar hero dan kartu showcase jurusan agar tetap modern tanpa mengganggu keterbacaan.

## 3. Struktur Halaman Awal (`resources/views/public/home.blade.php`)

1. **Hero Promosi Sekolah & PPDB**
   - Badge: `Berdiri Sejak {founded_year} • Sekolah Vokasi Fokus PPLG`
   - Headline & subheadline yang ramah calon siswa & orang tua.
   - CTA Utama: **Info Pendaftaran (PPDB)** (mengarah ke berita/info PPDB atau section kontak pendaftaran) & **Kenali Jurusan PPLG** (`/profil`).
   - Kartu Showcase Kanan: Menampilkan **1 Jurusan Unggulan: PPLG** (ringkasan kompetensi, proyek praktik, dan prospek karier utama) tanpa tampilan "jendela terminal" yang terlalu teknis.
2. **Statistik Ringkas & Keunggulan Sekolah**
   - 4 metrik ringkas: Tahun Berdiri, Pengalaman Pendidikan, **1 Fokus Jurusan (PPLG)**, dan Prestasi Siswa.
   - 3 pilar keunggulan: *Pembelajaran Berbasis Proyek Nyata*, *Pembinaan Karakter & Akhlak*, *Siap Kerja, Kuliah & Wirausaha Digital*.
3. **Fokus Program Keahlian: PPLG**
   - Section khusus membahas mendalam jurusan tunggal PPLG (deskripsi, daftar prospek karier dari database, dan tombol ke `/profil`).
4. **Prestasi Siswa & Galeri Kegiatan**
   - Sorotan prestasi terbaru dan dokumentasi kegiatan belajar/industri, dengan tautan ke `/prestasi-galeri`.
5. **Berita & Pengumuman Terbaru**
   - Info PPDB, agenda akademik, dan kabar sekolah terbaru dengan tautan ke `/berita`.
6. **Profil Guru & Pendidik**
   - Cuplikan tenaga pengajar dengan foto/avatar fallback rapi dan tautan ke `/guru`.
7. **Banner Ajakan PPDB & Kontak Sekolah**
   - Ringkasan alamat, telepon, email sekolah + tombol ajakan konsultasi/pendaftaran sebelum footer.

## 4. Penyelarasan Halaman Publik & Data Seeder

- **Konsistensi Tema Publik:** `layouts/app.blade.php` serta halaman `/profil`, `/prestasi-galeri`, `/berita`, `/berita/{slug}`, dan `/guru` diselaraskan ke palet *Modern School Light + Tech Accent* agar pengalaman navigasi seragam.
- **Seeder (`SchoolDummySeeder.php`):** Hanya mengisi **1 jurusan (`PPLG`)** (menghapus dummy `TJKT` dan `DKV` yang belum ada di sekolah).
- **Verifikasi Test:** Memperbarui `DatabaseSeederTest.php` (`Major::count() === 1`) dan `PublicHomeAndProfileTest.php` (memastikan CTA promosi/PPDB, 1 jurusan PPLG, top portal bar, dan atribut `data-parallax` tetap terverifikasi), lalu menjalankan `php artisan test` dan `npm run build`.
