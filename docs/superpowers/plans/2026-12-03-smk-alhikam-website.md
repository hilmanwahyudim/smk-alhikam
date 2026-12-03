# Website Company Profile & CMS SMK AL HIKAM Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Membangun website *company profile* futuristik dan tekno untuk **SMK AL HIKAM** (tema PPLG, homepage *parallax*, portal link `ujiancbt.smk-alhikam.me` & `elarning.smk-alhikam.me`, portal berita/pengumuman, galeri kegiatan, prestasi, profil guru) beserta **CMS Glassmorphism V22** yang siap di-deploy ke shared hosting Rumahweb Unlimited M.

**Architecture:** Aplikasi monolitik **Laravel** (PHP 8.2+ / 8.4) menggunakan **Blade + Tailwind CSS + Alpine.js** dengan aset yang di-compile lewat Vite saat development sehingga siap di-upload ke cPanel Rumahweb tanpa Node.js di server produksi. Media upload disimpan langsung ke `public/uploads/...` agar tidak bergantung pada `symlink` cPanel, dan database memakai SQLite untuk pengujian lokal serta MySQL/MariaDB untuk produksi Rumahweb.

**Tech Stack:** Laravel 11/12, PHP 8.4, MySQL / SQLite (dev & test), Tailwind CSS, Alpine.js, Vite, PHPUnit / Pest.

**Spec:** `docs/superpowers/specs/2026-12-03-smk-alhikam-website-design.md`

## Global Constraints

- Target hosting adalah shared hosting cPanel **Rumahweb paket Unlimited M** (PHP + MySQL); tidak boleh memerlukan proses Node.js SSR di produksi.
- Aset frontend (`public/build`) harus hasil `npm run build` di lokal agar siap langsung dipakai di cPanel.
- Top portal bar wajib menampilkan tautan ke `ujiancbt.smk-alhikam.me` dan `elarning.smk-alhikam.me` (dapat diubah dari CMS Pengaturan Sekolah).
- Seluruh konten profil (sejarah, tahun berdiri, visi/misi, jurusan), galeri foto kegiatan, prestasi, berita/pengumuman, dan profil guru harus dikelola dari CMS `/admin` dan memiliki data *dummy* awal melalui seeder.
- Homepage publik memakai efek **parallax** berlapis dengan estetika **futuristik & tekno** (PPLG); dashboard admin `/admin` memakai tema **Glassmorphism V22**.

## Review Focus

- Upload file non-gambar (mis. `.php` atau `.txt`) atau ukuran melebihi batas pada form CMS harus ditolak oleh validasi Laravel tanpa error 500.
- Akses langsung ke `/berita/{slug}` untuk artikel berstatus `draft` pada halaman publik harus mengembalikan `404`.
- Akses ke seluruh route `/admin/*` (kecuali `/admin/login`) tanpa autentikasi harus diarahkan ke `/admin/login`.
- Pembuatan dua `NewsPost` atau `Major` dengan judul sama tidak boleh memicu error *unique constraint* pada slug (slug otomatis diberi sufiks unik).
- Data tanpa foto opsional (mis. prestasi atau guru tanpa foto) harus tetap tampil rapi dengan fallback visual tanpa broken image atau error 500.

---

## File Structure

- `app/Models/` — `SchoolSetting.php`, `Major.php`, `ActivityPhoto.php`, `Achievement.php`, `NewsPost.php`, `Teacher.php`
- `app/Support/ImageUploader.php` — Helper upload & hapus gambar aman ke `public/uploads/{folder}`
- `app/Http/Controllers/` — `HomeController.php`, `ProfileController.php`, `ShowcaseController.php`, `NewsController.php`, `TeacherController.php`
- `app/Http/Controllers/Admin/` — `AuthController.php`, `DashboardController.php`, `SchoolSettingController.php`, `MajorController.php`, `ActivityPhotoController.php`, `AchievementController.php`, `NewsPostController.php`, `TeacherController.php`
- `database/migrations/` — Migrasi untuk 6 tabel konten + tabel `users` bawaan Laravel
- `database/seeders/` — `DatabaseSeeder.php` & `SchoolDummySeeder.php`
- `resources/css/app.css` & `resources/js/app.js` & `resources/js/parallax.js` — Styling Tailwind futuristik, Glassmorphism V22 utilities, dan scroll parallax engine
- `resources/views/layouts/app.blade.php` & `resources/views/layouts/admin.blade.php` — Layout publik (top portal bar + navbar) & layout CMS Glassmorphism V22
- `resources/views/public/` — `home.blade.php`, `profile.blade.php`, `showcase.blade.php`, `news/index.blade.php`, `news/show.blade.php`, `teachers.blade.php`
- `resources/views/admin/` — `auth/login.blade.php`, `dashboard.blade.php`, `settings/edit.blade.php`, serta CRUD views untuk `majors/`, `activities/`, `achievements/`, `news/`, `teachers/`
- `public/images/dummy/` — Aset gambar SVG/placeholder lokal untuk seeder
- `docs/DEPLOYMENT-RUMAHWEB.md` — Panduan deployment cPanel Rumahweb Unlimited M

---

### Task 1: Project Scaffolding, Database Schema, Models & Dummy Seeder

**Files:**
- Create: Laravel project root files (`composer.json`, `package.json`, `vite.config.js`, `.env.example`, `phpunit.xml`)
- Create: `database/migrations/2026_12_03_000001_create_school_settings_table.php`
- Create: `database/migrations/2026_12_03_000002_create_majors_table.php`
- Create: `database/migrations/2026_12_03_000003_create_activity_photos_table.php`
- Create: `database/migrations/2026_12_03_000004_create_achievements_table.php`
- Create: `database/migrations/2026_12_03_000005_create_news_posts_table.php`
- Create: `database/migrations/2026_12_03_000006_create_teachers_table.php`
- Create: `app/Models/SchoolSetting.php`, `Major.php`, `ActivityPhoto.php`, `Achievement.php`, `NewsPost.php`, `Teacher.php`
- Create: `database/seeders/SchoolDummySeeder.php`, modify `database/seeders/DatabaseSeeder.php`
- Create: `public/images/dummy/` (SVG placeholder assets)
- Test: `tests/Feature/DatabaseSeederTest.php`

**Interfaces:**
- Produces: Models `SchoolSetting::current(): SchoolSetting`, `Major`, `ActivityPhoto`, `Achievement`, `NewsPost` (scope `published()`), `Teacher` (scope `ordered()`).

- [ ] **Step 1: Scaffold Laravel & install Alpine.js + Tailwind**

Scaffold Laravel ke direktori sementara lalu pindahkan ke `e:\alhikam\project\cf-smkalhikam` tanpa menimpa folder `docs/`, konfigurasi SQLite untuk lokal/testing, dan install dependencies JS (`npm install && npm install alpinejs`).

- [ ] **Step 2: Write the failing test `tests/Feature/DatabaseSeederTest.php`**

```php
public function test_seeder_populates_school_settings_and_dummy_content(): void
{
    $this->seed();

    $setting = SchoolSetting::current();
    $this->assertSame('SMK AL HIKAM', $setting->name);
    $this->assertSame('https://ujiancbt.smk-alhikam.me', $setting->cbt_url);
    $this->assertSame('https://elarning.smk-alhikam.me', $setting->elearning_url);
    $this->assertGreaterThanOrEqual(2, Major::count());
    $this->assertGreaterThanOrEqual(4, ActivityPhoto::count());
    $this->assertGreaterThanOrEqual(3, Achievement::count());
    $this->assertGreaterThanOrEqual(4, NewsPost::published()->count());
    $this->assertGreaterThanOrEqual(4, Teacher::count());
    $this->assertDatabaseHas('users', ['email' => 'admin@smk-alhikam.me']);
}
```

- [ ] **Step 3: Run test to verify it fails**

Run: `php artisan test tests/Feature/DatabaseSeederTest.php`
Expected: FAIL because models, migrations, and seeder do not exist yet.

- [ ] **Step 4: Create migrations, Eloquent models, dummy SVG assets, and `SchoolDummySeeder`**

Implement 6 migrations, 6 models (`SchoolSetting::current()` returns first row or sensible default), local SVG placeholders in `public/images/dummy/`, and `SchoolDummySeeder` (menonjolkan jurusan **PPLG**, sejarah, prestasi, foto kegiatan, berita & pengumuman, guru, dan akun admin `admin@smk-alhikam.me`).

- [ ] **Step 5: Run test to verify it passes**

Run: `php artisan test tests/Feature/DatabaseSeederTest.php`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add . && git commit -m "chore: scaffold Laravel project with school models and dummy seeder"
```

---

### Task 2: Public Layout, Top Portal Bar, Parallax Futuristic Homepage & Profile Page

**Files:**
- Create: `resources/js/parallax.js`, modify `resources/js/app.js`, `resources/css/app.css`
- Create: `resources/views/layouts/app.blade.php`
- Create: `app/Http/Controllers/HomeController.php`, `app/Http/Controllers/ProfileController.php`
- Create: `resources/views/public/home.blade.php`, `resources/views/public/profile.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/PublicHomeAndProfileTest.php`

**Interfaces:**
- Consumes: `SchoolSetting::current()`, `Major`, `ActivityPhoto`, `Achievement`, `NewsPost::published()`, `Teacher::ordered()`.
- Produces: Routes `home` (`GET /`), `profile` (`GET /profil`), shared layout `layouts.app` with top portal bar.

- [ ] **Step 1: Write the failing test `tests/Feature/PublicHomeAndProfileTest.php`**

```php
public function test_homepage_renders_portal_links_parallax_and_highlights(): void
{
    $this->seed();

    $response = $this->get('/');
    $response->assertOk()
        ->assertSee('SMK AL HIKAM')
        ->assertSee('https://ujiancbt.smk-alhikam.me')
        ->assertSee('https://elarning.smk-alhikam.me')
        ->assertSee('data-parallax')
        ->assertSee('PPLG');
}

public function test_profile_page_renders_history_vision_mission_and_majors(): void
{
    $this->seed();
    $setting = SchoolSetting::current();

    $this->get('/profil')
        ->assertOk()
        ->assertSee((string) $setting->founded_year)
        ->assertSee($setting->vision)
        ->assertSee('PPLG');
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/PublicHomeAndProfileTest.php`
Expected: FAIL with 404.

- [ ] **Step 3: Implement futuristic CSS, `parallax.js`, `layouts/app.blade.php`, controllers & views**

- `layouts/app.blade.php`: Top bar paling atas untuk `Portal Ujian CBT` & `Portal E-Learning` (`target="_blank" rel="noopener noreferrer"`), navbar responsif tekno, footer kontak sekolah.
- `resources/js/parallax.js`: Ringan, berbasis `requestAnimationFrame` + `data-parallax-speed` (menghormati `prefers-reduced-motion`).
- `home.blade.php`: Hero parallax futuristik (tahun berdiri, badge konsistensi pendidikan, CTA), section Jurusan unggulan (PPLG), Prestasi & Galeri Kegiatan terbaru, Berita & Pengumuman terbaru, cuplikan Profil Guru.
- `profile.blade.php`: Sejarah, tahun berdiri, visi & misi, daftar lengkap jurusan.

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/PublicHomeAndProfileTest.php`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add resources routes app/Http/Controllers tests/Feature/PublicHomeAndProfileTest.php
git commit -m "feat: add futuristic parallax homepage, top portal bar, and profile page"
```

---

### Task 3: Public Showcase (Achievements & Gallery), News Portal & Teacher Directory

**Files:**
- Create: `app/Http/Controllers/ShowcaseController.php`, `NewsController.php`, `TeacherController.php`
- Create: `resources/views/public/showcase.blade.php`, `news/index.blade.php`, `news/show.blade.php`, `teachers.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/PublicContentPagesTest.php`

**Interfaces:**
- Consumes: `Achievement`, `ActivityPhoto`, `NewsPost::published()`, `Teacher::ordered()`.
- Produces: Routes `showcase.index` (`GET /prestasi-galeri`), `news.index` (`GET /berita`), `news.show` (`GET /berita/{slug}`), `teachers.index` (`GET /guru`).

- [ ] **Step 1: Write the failing test `tests/Feature/PublicContentPagesTest.php`**

```php
public function test_showcase_news_and_teachers_pages_render_and_filter_correctly(): void
{
    $this->seed();
    $draft = NewsPost::create([
        'title' => 'Draft Rahasia',
        'slug' => 'draft-rahasia',
        'type' => 'news',
        'excerpt' => 'Ringkasan',
        'content' => 'Isi',
        'status' => 'draft',
    ]);

    $this->get('/prestasi-galeri')->assertOk();
    $this->get('/guru')->assertOk();
    $this->get('/berita?type=announcement')->assertOk();
    $this->get('/berita/' . $draft->slug)->assertNotFound();

    $published = NewsPost::published()->firstOrFail();
    $this->get('/berita/' . $published->slug)->assertOk()->assertSee($published->title);
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/PublicContentPagesTest.php`
Expected: FAIL with 404.

- [ ] **Step 3: Implement `ShowcaseController`, `NewsController`, `TeacherController` & Blade views**

- `showcase.blade.php`: Daftar prestasi dengan filter `level` + galeri foto kegiatan dengan modal lightbox Alpine.js.
- `news/index.blade.php` & `news/show.blade.php`: Filter `type` (`news` / `announcement`), pencarian `q`, paginasi, dan detail artikel (hanya `published`).
- `teachers.blade.php`: Grid profil guru dengan fallback avatar jika `photo_path` kosong.

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/PublicContentPagesTest.php`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers resources/views/public routes/web.php tests/Feature/PublicContentPagesTest.php
git commit -m "feat: add achievements gallery, news portal, and teacher directory"
```

---

### Task 4: Admin Authentication & Glassmorphism V22 Dashboard

**Files:**
- Create: `app/Http/Controllers/Admin/AuthController.php`, `DashboardController.php`
- Create: `resources/views/layouts/admin.blade.php`
- Create: `resources/views/admin/auth/login.blade.php`, `resources/views/admin/dashboard.blade.php`
- Modify: `routes/web.php`, `resources/css/app.css`
- Test: `tests/Feature/AdminAuthAndDashboardTest.php`

**Interfaces:**
- Produces: Routes `admin.login` (`GET /admin/login`), `admin.login.submit` (`POST /admin/login`), `admin.logout` (`POST /admin/logout`), `admin.dashboard` (`GET /admin`), layout `layouts.admin` (Glassmorphism V22).

- [ ] **Step 1: Write the failing test `tests/Feature/AdminAuthAndDashboardTest.php`**

```php
public function test_admin_routes_require_authentication_and_login_works(): void
{
    $this->seed();
    $this->get('/admin')->assertRedirect('/admin/login');

    $user = User::where('email', 'admin@smk-alhikam.me')->firstOrFail();
    $this->post('/admin/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->post('/admin/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect('/admin');

    $this->get('/admin')->assertOk()->assertSee('Glassmorphism');
    $this->post('/admin/logout')->assertRedirect('/admin/login');
    $this->get('/admin')->assertRedirect('/admin/login');
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/AdminAuthAndDashboardTest.php`
Expected: FAIL.

- [ ] **Step 3: Implement `AuthController`, `DashboardController`, `layouts/admin.blade.php` (Glassmorphism V22), and views**

Tambahkan utility class Glassmorphism V22 di `resources/css/app.css` (panel transparan berlapis, `backdrop-blur-xl`, border tipis bercahaya, latar gradien gelap tekno) dan terapkan di `layouts/admin.blade.php`, `login.blade.php`, serta `dashboard.blade.php`.

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/AdminAuthAndDashboardTest.php`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/Admin resources/views/layouts/admin.blade.php resources/views/admin resources/css/app.css routes/web.php tests/Feature/AdminAuthAndDashboardTest.php
git commit -m "feat: add admin auth and Glassmorphism V22 dashboard layout"
```

---

### Task 5: Admin CMS CRUD Modules & Safe Image Upload

**Files:**
- Create: `app/Support/ImageUploader.php`
- Create: `app/Http/Controllers/Admin/SchoolSettingController.php`, `MajorController.php`, `ActivityPhotoController.php`, `AchievementController.php`, `NewsPostController.php`, `TeacherController.php`
- Create: `resources/views/admin/settings/edit.blade.php`, plus `index/create/edit` views under `resources/views/admin/{majors,activities,achievements,news,teachers}/`
- Modify: `routes/web.php`
- Test: `tests/Feature/AdminCmsCrudTest.php`

**Interfaces:**
- Consumes: `layouts.admin`, `SchoolSetting`, `Major`, `ActivityPhoto`, `Achievement`, `NewsPost`, `Teacher`.
- Produces: `ImageUploader::upload(UploadedFile $file, string $folder, ?string $oldPath = null): string`, `ImageUploader::delete(?string $path): void`, plus full `/admin/*` CRUD routes.

- [ ] **Step 1: Write the failing test `tests/Feature/AdminCmsCrudTest.php`**

Uji:
1. Update `SchoolSetting` (termasuk `cbt_url`, `elearning_url`, `founded_year`, `history`).
2. Create/Update/Delete `Major` (termasuk dua judul sama menghasilkan slug unik).
3. Upload foto pada `ActivityPhoto` berhasil tersimpan & menolak file non-gambar (`.php` / `.txt`) dengan validation error.
4. Create/Update/Delete `Achievement`, `NewsPost` (draft & published, slug unik), dan `Teacher` (dengan & tanpa foto).

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/AdminCmsCrudTest.php`
Expected: FAIL.

- [ ] **Step 3: Implement `ImageUploader`, 6 Admin Controllers, Form Validation, and Glassmorphism V22 CRUD Views**

- `ImageUploader` menyimpan file ke `public/uploads/{folder}` dengan nama acak aman (`Str::random(20) . '.' . $file->extension()`) agar langsung berjalan di cPanel Rumahweb tanpa `storage:link`.
- Slug generator pada `Major` dan `NewsPost` memastikan keunikan dengan sufiks angka bila judul sama.

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/AdminCmsCrudTest.php`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Support app/Http/Controllers/Admin resources/views/admin routes/web.php tests/Feature/AdminCmsCrudTest.php
git commit -m "feat: implement full CMS CRUD modules and safe image uploader"
```

---

### Task 6: Production Asset Build, Rumahweb Deployment Guide & Full Verification

**Files:**
- Modify: `.env.example` (MySQL defaults & app config for Rumahweb)
- Create: `docs/DEPLOYMENT-RUMAHWEB.md`
- Modify: `public/build/` (via `npm run build`)

- [ ] **Step 1: Build production assets**

Run: `npm run build`
Expected: Vite generates `public/build/manifest.json` and compiled CSS/JS without errors.

- [ ] **Step 2: Write `docs/DEPLOYMENT-RUMAHWEB.md` and update `.env.example`**

Dokumentasikan langkah upload ke cPanel Rumahweb Unlimited M, pengaturan Document Root ke `public/` (atau cara aman di `public_html`), import/migrasi MySQL, serta akun admin awal untuk segera diganti password-nya.

- [ ] **Step 3: Run full test suite**

Run: `php artisan test`
Expected: ALL tests PASS with 0 failures and 0 skipped assertions.

- [ ] **Step 4: Commit**

```bash
git add .env.example docs/DEPLOYMENT-RUMAHWEB.md public/build
git commit -m "docs: add Rumahweb deployment guide and production Vite build"
```
