# Masterplan — Able (Portal Lowongan Kerja Inklusif)

Dokumen acuan tim untuk membangun Able: apa yang dibuat, bagaimana strukturnya, urutan pengerjaan, dan pembagian tugas. **Perbarui checklist di bagian 8 setiap kali satu tahap selesai.**

---

## 1. Ringkasan

| | |
|---|---|
| **Masalah** | Penyandang disabilitas sulit tahu kantor mana yang benar-benar siap mengakomodasi mereka. Info fasilitas jarang dicantumkan, dan proses melamar sering tidak aksesibel. |
| **Solusi** | Portal lowongan yang mewajibkan perusahaan mencantumkan akomodasinya, bisa difilter berdasarkan kebutuhan, dan seluruh antarmukanya aksesibel. |
| **SDG** | 8 — Pekerjaan Layak dan Pertumbuhan Ekonomi |
| **Stack** | Laravel 12, PHP 8.2+, Blade, Bootstrap 5.3 + CSS tema (`public/css/app.css`), SQLite/MySQL |
| **Desain** | [Figma — Able UI Design](https://www.figma.com/design/0pbxvXlNUU5ItewMrkVU0v) |

### Pengguna
1. **Pelamar (seeker)**: penyandang disabilitas yang mencari kerja.
2. **Perusahaan (employer)**: tim HR/perekrut yang memasang lowongan.
3. **Admin**: pengelola platform yang memverifikasi perusahaan.

---

## 2. Ruang Lingkup

### Masuk scope (wajib untuk penilaian)
| Area | Fitur |
|---|---|
| Aksesibilitas | Kontras tinggi, ukuran teks, skip link, navigasi keyboard, label screen reader |
| Pelamar | Daftar/login, profil (data diri, disabilitas opsional, keahlian, pendidikan, pengalaman, kebutuhan akomodasi), cari & filter lowongan (termasuk **jenis disabilitas yang diterima**, tipe kerja, dan akomodasi), lamar + unggah CV, dashboard status lamaran, tarik lamaran |
| Perusahaan | Daftar/login + profil perusahaan (termasuk alamat & kontak), CRUD lowongan dengan template terstruktur (**tugas inti vs tugas tambahan**, **jenis disabilitas yang diterima**, akomodasi, format wawancara), daftar pelamar, unduh CV, ubah status lamaran |
| Admin | Verifikasi perusahaan, kelola pengguna, kelola kategori |

### Di luar scope (opsional jika ada waktu)
- Halaman Pesan/chat antara pelamar dan perusahaan.
- Notifikasi email.
- Halaman Komunitas.
- Rekomendasi otomatis berdasarkan kecocokan akomodasi.
- **Mode pendamping**: akun pendamping yang terhubung ke profil pelamar dengan persetujuan pemilik akun (temuan survei: 66,7% responden memperkirakan platform dipakai bersama pendamping).
- Pelatihan soft-skill, bantuan pendamping wawancara, dan testimoni (di laporan ditandai sebagai fase berikutnya, prioritas lebih rendah dari MVP).

> Tiga item opsional di atas masuk bagian **Saran** di laporan (Bab 5). Fitur tambahan dari survei yang akan dikerjakan ada di **Fase 8** (bagian 8).

---

## 3. Prinsip Aksesibilitas (Definition of Done untuk setiap halaman)

Setiap halaman baru baru dianggap selesai kalau memenuhi semua poin ini:

- [ ] Ada `<a href="#konten">Lewati ke konten utama</a>` dan `<main id="konten">`.
- [ ] Satu `<h1>` per halaman dengan urutan heading yang runtut.
- [ ] Semua input punya `<label for>`, dan pesan error terhubung lewat `aria-describedby`.
- [ ] Semua tombol berupa `<button>` atau `<a href>` asli, bukan `div` yang diberi `onclick`.
- [ ] Tombol yang hanya berisi ikon punya `aria-label`, dan ikon dekoratif diberi `aria-hidden="true"`.
- [ ] Fokus keyboard terlihat jelas (outline 3px kuning).
- [ ] Kontras teks minimal 4.5:1, dan informasi tidak dibedakan hanya lewat warna.
- [ ] Target klik minimal 44×44px.
- [ ] Tetap rapi dalam mode kontras tinggi dan ukuran teks A++.
- [ ] Pesan sukses/gagal diumumkan dengan `role="status"` atau `role="alert"`.

---

## 4. Arsitektur

### 4.1 Peran & middleware
- Kolom `users.role`: `seeker` | `employer` | `admin`.
- Middleware `EnsureRole` dengan alias `role`, didaftarkan di `bootstrap/app.php`. Contoh pemakaian: `->middleware(['auth', 'role:employer'])`.
- Setelah login, pengguna diarahkan sesuai perannya (`User::homeRoute()`).

### 4.2 Daftar route

| Method | URL | Nama route | Akses |
|---|---|---|---|
| GET | `/` | `home` | Publik — halaman depan (tentang Able) |
| GET | `/lowongan` | `jobs.index` | Publik — daftar & filter lowongan |
| GET | `/lowongan/{jobListing}` | `jobs.show` | Publik — detail lowongan |
| GET/POST | `/masuk` | `login` | Tamu |
| GET/POST | `/daftar` | `register` | Tamu (pilih peran: pelamar / perusahaan) |
| POST | `/keluar` | `logout` | Login |
| GET | `/pelamar/dashboard` | `seeker.dashboard` | seeker |
| GET | `/pelamar/tersimpan` | `seeker.saved.index` | seeker |
| POST/DELETE | `/lowongan/{jobListing}/simpan` | `seeker.saved.store` / `.destroy` | seeker |
| GET/PUT | `/pelamar/profil` | `seeker.profile.edit` / `.update` | seeker |
| POST/DELETE | `/pelamar/profil/pengalaman` | `seeker.experiences.store` / `.destroy` | seeker |
| POST/DELETE | `/pelamar/profil/pendidikan` | `seeker.educations.store` / `.destroy` | seeker |
| POST | `/lowongan/{jobListing}/lamar` | `applications.store` | seeker |
| DELETE | `/pelamar/lamaran/{application}` | `applications.destroy` | seeker (pemilik) |
| GET | `/lamaran/{application}/cv` | `applications.cv` | Pelamar pemilik atau perusahaan pemilik lowongan |
| GET | `/perusahaan/dashboard` | `employer.dashboard` | employer |
| GET/PUT | `/perusahaan/profil` | `employer.profile.edit` / `.update` | employer |
| resource | `/perusahaan/lowongan` | `employer.jobs.*` (tanpa `show`) | employer |
| GET | `/perusahaan/lowongan/{jobListing}/pelamar` | `employer.applicants` | employer (pemilik) |
| PATCH | `/perusahaan/lamaran/{application}/status` | `employer.applications.status` | employer (pemilik) |
| GET | `/admin/dashboard` | `admin.dashboard` | admin |
| PATCH | `/admin/perusahaan/{company}/verifikasi` | `admin.companies.verify` | admin |
| GET | `/admin/pengguna` | `admin.users.index` / `.show` | admin |
| PATCH | `/admin/pengguna/{user}/suspend` | `admin.users.suspend` | admin |
| resource | `/admin/kategori` | `admin.categories.*` | admin |

### 4.3 Controller
`Auth/LoginController`, `Auth/RegisterController`, `JobController`, `Seeker/DashboardController`, `Seeker/ProfileController`, `Seeker/ExperienceController`, `Seeker/EducationController`, `ApplicationController`, `Employer/DashboardController`, `Employer/JobListingController`, `Employer/ApplicantController`, `Employer/ProfileController`, `Admin/DashboardController`, `Admin/CompanyController`, `Admin/UserController`, `Admin/CategoryController`.

Validasi memakai Form Request (`app/Http/Requests`) untuk form yang besar: daftar, lowongan, dan lamaran. Otorisasi "pemilik data" boleh memakai `abort_unless(...)` atau Policy.

### 4.4 View
```
layouts/app.blade.php          header + panel aksesibilitas + flash message
partials/job-card, status-badge, pagination, form-errors
auth/login, auth/register
jobs/index, jobs/show
seeker/dashboard, seeker/profile
employer/dashboard, employer/profile, employer/jobs/form, employer/applicants
admin/dashboard, admin/users, admin/categories
```

### 4.5 File & keamanan
- CV disimpan di `Storage::disk('local')` (folder `storage/app/private/cvs`). Tidak bisa diakses publik dan hanya bisa diunduh lewat route `applications.cv` yang mengecek hak akses.
- Upload CV: `mimes:pdf,doc,docx`, `max:5120` (5 MB).
- Semua form memakai `@csrf`, dan method PUT/PATCH/DELETE memakai `@method`.

---

## 5. Database

| Tabel | Kolom penting |
|---|---|
| `users` | name, email, password, **role** (seeker/employer/admin), phone, suspended_at |
| `seeker_profiles` | user_id (unik), headline, location, about, disability_type (nullable), disability_visibility (applied/verified/hidden), skills (teks dipisah koma) |
| `experiences` | user_id, title, company_name, start_date, end_date (null = masih bekerja), description |
| `educations` | user_id, institution, degree, field_of_study, start_year, end_year |
| `companies` | user_id (unik), name, industry, location, website, description, **phone**, **address**, **is_verified**, verified_at, verification_status, rejection_reason, legal_registration_number, legal_document_path |
| `categories` | name, slug |
| `accommodations` | name, slug, description |
| `disability_types` | name, slug (daftar jenis disabilitas, selaras dengan survei: fisik/daksa, sensorik netra, sensorik rungu/tuli, mental/psikososial, intelektual/kognitif, perkembangan saraf) |
| `job_listings` | company_id, category_id, title, description, **responsibilities** (tugas inti), **additional_tasks** (tugas tambahan, opsional), requirements, location, work_type (remote/hybrid/onsite), employment_type (full_time/part_time/contract/internship), salary_min, salary_max, status (open/closed) |
| `accommodation_job_listing` | job_listing_id, accommodation_id |
| `disability_type_job_listing` | job_listing_id, disability_type_id (jenis disabilitas yang diterima lowongan) |
| `accommodation_user` | user_id, accommodation_id |
| `saved_jobs` | user_id, job_listing_id (unik berpasangan) |
| `applications` | job_listing_id, user_id (unik berpasangan), cv_path, cv_original_name, cover_letter, interview_preference (video_jbi/text_chat/in_person), accommodation_note, share_accommodation, **status** (applied/in_review/interview/accepted/rejected) |

> **Catatan:** tabel `disability_types`, pivot `disability_type_job_listing`, serta kolom `responsibilities`, `additional_tasks` (di `job_listings`) dan `phone`, `address` (di `companies`) **belum ada** di migrasi. Semuanya baru ditambahkan di Fase 8. Sampai saat itu, kerjakan fitur lain dengan skema yang sudah ada.

### Aturan bisnis
- Satu pelamar hanya bisa melamar **sekali** per lowongan.
- Lamaran hanya bisa ditarik selama statusnya masih `applied` atau `in_review`.
- Info disabilitas dan akomodasi pelamar hanya ditampilkan ke perekrut jika `share_accommodation = true` dan visibilitas profil bukan `hidden`.
- Lowongan berstatus `closed` tidak muncul di pencarian dan tidak bisa dilamar.
- **(Berlaku setelah Fase 8)** Setiap lowongan **wajib** memilih minimal 1 jenis disabilitas yang diterima dan minimal 1 akomodasi. Filter "jenis disabilitas" di pencarian memakai logika yang sama dengan filter akomodasi (lowongan harus memenuhi semua yang dicentang).
- Jenis disabilitas pada lowongan adalah info **kesiapan perusahaan**, bukan data pribadi pelamar. Data disabilitas pelamar tetap mengikuti aturan privasi di atas.
- Lowongan dari perusahaan yang **belum terverifikasi** tidak tampil di halaman publik dan tidak bisa dilamar. Pemilik, admin, dan pelamar yang sudah melamar tetap bisa membuka detailnya.

### Seeder
- `AccommodationSeeder`: 8 akomodasi (ramp kursi roda, toilet disabilitas, JBI, ramah pembaca layar, remote, jam fleksibel, caption saat rapat, meja yang bisa diatur).
- `CategorySeeder`: 6 kategori.
- `DisabilityTypeSeeder` (Fase 8): 6 jenis disabilitas (lihat tabel `disability_types`). Lowongan contoh di `DemoDataSeeder` perlu dihubungkan ke jenis ini.
- `DemoDataSeeder`: akun demo (lihat README), 3 perusahaan, 6 lowongan contoh sesuai desain, dan 1 pelamar dengan 2 lamaran.

---

## 6. Desain & UI

Acuan: [Figma](https://www.figma.com/design/0pbxvXlNUU5ItewMrkVU0v), dengan 3 layar: Beranda lowongan, Detail lowongan & lamar, dan Profil kandidat.

| Token | Nilai |
|---|---|
| Font | Atkinson Hyperlegible (Google Fonts), 400 & 700 |
| Ink (teks, header, tombol utama) | `#111318` |
| Latar halaman | `#F5F6F8` |
| Permukaan/kartu | `#FFFFFF` |
| Garis | `#D6D9E0` |
| Teks sekunder | `#4B5563` |
| Aksen | sky `#7DD3FC`, kuning panel aksesibilitas `#FDE047` |
| Pastel kartu | peach `#FFE1CC`, mint `#CDF3E4`, lavender `#E2DAFB`, blue `#D3E9FB`, pink `#FBDDEB`, gray `#E6E8EE` |
| Kontras tinggi | latar `#000000`, teks `#FFFFFF`, garis/aksen `#FFFF00` |
| Radius | kartu 22px, tombol & chip 999px (pill) |

Halaman yang **belum ada di Figma** (form login/daftar, dashboard pelamar, dashboard dan form lowongan perusahaan, admin) mengikuti gaya yang sama: header hitam, kartu putih, dan tombol pill hitam.

---

## 7. Rencana Pengujian dengan Responden

| Responden | Skenario uji | Yang diukur |
|---|---|---|
| Penyandang disabilitas (minimal 3 orang, idealnya beragam: netra/low vision, Tuli, daksa) | 1) Cari lowongan remote yang ramah pembaca layar. 2) Lamar dan unggah CV. 3) Cek status lamaran. | Berhasil/tidak, waktu, kesulitan navigasi, kejelasan info akomodasi |
| Tim HR / perekrut (minimal 2 orang) | 1) Buat lowongan beserta akomodasinya. 2) Lihat pelamar dan unduh CV. 3) Ubah status pelamar. | Berhasil/tidak, waktu, kemudahan form |

Alat bantu: kuesioner SUS (System Usability Scale), catatan observasi, serta uji manual dengan NVDA/VoiceOver dan keyboard saja.

---

## 8. Roadmap & Checklist

Status: ✅ selesai · 🟡 sedang dikerjakan · ⬜ belum

### Fase 0 — Setup
- ✅ Project Laravel 12 + repo git
- ✅ Push ke GitHub dan undang semua anggota tim

### Fase 1 — Database
- ✅ Migrasi seluruh tabel (bagian 5)
- ✅ Model + relasi + helper (label status, format gaji, dsb.)
- ✅ Seeder akomodasi & kategori
- ✅ DemoDataSeeder

### Fase 2 — Auth, layout & aksesibilitas
- ✅ Register (pilih peran; perusahaan sekaligus mengisi nama perusahaan) + login + logout
- ✅ Middleware `role` (dipakai di route pelamar, perusahaan, dan admin)
- ✅ Layout utama, `public/css/app.css` sesuai desain, dan panel aksesibilitas (kontras + ukuran teks, simpan di localStorage)
- ✅ Partial `form-errors`, `status-badge`, `pagination` + halaman referensi komponen `/ui-kit`

### Fase 3 — Pelamar
- ✅ Daftar lowongan + filter + pagination
- ✅ Detail lowongan + form lamar (upload CV)
- ✅ Dashboard status lamaran + tarik lamaran
- ✅ Simpan lowongan + halaman lowongan tersimpan
- ✅ Edit profil + kebutuhan akomodasi + privasi
- ✅ CRUD pengalaman
- ✅ CRUD pendidikan

### Fase 4 — Perusahaan
- ✅ Dashboard perusahaan (ringkasan + daftar lowongan)
- ✅ CRUD lowongan + akomodasi (form dengan pratinjau kartu, sesuai Figma "Edit lowongan")
- ✅ Daftar pelamar + unduh CV + ubah status
- ✅ Edit profil perusahaan + unggah dokumen legalitas

> 🎯 **Target ±70%: Fase 0–4 selesai, kecuali CRUD pendidikan dan edit profil perusahaan.**

### Fase 5 — Admin
- ✅ Dashboard admin (statistik)
- ✅ Verifikasi perusahaan + sembunyikan lowongan dari perusahaan yang belum terverifikasi
- ✅ Kelola pengguna (nonaktifkan akun, bukan hapus)
- ✅ Kelola kategori

### Fase 6 — Polish
- ⬜ Pesan validasi berbahasa Indonesia (`lang/id`)
- ⬜ Halaman 403/404 custom
- ⬜ Audit aksesibilitas memakai checklist bagian 3 + Lighthouse
- ⬜ Tampilan mobile/responsif

### Fase 7 — Pengujian & laporan
- ⬜ Uji dengan responden (bagian 7)
- ⬜ Perbaikan dari hasil uji
- ⬜ Screenshot + laporan + presentasi

### Fase 8 — Tambahan dari hasil survei (dikerjakan paling akhir, setelah Fase 0–7 beres)
Fitur ini muncul dari temuan survei di laporan. Jangan dikerjakan sebelum fase lain selesai, supaya tidak mengganggu fitur inti.
- ⬜ Migrasi: tabel `disability_types` + pivot `disability_type_job_listing`, kolom `responsibilities` & `additional_tasks` di `job_listings`, kolom `phone` & `address` di `companies`
- ⬜ `DisabilityTypeSeeder` + hubungkan lowongan contoh di `DemoDataSeeder`
- ⬜ Form lowongan: pilih jenis disabilitas yang diterima (wajib) + tugas inti/tambahan
- ⬜ Filter jenis disabilitas di pencarian + chip di kartu lowongan
- ⬜ Detail lowongan: tampilkan tugas inti/tambahan, jenis disabilitas yang diterima, serta alamat & kontak perusahaan
- ⬜ Profil perusahaan: isian alamat & kontak

---

## 9. Usulan Pembagian Tugas

| Anggota | Tanggung jawab utama |
|---|---|
| Ganesha | Koordinator, desain/UI, layout & CSS, panel aksesibilitas |
| Muhammad Rizki | Auth & middleware peran, DemoDataSeeder |
| Josep | Fitur pelamar: pencarian/filter, detail, lamar, dashboard |
| Jason | Fitur perusahaan: CRUD lowongan, pelamar, unduh CV, status |
| Ivan | Fitur admin, profil pelamar (pengalaman/pendidikan), pengujian responden |

Setiap orang mengerjakan di branch sendiri, lalu dibuka pull request ke `main` supaya kontribusi masing-masing tercatat.

---

## 10. Konvensi

- **Bahasa UI:** Indonesia. **Kode** (nama variabel, fungsi, tabel): Inggris.
- **Nama route:** sesuai tabel 4.2. **URL** berbahasa Indonesia.
- **Commit:** `feat:`, `fix:`, `style:`, `docs:`, `chore:` + deskripsi singkat.
- Jangan pakai Vite/npm. Semua CSS di `public/css/app.css`, dan JS kecil di `public/js/app.js`.
- Data sensitif (jenis disabilitas, CV) tidak pernah ditampilkan ke pihak yang tidak berhak.
