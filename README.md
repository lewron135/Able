# [NAMA_APP] — Portal Lowongan Kerja Inklusif

[NAMA_APP] adalah platform web portal lowongan kerja yang menghubungkan **penyandang disabilitas** dengan **perusahaan yang menyediakan lingkungan kerja adaptif**. Fokus utamanya:

- **Aksesibilitas web**: mode kontras tinggi, pengaturan ukuran teks, navigasi keyboard, dan dukungan screen reader.
- **Transparansi fasilitas**: setiap lowongan wajib mencantumkan akomodasi yang tersedia, misalnya ramp kursi roda, toilet disabilitas, juru bahasa isyarat, atau perangkat ramah pembaca layar.
- **Profil yang memberdayakan**: pelamar bisa menunjukkan keahliannya, dan memilih sendiri apakah info disabilitasnya dibagikan atau tidak.

> Proyek mata kuliah Web Programming — mendukung **SDG 8: Pekerjaan Layak dan Pertumbuhan Ekonomi**.

---

## Tim (Group 3)

| Nama | NIM |
|---|---|
| Muhammad Rizki Akbar | 2802456681 |
| Josep Natanael Pasaribu | 2802486583 |
| Jason Tirta | 2802450715 |
| Ganesha Chandra Abiwardhana | 2802446913 |
| Ivan Novanto Bastian | 2802457923 |

---

## Fitur

### Aksesibilitas (semua halaman)
- Toggle **kontras tinggi** dan **ukuran teks** (A / A+ / A++), tersimpan di browser.
- Tautan **"Lewati ke konten utama"**, fokus keyboard yang terlihat jelas, dan HTML semantik dengan label untuk screen reader.
- Target klik minimal 44px dan font **Atkinson Hyperlegible**.

### Pelamar (Job Seeker)
- Daftar dan buat profil: data diri, jenis disabilitas (opsional), keahlian, pengalaman, pendidikan, dan kebutuhan akomodasi.
- Pengaturan privasi info disabilitas: hanya perekrut yang dilamar, semua perekrut terverifikasi, atau disembunyikan.
- Cari dan filter lowongan berdasarkan kata kunci, lokasi, tipe kerja (Remote/Hybrid/On-site), dan fasilitas aksesibilitas.
- Lamar pekerjaan: unggah CV, pilih format wawancara (video + JBI, chat teks, atau tatap muka), dan tulis catatan akomodasi.
- Dashboard pelamar: pantau status lamaran (*Applied → In Review → Interview → Accepted/Rejected*) dan tarik lamaran.

### Perusahaan (Recruiter/Employer)
- CRUD lowongan lengkap dengan daftar akomodasi yang disediakan.
- Dashboard perekrut: daftar pelamar per lowongan, unduh CV, dan ubah status lamaran.

### Admin Platform
- Verifikasi akun perusahaan.
- Manajemen pengguna dan kategori pekerjaan.

Status pengerjaan tiap fitur ada di [MASTERPLAN.md](MASTERPLAN.md).

---

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 12 (PHP 8.2+) |
| Frontend | Blade + CSS biasa (`public/css/app.css`) + sedikit JavaScript, tanpa Vite/npm |
| Database | SQLite (default) atau MySQL |
| Penyimpanan file | Laravel Storage, disk `local` (CV disimpan privat) |
| Desain | Figma — [[NAMA_APP] — UI Design](https://www.figma.com/design/0pbxvXlNUU5ItewMrkVU0v) |

---

## Cara Menjalankan

**Kebutuhan:** PHP 8.2+, Composer, serta ekstensi PHP `pdo_sqlite` (atau `pdo_mysql`), `mbstring`, `fileinfo`, dan `openssl`.

```bash
# 1. Install dependency
composer install

# 2. Siapkan environment
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate

# 3. Database (SQLite): buat file kosong lalu migrasi + isi data contoh
touch database/database.sqlite   # Windows: type nul > database\database.sqlite
php artisan migrate --seed

# 4. Jalankan server
php artisan serve
```

Lalu buka http://localhost:8000.

### Memakai MySQL (XAMPP/Laragon)
Buat database `setara`, lalu ubah `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=setara
DB_USERNAME=root
DB_PASSWORD=
```

Kemudian jalankan `php artisan migrate:fresh --seed`.

### Akun Demo
Semua akun memakai password **`password`**.

| Peran | Email |
|---|---|
| Admin | `admin@setara.test` |
| Pelamar | `rani@setara.test` |
| Perusahaan (terverifikasi) | `hr@nusantaradigital.test` |
| Perusahaan (terverifikasi) | `hr@bankarunika.test` |
| Perusahaan (belum terverifikasi) | `hr@lumbung.test` |

---

## Struktur Database (ringkas)

| Tabel | Isi |
|---|---|
| `users` | Akun dan peran (`seeker`, `employer`, `admin`) |
| `seeker_profiles` | Headline, lokasi, tentang, jenis disabilitas (opsional), visibilitas, keahlian |
| `experiences`, `educations` | Riwayat pengalaman kerja dan pendidikan pelamar |
| `companies` | Profil perusahaan dan status verifikasi |
| `categories` | Kategori pekerjaan |
| `accommodations` | Master fasilitas ramah disabilitas |
| `job_listings` | Lowongan kerja (bukan `jobs`, karena nama itu dipakai Laravel untuk queue) |
| `accommodation_job_listing` | Akomodasi yang disediakan sebuah lowongan |
| `accommodation_user` | Kebutuhan akomodasi pelamar |
| `applications` | Lamaran: CV, preferensi wawancara, catatan akomodasi, status |

Detail kolom ada di [MASTERPLAN.md](MASTERPLAN.md#5-database).

---

## Struktur Folder Penting

```
app/
  Http/Controllers/      # Auth, Job, Seeker, Employer, Admin
  Http/Middleware/       # EnsureRole (pembatasan akses per peran)
  Models/                # User, SeekerProfile, Company, JobListing, Application, ...
database/
  migrations/
  seeders/               # Accommodation, Category, DemoData
public/css/app.css       # Seluruh styling + tema kontras tinggi
resources/views/
  layouts/               # Layout utama + panel aksesibilitas
  auth/  jobs/  seeker/  employer/  admin/  partials/
routes/web.php
```

---

## Panduan UI untuk Tim

Buka **http://localhost:8000/ui-kit** untuk melihat semua komponen beserta contoh markup-nya.

```blade
@extends('layouts.app')
@section('title', 'Lamaran saya')
@section('content')
    <h1>Lamaran saya</h1>
    @include('partials.form-errors')
    @include('partials.status-badge', ['status' => $application->status])
    {{ $applications->links() }}
@endsection
```

- Flash message tampil otomatis: `return back()->with('success', 'Profil disimpan.');` (juga `error`, `warning`, `info`).
- Pakai class yang sudah ada (`btn`, `chip`, `card`, `job-card`, `field`/`input`, `table`, `badge`, …) dan variabel warna (`var(--muted)`), jangan tulis warna hex baru, supaya mode kontras tinggi tetap jalan.
- Route ditulis di bagian milik masing-masing di `routes/web.php`.

---

## Konvensi Git

- Branch utama: `main`. Fitur baru dikerjakan di branch `fitur/<nama-fitur>`.
- Format pesan commit: `feat: ...`, `fix: ...`, `style: ...`, `docs: ...`, `chore: ...`.
- Jangan commit `.env`, `vendor/`, atau file di `storage/`.
