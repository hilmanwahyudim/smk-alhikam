# Desain Website Company Profile & CMS — SMK AL HIKAM

**Tanggal:** 2026-12-03  
**Status:** Menunggu review builder & persetujuan pengguna  

---

## 1. Latar Belakang & Tujuan (Intent & Why)

SMK AL HIKAM membutuhkan website profil resmi (*company profile* sekolah) untuk menunjukkan kepada masyarakat, calon siswa, orang tua, dan mitra bahwa **SMK AL HIKAM sudah eksis, aktif, dan konsisten di dunia pendidikan**.  

Website ini tidak hanya berisi informasi statis, melainkan menonjolkan **keunggulan sekolah melalui dokumentasi foto kegiatan dan rekam jejak prestasi**, dilengkapi **portal berita/pengumuman**, **direktori profil guru**, serta **CMS terpadu** agar pihak sekolah dapat memperbarui seluruh konten secara mandiri. Karena SMK AL HIKAM memiliki jurusan **PPLG (Pengembangan Perangkat Lunak dan Gim)**, tampilan visual website dirancang **futuristik dan tekno**.

---

## 2. Goals, Non-Goals, dan Anti-Goals

### Goals
1. **Identitas & Kredibilitas**: Halaman depan langsung menampilkan eksistensi dan konsistensi SMK AL HIKAM (tahun berdiri, rekam jejak, visi/misi, jurusan, dan keunggulan).
2. **Akses Portal Terintegrasi**: Bagian paling atas website memiliki label/tautan cepat untuk berpindah ke:
   - `ujiancbt.smk-alhikam.me` (Ujian CBT)
   - `elarning.smk-alhikam.me` (E-Learning — *catatan: URL dapat diubah melalui CMS jika diperlukan koreksi ejaan*).
3. **Showcase Keunggulan, Foto Kegiatan & Prestasi**: Galeri foto kegiatan dan daftar prestasi yang mudah dilihat pengunjung, diisi data *dummy* yang rapi untuk tahap awal.
4. **Portal Berita & Pengumuman**: Halaman daftar dan detail artikel dengan pembedaan kategori **Berita** dan **Pengumuman**.
5. **Direktori Profil Guru**: Halaman yang menampilkan daftar para guru beserta peran/bidangnya.
6. **CMS Mandiri**: Panel admin agar pihak sekolah bisa menambah/mengubah/menghapus profil sekolah (termasuk sejarah & tahun berdiri), jurusan, foto kegiatan, prestasi, berita/pengumuman, profil guru, dan link portal atas.
7. **Siap Hosting Rumahweb Unlimited M**: Berjalan stabil di shared hosting cPanel (PHP + MySQL) tanpa memerlukan server Node.js SSR di produksi.

### Non-Goals
- Tidak membangun aplikasi Ujian CBT maupun sistem E-Learning di dalam proyek ini (keduanya hanya ditautkan lewat label navigasi atas).
- Tidak membangun sistem PPDB online kompleks (formulir seleksi/pembayaran), kolom komentar publik, atau fitur multi-sekolah.
- Tidak membangun role manajemen bertingkat yang rumit (cukup admin pengelola website).

### Anti-Goals
- Desain kaku/jadul yang tidak mencerminkan karakter jurusan PPLG.
- Meng-hardcode sejarah, tahun berdiri, atau daftar jurusan di kode sehingga tidak bisa diubah dari CMS.
- Memilih stack yang berat atau bergantung pada proses Node.js SSR yang rawan terkena batas memori di shared hosting Rumahweb Unlimited M.

---

## 3. Batasan Teknis (Constraints)

- **Target Hosting**: Rumahweb paket **Unlimited M** (shared hosting cPanel dengan PHP dan MySQL/MariaDB).
- **Aset Frontend**: CSS/JS (Tailwind CSS + Alpine.js/JS) di-compile saat pengembangan lokal (`npm run build`), sehingga file hasil build (`public/build`) ikut siap di-deploy ke cPanel tanpa perlu menjalankan `npm` di server hosting.
- **Penyimpanan Media**: Gambar upload (foto kegiatan, thumbnail berita, foto guru, logo) disimpan di disk lokal hosting melalui storage publik yang kompatibel dengan cPanel.
- **Data Awal**: Menggunakan data *dummy* melalui database seeder serta gambar placeholder lokal agar website langsung terisi penuh dan tidak bergantung pada link gambar eksternal.

---

## 4. Pendekatan yang Dipertimbangkan (Approaches)

1. **Laravel (PHP) + MySQL + Tailwind CSS** *(Dipilih)*
   - **Gambaran**: Aplikasi monolitik Laravel yang melayani halaman publik (Blade + Tailwind CSS + Alpine.js) dan panel CMS (`/admin`), terhubung ke MySQL.
   - **Trade-off**: Paling cocok dan stabil untuk cPanel Rumahweb Unlimited M, hemat resource, upload file langsung ke disk hosting, serta mudah dipelihara. Kekurangannya dibanding Next.js adalah tidak menggunakan SPA/React penuh, namun UI tetap bisa dibuat sangat modern dan futuristik.
2. **Fullstack Cloudflare (Next.js + Pages/Workers + D1 + R2)** *(Ditolak)*
   - **Trade-off**: Performa edge sangat cepat dan hemat resource Rumahweb, tetapi pengguna sudah memiliki akun hosting di Rumahweb dan ingin memusatkan website di sana.
3. **Next.js Fullstack / Headless CMS Terpisah** *(Ditolak)*
   - **Trade-off**: Membutuhkan RAM/CPU Node.js yang lebih besar atau dua server terpisah, kurang ideal untuk shared hosting cPanel Unlimited M.

---

## 5. Rancangan Fitur & Arsitektur (Yang Sudah Diputuskan)

### A. Tampilan & Pengalaman Pengguna (Tema Futuristik PPLG)
- **Nuansa Visual Publik**: Desain *modern tech / futuristic* — latar gelap elegan (*deep slate/midnight*) atau kontras terang-gelap yang bersih, aksen warna tekno (*electric cyan / indigo / emerald*), efek *glassmorphism* halus pada kartu, garis *grid* tekno tipis, dan tipografi modern (kombinasi font sans-serif modern + monospace untuk label tahun, kode jurusan, dan metrik).
- **Efek Parallax pada Homepage**: Halaman beranda menggunakan efek **parallax** berlapis (kedalaman visual saat *scroll* pada bagian hero, latar elemen tekno/geometris, serta transisi antar bagian) agar tampil lebih elegan, hidup, dan futuristik tanpa mengorbankan performa di browser.
- **Top Portal Bar**: Bar tipis paling atas sebelum menu utama yang menampilkan label/tombol:
  - `Portal Ujian CBT` → `https://ujiancbt.smk-alhikam.me`
  - `Portal E-Learning` → `https://elarning.smk-alhikam.me`
  *(Keduanya membuka tab baru dan URL-nya bisa diedit lewat menu Pengaturan di CMS).*
- **Navigasi Utama**: Beranda, Profil & Jurusan, Prestasi & Galeri, Berita & Pengumuman, Guru.

### B. Halaman Publik
1. **Beranda**:
   - Hero section futuristik dengan identitas SMK AL HIKAM, tahun berdiri/lama berkiprah, dan ringkasan keunggulan.
   - Ringkasan Jurusan (menonjolkan PPLG dan jurusan lain yang diinput di CMS).
   - Sorotan Prestasi & Galeri Kegiatan terbaru.
   - Berita & Pengumuman terbaru.
   - Sekilas Profil Guru & Footer kontak sekolah.
2. **Profil & Jurusan**: Sejarah sekolah, tahun berdiri, visi & misi, serta daftar lengkap jurusan/program keahlian.
3. **Prestasi & Galeri Kegiatan**: Daftar prestasi (filter tingkat/tahun) dan galeri foto kegiatan (dengan tampilan modal/lightbox).
4. **Portal Berita & Pengumuman**: Daftar berita dan pengumuman (bisa difilter berdasarkan tipe `Berita` atau `Pengumuman`, serta pencarian judul), lengkap dengan halaman detail artikel.
5. **Profil Guru**: Grid kartu profil para guru (foto, nama, jabatan/mata pelajaran, bio singkat).

### C. CMS / Panel Admin (`/admin`)
- **Tema Dashboard Admin**: Menggunakan gaya **Glassmorphism V22** (panel transparan berlapis dengan *backdrop blur*, *border* tipis bercahaya, kartu mengambang di atas latar gradien gelap/tekno, dan ikon/indikator modern yang tetap nyaman dibaca saat menginput data).
- **Autentikasi**: Halaman login admin menggunakan email & password (juga bergaya *glassmorphism*).
- **Menu Pengelolaan (CRUD)**:
  1. **Profil & Pengaturan Sekolah**: Nama sekolah, tagline, tahun berdiri, sejarah, visi, misi, alamat, telepon/WhatsApp, email, logo, serta URL `ujiancbt` dan `elarning`.
  2. **Jurusan / Program Keahlian**: Nama jurusan, kode/singkatan, deskripsi, keunggulan/prospek, gambar/ikon.
  3. **Galeri Foto Kegiatan**: Judul kegiatan, kategori, tanggal kegiatan, deskripsi singkat, upload foto.
  4. **Prestasi Sekolah**: Nama prestasi/lomba, peringkat, tingkat (Sekolah/Kota/Provinsi/Nasional), tahun, nama siswa/tim, foto (opsional).
  5. **Berita & Pengumuman**: Judul, kategori (`Berita` / `Pengumuman`), thumbnail, ringkasan, isi konten, status (`Published` / `Draft`), tanggal terbit.
  6. **Profil Guru**: Nama lengkap, jabatan/bidang ajar, bio singkat, foto profil, urutan tampil.

---

## 6. Yang Diserahkan ke Builder (What's Left to the Builder)

- Pemilihan versi spesifik Laravel yang kompatibel dengan PHP di Rumahweb (umumnya PHP 8.2/8.3 + Laravel 11/12) serta desain skema tabel & migrasi MySQL.
- Pemilihan *rich text editor* yang ringan untuk penulisan berita di CMS (misalnya Trix, Quill, atau editor serupa).
- Detail implementasi komponen UI Tailwind CSS, animasi halus, dan pembuatan aset gambar *dummy* lokal (SVG/ilustrasi/placeholder) untuk seeder.
- Penyusunan panduan singkat deployment ke cPanel Rumahweb (penempatan folder `public` vs root proyek, konfigurasi `.env`, dan akun admin default pada seeder).
