# Sistem Kolaborasi Pendidikan & Industri

Sistem informasi web untuk mengelola kolaborasi antara perguruan tinggi dan mitra industri. Menghubungkan **mahasiswa**, **dosen**, **mitra industri**, dan **admin** dalam satu alur terpusat: publikasi program, pendaftaran, pengajuan penempatan, persetujuan, seleksi, pencatatan kegiatan, penilaian rubrik, hingga rekapitulasi dan pelaporan.

**Tim Kelompok 6 · TA 2025/2026**

---

## Fitur Utama

### Autentikasi & Akses
- Login berdasar peran: `admin`, `dosen`, `mahasiswa`, `mitra`
- Akun mahasiswa/dosen dibuat oleh admin; mitra dapat registrasi mandiri
- Lupa & reset kata sandi via token email
- Middleware `active` — blokir akun nonaktif

### Area Admin
| Fitur | Keterangan |
|---|---|
| Manajemen Pengguna | CRUD pengguna, toggles aktif/nonaktif, hapus logis |
| Impor CSV | Impor massal data awal (template tersedia) |
| Data Master | Program studi & periode akademik (CRUD) |
| Pengawasan Pengajuan | Tampilan read-only semua pengajuan penempatan |
| Rekapitulasi | Statistik per status, prodi, mitra, program |
| Ekspor Laporan | Unduh CSV rekap pendaftaran |

### Area Dosen
| Fitur | Keterangan |
|---|---|
| Persetujuan Pengajuan | Setujui / tolak / minta revisi (per pengajuan mahasiswa) |
| Bimbingan | Kelola sesi bimbingan (catatan, tanggal, status) |
| Penilaian Dosen | Rubrik 4 komponen: Kedisiplinan (25), Penguasaan (30), Kerjasama (20), Laporan (25) |

### Area Mitra Industri
| Fitur | Keterangan |
|---|---|
| Profil Perusahaan | CRUD data profil (nama, alamat, kontak, deskripsi) |
| Kelola Program | Buat, edit, terbitkan / tutup peluang (magang, KP, proyek, kunjungan) |
| Seleksi Pelamar | Terima / tolak mahasiswa yang masuk antrean |
| Penilaian Mitra | Rubrik: Kinerja, Disiplin, Kerja Sama |

### Area Mahasiswa
| Fitur | Keterangan |
|---|---|
| Katalog Program | Jelajahi peluang yang sudah dipublikasikan mitra |
| Pendaftaran & Pengajuan | Daftar program, isi formulir, unggah berkas |
| Pencatatan Kegiatan | Log kegiatan harian selama program berjalan |
| Kelola Dokumen | Unggah / ubah / hapus berkas pendukung |
| Laporan Final | Submit laporan akhir sebelum tenggat |
| Diskusi | Kirim komentar per pendaftaran untuk klarifikasi |
| Notifikasi | Arsip notifikasi, tandai baca |

### Bersama
| Fitur | Keterangan |
|---|---|
| Landing Page | Halaman publik tanpa login |
| Profil Akun | Update data pribadi & ganti kata sandi |
| Unduh Berkas | Akses dokumen privat dari storage |
| Log Aktivitas | Jejak aksi per pengguna |

---

## Stack Teknologi

| Layer | Teknologi |
|---|---|
| Framework | Laravel 13 (PHP ≥ 8.1) |
| Database | MySQL 8.x |
| Frontend | Blade + Tailwind CSS (responsif) |
| Aset | Vite + npm |
| Server Lokal | Laragon |
| DB Lokal | Laragon MySQL (default DB: `skp_db`) |

---

## Persyaratan

- PHP ≥ 8.1
- Composer
- MySQL 8.x (atau Laragon yang sudah termasuk)
- Node.js 18+ & npm
- Git

---

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/Fajar1180/Sistem-Kolaborasi-Pendidikan-Industri.git
cd Sistem-Kolaborasi-Pendidikan-Industri

# 2. Install dependensi
composer install
npm install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate
# Sesuaikan kredensial DB di .env (default Laragon: root / kosong)

# 4. Buat database (jika belum ada)
mysql -u root -e "CREATE DATABASE IF NOT EXISTS skp_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Migrasi + seeder
php artisan migrate --seed

# 6. Jalankan
php artisan serve
# → http://127.0.0.1:8000
```

> **Catatan:** `php artisan migrate --seed` membuat data sampel. Selalu jalankan setelah `git pull` untuk sinkronisasi skema.

### Akun dari Seeder

Semua password: `password`

| Peran | Email |
|---|---|
| Admin | `admin@skp.test` |
| Dosen | `dosen1@skp.test`, `dosen2@skp.test` |
| Mahasiswa | `mhs1@skp.test` s.d. `mhs5@skp.test` |
| Mitra | `mitra1@skp.test`, `mitra2@skp.test` |

---

## 🚀 Cara Menjalankan (Live Demo)

1. Clone & masuk ke repo:
   ```bash
   git clone https://github.com/Fajar1180/Sistem-Kolaborasi-Pendidikan-Industri.git
   cd Sistem-Kolaborasi-Pendidikan-Industri
   ```
2. Install dependensi:
   ```bash
   composer install
   npm install && npm run build
   ```
3. Siapkan environment + konfigurasi database:
   ```bash
   cp .env.example .env
   # di .env: DB_CONNECTION=mysql, DB_DATABASE=kolaborasi_db (atau skp_db), DB_USERNAME=root, DB_PASSWORD=(kosong untuk Laragon)
   php artisan key:generate
   ```
4. Migrasi + seeder:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan server:
   ```bash
   php artisan serve
   ```
6. Buka http://127.0.0.1:8000 lalu login dengan akun seeder di atas (password: `password`).

> Screenshot di bawah diambil dengan `php artisan serve --host=127.0.0.1 --port=8083`.

## 📸 Tampilan Aplikasi

### Beranda (Landing Page)

![Halaman beranda](docs/img/01-home.png)
*Halaman publik tanpa login, dengan tombol masuk & kontak admin.*

### Halaman Login

![Form login](docs/img/02-login.png)
*Login terpusat untuk semua peran (admin, dosen, mahasiswa, mitra).*

### Manajemen Pengguna (Admin)

![Manajemen pengguna](docs/img/03-admin-users.png)
*Area admin: daftar akun, toggle aktif/nonaktif, dan impor massal.*

### Pengawasan Pengajuan (Admin)

![Daftar pengajuan](docs/img/04-admin-pengajuan.png)
*Admin memantau seluruh pengajuan penempatan mahasiswa ke mitra.*

### Rekapitulasi (Admin)

![Rekapitulasi](docs/img/05-admin-rekap.png)
*Statistik pendaftaran per status/prodi/mitra/program, dapat diekspor Excel.*

---

## Struktur Proyek

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/            # Admin: pengguna, data master, rekap, impor CSV
│   │   ├── Auth/            # Login, reset password, register mitra
│   │   ├── Dosen/           # Persetujuan pengajuan, bimbingan, penilaian
│   │   ├── Mahasiswa/       # Katalog, pendaftaran, pengajuan, kegiatan, dokumen, laporan, komentar
│   │   ├── Mitra/           # Profil, program, seleksi pelamar, penilaian
│   │   ├── DashboardController.php
│   │   ├── DokumenController.php
│   │   ├── NotifikasiController.php
│   │   └── ProfileController.php
│   ├── Middleware/          # EnsureUserHasRole, EnsureUserIsActive
│   └── Requests/            # Form request per area
├── Models/                  # User, Mahasiswa, Dosen, Mitra, Program, Pendaftaran,
│                            # Kegiatan, Dokumen, Laporan, Bimbingan, Penilaian*,
│                            # Notifikasi, PeriodeAkademik, ProgramStudi, ActivityLog
├── Policies/                # Authorization per model
├── Events/                  # PendaftaranStatusBerubah
├── Listeners/               # KirimEmailStatusPenting
├── Mail/                    # StatusPendaftaranMail
├── Console/Commands/        # MulaiProgramBerjalan (jadwal otomatis)
└── Support/                 # RubrikPenilaian (konstanta + kalkulasi bobot)

database/
├── migrations/
└── seeders/

routes/
└── web.php                  # Semua rute (web, tanpa API terpisah)

config/
tests/
resources/
└── views/                   # Blade templates per area
```

---

## Konvensi

- **Bahasa kode:** Indonesia (nama kelas, method, variabel)
- **Branch utama:** `main` ( rilis ); branch kerja: `develop`
- **Alur PR:** `feature/*` → `develop` → review → `main` (oleh PM)

Detail: lihat [RULES.md](./RULES.md)

---

## Tim

| Peran | Nama |
|---|---|
| Project Leader / PM | Muhammad Fajar Nurjaman |
| System Analyst | Ikhsan |
| Backend Developer | Ilham Almunawar, Fazna Laisal Ramadhan |
| Frontend Developer | Fito Zulhian Jabatami |
| QA & Dokumentasi | Riphan Romadlon |
