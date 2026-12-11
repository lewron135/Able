# Deploy Able ke Railway (paket Free)

Susunannya: **satu service** aplikasi, database **SQLite**, dan **satu volume** untuk database serta file upload.

## 1. Siapkan dua nilai rahasia

Jalankan di laptop dan salin hasilnya:

```bash
php artisan key:generate --show
```

Hasilnya dipakai untuk `APP_KEY`. Lalu buat sendiri password untuk akun demo (`DEMO_PASSWORD`), minimal 12 karakter. Jangan tulis keduanya di repo atau chat grup.

## 2. Buat service

1. Buka project di Railway. Kalau menumpang di project lama, hapus service dan volume yang tidak dipakai (datanya hilang permanen).
2. **Create** → **GitHub Repo** → pilih `lewron135/Setara`, branch `main`.
   Kalau repo tidak muncul, pemilik repo harus memberi Railway akses lewat GitHub.

Deploy pertama boleh gagal, karena variabelnya belum diisi.

## 3. Isi variabel

Buka service → tab **Variables** → **Raw Editor**, tempel, lalu ganti yang bertanda `<...>`:

```env
APP_NAME=Able
APP_ENV=production
APP_DEBUG=false
APP_KEY=<hasil key:generate --show>
APP_URL=https://<domain dari langkah 5>
APP_LOCALE=id
DB_CONNECTION=sqlite
DB_DATABASE=/app/storage/app/database.sqlite
DEMO_PASSWORD=<password buatanmu>
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
LOG_CHANNEL=stderr
RAILPACK_PHP_ROOT_DIR=/app/public
RAILPACK_PHP_EXTENSIONS=pdo_sqlite
```

## 4. Pasang volume

Klik kanan service (atau lewat menu Command Palette `Cmd + K`) → **Attach volume**, lalu isi mount path:

```
/app/storage/app
```

Tanpa volume, semua akun, lamaran, dan CV **hilang setiap deploy ulang**.

## 5. Buat domain

Service → **Settings** → **Networking** → **Generate Domain**. Salin alamatnya ke `APP_URL`, lalu **Deploy**.

Saat menyala, aplikasi otomatis menjalankan migrasi. Kalau database masih kosong, data contoh ikut diisi dengan password `DEMO_PASSWORD`.

## 6. Cek setelah online

- [ ] Beranda tampil lengkap dengan warnanya.
- [ ] Bisa masuk sebagai `admin@setara.test` dengan `DEMO_PASSWORD`.
- [ ] Daftar akun pelamar baru, lamar, unggah CV, lalu unduh lagi.
- [ ] Setelah **Redeploy**, akun dan CV tadi masih ada.
- [ ] `https://<domain>/storage/app/database.sqlite` dan `https://<domain>/.env` menampilkan **404**. Kalau file malah terunduh, matikan service dan periksa `RAILPACK_PHP_ROOT_DIR`.

## Kalau gagal

| Gejala di log | Penyebab |
|---|---|
| `Isi variabel DEMO_PASSWORD dulu` | `DEMO_PASSWORD` belum diisi |
| `No application encryption key` | `APP_KEY` belum diisi |
| `permission denied` pada `storage/app` | Tambahkan variabel `RAILWAY_RUN_UID=0` |
| `could not find driver` | Pastikan `RAILPACK_PHP_EXTENSIONS=pdo_sqlite` |

## Selama uji responden

- Paket Free punya jatah pemakaian bulanan. Pantau di halaman **Usage**; kalau habis, aplikasinya berhenti.
- Responden pelamar bisa daftar sendiri. Akun perusahaan baru perlu **diverifikasi admin** sebelum lowongannya tampil.
- Minta responden memakai CV contoh dan tidak perlu mengisi data disabilitas asli, kecuali sudah kamu jelaskan penggunaannya. Hapus datanya setelah pengujian selesai.
- Mengubah `DEMO_PASSWORD` setelah database terisi **tidak** mengganti password akun yang sudah ada.
