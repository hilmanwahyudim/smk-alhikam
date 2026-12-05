# Panduan Deployment ke Shared Hosting Rumahweb (Paket Unlimited M)

Aplikasi **SMK AL HIKAM** dibangun menggunakan Laravel monolitik dengan aset frontend hasil compile Vite (`public/build/`) serta penyimpanan media langsung di `public/uploads/`, sehingga **tidak membutuhkan Node.js atau `storage:link` di server cPanel**.

## 1. Persiapan Paket di Lokal

1. Pastikan dependensi PHP terpasang tanpa dev dependencies saat mengemas produksi (atau jalankan di server via Composer jika tersedia):
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
2. Pastikan aset Vite sudah ter-build:
   ```bash
   npm run build
   ```
   Pastikan folder `public/build/` berisi `manifest.json` beserta file CSS dan JS hasil compile.
3. Kompres seluruh folder proyek (termasuk `vendor/` dan `public/build/`, tanpa `node_modules/` dan `.git/`) menjadi arsip `.zip`.

## 2. Pengaturan Database MySQL di cPanel

1. Masuk ke **cPanel Rumahweb** -> **MySQL Databases** (atau **Manage My Databases**).
2. Buat database baru (mis. `usercpanel_smkalhikam`).
3. Buat user MySQL baru dengan password kuat, lalu tambahkan user ke database tersebut dengan **All Privileges**.

## 3. Upload & Pengaturan Document Root

### Opsi A (Direkomendasikan): Domain / Subdomain Mengarah Langsung ke `public/`
1. Upload arsip `.zip` ke direktori luar `public_html` (mis. `/home/usercpanel/smk-alhikam/`) lalu **Extract**.
2. Di cPanel -> **Domains**, arahkan **Document Root** domain `smk-alhikam.me` ke `/home/usercpanel/smk-alhikam/public`.

### Opsi B: Menggunakan `public_html`
1. Letakkan seluruh file proyek inti di `/home/usercpanel/laravel-app/` (di luar `public_html`).
2. Pindahkan isi folder `public/` (termasuk `.htaccess`, `index.php`, `build/`, `images/`, `uploads/`) ke `/home/usercpanel/public_html/`.
3. Sesuaikan path `vendor/autoload.php` dan `bootstrap/app.php` di `public_html/index.php` agar mengarah ke `/home/usercpanel/laravel-app/...`.

## 4. Konfigurasi `.env` & Migrasi Database

1. Salin `.env.example` menjadi `.env`, lalu sesuaikan:
   - `APP_URL=https://smk-alhikam.me`
   - `APP_ENV=production` dan `APP_DEBUG=false`
   - `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` sesuai cPanel.
2. Buka **Terminal** di cPanel (atau SSH), lalu jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. Pastikan folder berikut memiliki permission tulis (`755` atau `775`):
   - `storage/` (beserta subfoldernya)
   - `bootstrap/cache/`
   - `public/uploads/`

## 5. Akun Admin Awal & Keamanan

- URL Login CMS: `https://smk-alhikam.me/admin/login`
- Email default seeder: `admin@smk-alhikam.me`
- Password default seeder: `password`

> **Penting:** Segera ubah password akun admin melalui database / Tinker (`php artisan tinker`) setelah login pertama kali di server produksi.
