[English](README.md) | Bahasa Indonesia

# Perpus App (Laravel)

Aplikasi perpustakaan berbasis Laravel dengan pemisahan area **Guest**, **User**, dan **Admin**.
Project ini sudah mendukung alur:

- register user -> status akun `pending`
- approval akun oleh admin
- user login setelah akun aktif
- pengajuan peminjaman buku
- admin proses `approve / reject / borrowed / returned`
- stok buku otomatis berkurang/bertambah

---

## Daftar Isi

1. [Fitur Utama](#fitur-utama)
2. [Teknologi](#teknologi)
3. [Struktur Folder](#struktur-folder)
4. [Quick Start (Docker)](#quick-start-docker)
5. [Akun Demo Seeder](#akun-demo-seeder)
6. [Tutorial Bergambar](#tutorial-bergambar)
7. [Alur Bisnis](#alur-bisnis)
8. [Perintah Penting](#perintah-penting)
9. [Troubleshooting](#troubleshooting)
10. [Catatan Pengembangan](#catatan-pengembangan)

---

## Fitur Utama

### Guest
- Landing page sederhana, modern, responsive.
- Lihat daftar buku + filter kategori + pencarian.
- Lihat detail buku.

### User
- Antre buku yang sedang habis, lalu dikabari lewat email dan di beranda saat tersedia.
- Ambil sampul asli dari Open Library dengan `php artisan library:covers`.
- Simpan buku untuk dibaca nanti.
- Mode terang dan gelap.
- Atur ulang kata sandi lewat email.
- Register akun (status default `pending`).
- Login hanya jika akun sudah `active`.
- Ajukan peminjaman buku.
- Kode transaksi otomatis (format: `TRX-YYYYMMDD-0001`).
- Masa pinjam 7 hari, dihitung sejak buku diserahkan.
- Perpanjang pinjaman satu kali, selama belum terlambat.
- Riwayat peminjaman + detail transaksi sendiri.
- Peringatan jatuh tempo dan denda di dashboard.
- Beri nilai dan ulasan untuk buku yang sudah dikembalikan.

### Admin
- Dashboard statistik.
- Kelola buku (CRUD + upload cover).
- Kelola kategori (CRUD).
- ACC akun user (`approve`, `reject`, `deactivate`, re-activate).
- Proses pengajuan peminjaman:
  - approve
  - reject
  - set dipinjam
  - set dikembalikan (denda dihitung otomatis)
  - catat pembayaran denda
- Meja layanan: cari anggota, pindai kode buku untuk meminjamkan, dan terima buku kembali di satu halaman.
- Grafik peminjaman di dashboard: per bulan dan per kategori.
- Laporan per periode: grafik, buku terpopuler, buku terlambat, denda, cetak, dan unduh CSV.
- Impor dan ekspor buku lewat CSV.
- Hapus ulasan yang tidak pantas.

![Halaman depan dengan rak buku](docs/images/catalogue.png)

![Meja layanan](docs/images/service-desk.png)

![Dashboard admin dengan grafik](docs/images/admin-dashboard.png)

![Laporan perpustakaan](docs/images/reports.png)

| Dashboard anggota | Ulasan buku |
| --- | --- |
| ![Dashboard anggota dengan peringatan jatuh tempo](docs/images/member-dashboard.png) | ![Formulir dan daftar ulasan](docs/images/reviews.png) |

### Validasi Bisnis
- User nonaktif tidak bisa login.
- User tidak bisa pinjam judul yang sama jika masih aktif (`pending/approved/borrowed`).
- Buku stok 0 tidak bisa dipinjam.
- Saat `returned`, stok buku bertambah otomatis.
- Satu anggota maksimal 5 buku (diajukan atau dipinjam).
- Terlambat kena denda Rp 1.000 per buku per hari.
- Anggota yang terlambat atau belum melunasi denda tidak bisa meminjam atau memperpanjang.
- Hanya admin yang bisa menandai buku sudah kembali.
- Buku dan anggota yang punya riwayat peminjaman tidak bisa dihapus.

### Pengaturan

Ubah di `.env`:

| Pengaturan | Bawaan | Arti |
| --- | --- | --- |
| `LIBRARY_LOAN_DAYS` | `7` | Lama pinjam (hari) |
| `LIBRARY_MAX_BOOKS` | `5` | Batas buku per anggota |
| `LIBRARY_RENEWAL_DAYS` | `7` | Tambahan hari saat diperpanjang |
| `LIBRARY_MAX_RENEWALS` | `1` | Batas perpanjangan per pinjaman |
| `LIBRARY_FINE_PER_DAY` | `1000` | Denda per buku per hari, `0` berarti tanpa denda |
| `LIBRARY_TIMEZONE` | `Asia/Jakarta` | Zona waktu jatuh tempo |

Email pengingat dikirim pukul 07.00 oleh container `scheduler`: sehari sebelum jatuh tempo, lalu saat terlambat 1, 3, dan 7 hari. Isi pengaturan `MAIL_*` supaya email terkirim.

---

## Teknologi

- Laravel 12
- PHP 8.2+
- MySQL 8
- Redis 7
- Blade + Tailwind CSS 4
- Docker + Docker Compose

---

## Struktur Folder

```bash
perpus-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   └── User/
│   │   └── Middleware/
│   ├── Models/
│   └── Services/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── layouts/
│   ├── components/
│   ├── auth/
│   ├── landing/
│   ├── user/
│   └── admin/
├── routes/web.php
├── docker-compose.yml
└── README.md
```

---

## Quick Start (Docker)

### 1) Jalankan container

```bash
cd ~/perpus-app
cp .env.example .env
docker compose build
docker compose run --rm app composer install
docker compose run --rm app php artisan key:generate
docker compose up -d

# Siapkan tampilan (ulangi setiap kali tampilan berubah)
docker run --rm -v "$PWD":/app -w /app node:22-alpine sh -c "npm ci && npm run build"
```

### 2) Jalankan migration + seeder

```bash
docker exec perpus-app php artisan migrate --force
docker exec perpus-app php artisan db:seed --force
docker exec perpus-app php artisan storage:link
```

### 3) Buka aplikasi

- `http://localhost:8091`

---

## Akun Demo Seeder

Setelah `db:seed`, akun default:

- Admin: `admin@perpus.test` / `password123`
- User aktif: `user@perpus.test` / `password123`
- User pending: `pending@perpus.test` / `password123`

> Jika sebelumnya database Anda sudah berisi data lama, akun login bisa berbeda.
> Cek dengan query SQL atau jalankan `migrate:fresh --seed` jika ingin benar-benar ulang dari nol.

---

## Tutorial Bergambar

### 1. Start project

![Tutorial Start](docs/images/tutorial-01-start.svg)

### 2. Migrate + seed

![Tutorial Migrate Seed](docs/images/tutorial-02-migrate-seed.svg)

### 3. ACC akun user

![Tutorial Approve User](docs/images/tutorial-03-approve-user.svg)

### 4. Alur peminjaman

![Tutorial Borrow Flow](docs/images/tutorial-04-borrow-flow.svg)

### 5. Peta akses role

![Tutorial Role Map](docs/images/tutorial-05-role-map.svg)

---

## Alur Bisnis

### Register -> Pending -> ACC Admin -> Login
1. User register.
2. Sistem simpan `status_akun = pending`.
3. Admin buka menu `ACC Akun`.
4. Admin klik `ACC`.
5. User bisa login.

### Pengajuan Peminjaman
1. User memilih buku.
2. Sistem generate kode transaksi otomatis.
3. Pengajuan masuk status `pending`.
4. Admin review dan approve/reject.

### Dipinjam -> Dikembalikan
1. Admin set transaksi ke `borrowed` (stok berkurang).
2. Saat buku kembali, admin set ke `returned` (stok bertambah, denda dihitung bila terlambat).
3. Bila ada denda, admin menekan `Denda dibayar` setelah menerima uangnya.

```mermaid
flowchart LR
    A[Anggota mengajukan] --> B{Admin memeriksa}
    B -->|Ditolak| C[Ditolak]
    B -->|Disetujui| D[Disetujui]
    D -->|Buku diserahkan| E[Dipinjam 7 hari]
    E -->|Diperpanjang sekali| E
    E -->|Admin menerima buku| F{Terlambat?}
    F -->|Tidak| G[Selesai]
    F -->|Ya| H[Ada denda]
    H -->|Denda dibayar| G
```

---

## Perintah Penting

```bash
# Cek container
docker compose ps

# Cek log app
docker logs -f perpus-app

# Cek route
docker exec perpus-app php artisan route:list

# Cek status migration
docker exec perpus-app php artisan migrate:status

# Clear cache
docker exec perpus-app php artisan optimize:clear

# Re-seed data
docker exec perpus-app php artisan db:seed --force
```

---

## Deploy ke Vercel

Project ini adalah Laravel full-stack, jadi Vercel perlu entrypoint PHP dan build asset Vite.
Konfigurasi dasar untuk itu sudah disiapkan lewat:

- `vercel.json`
- `api/index.php`
- script Composer `vercel`

### Environment variable minimal di Vercel

Isi variable berikut di dashboard Vercel:

- `APP_KEY`
- `APP_URL`
- `DB_CONNECTION`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

Disarankan juga:

- `LOG_CHANNEL=stderr`
- `CACHE_STORE=array`
- `SESSION_DRIVER=cookie`
- `QUEUE_CONNECTION=sync`

### Catatan penting

- Migration database jangan dijalankan otomatis di build. Jalankan manual ke database production Anda.
- Upload file lokal (`storage/app/public`) tidak cocok untuk Vercel karena filesystem function bersifat read-only/ephemeral saat runtime.
- Jika ingin cover buku tetap persisten di production, pindahkan storage ke layanan object storage seperti S3 atau Vercel Blob.

---

## Troubleshooting

### 1) Error `Unknown column 'status_akun'`
Migration belum dijalankan.

```bash
docker exec perpus-app php artisan migrate --force
```

### 2) Login admin gagal
- Pastikan akun ada di tabel `users`.
- Jalankan ulang seeder:

```bash
docker exec perpus-app php artisan db:seed --force
```

### 3) Cover buku tidak tampil
Pastikan symbolic link storage sudah dibuat:

```bash
docker exec perpus-app php artisan storage:link
```

### 4) UI tidak update setelah edit
Lakukan hard refresh browser: `Ctrl + F5`.

---

## Catatan Pengembangan

- Query landing sudah dioptimasi (select kolom seperlunya + cache kategori).
- Untuk trafik lebih besar, pertimbangkan:
  - Redis cache untuk list buku per halaman/filter
  - eager loading selektif di semua listing
  - index database untuk kolom pencarian (`title`, `code`, `author`, `category_id`)

---

## Lisensi

Mengikuti lisensi pada file [LICENSE](LICENSE).
