# School Library

[English](README.md) | Bahasa Indonesia

![Laravel 12](https://img.shields.io/badge/Laravel-12-ff2d20?logo=laravel&logoColor=white) ![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777bb4?logo=php&logoColor=white) ![MySQL 8](https://img.shields.io/badge/MySQL-8-4479a1?logo=mysql&logoColor=white) ![Lisensi: MIT](https://img.shields.io/badge/Lisensi-MIT-16a34a)

Aplikasi perpustakaan sekolah untuk mencari buku, mengajukan pinjaman, dan mencatat pengembalian. Setiap akun baru disetujui petugas dulu sebelum bisa meminjam.

![Katalog dengan pencarian, kategori, dan sampul buku](docs/images/catalogue.png)

## Fitur

**Untuk pengunjung dan anggota**

- Cari buku, saring per kategori, dan lihat detailnya.
- Ajukan pinjaman, perpanjang satu kali, dan lihat riwayatnya.
- Antre buku yang sedang habis. Urutan pertama dikabari lewat email dan di berandanya. Bukunya tidak disimpankan, dan setelah dua hari giliran pindah ke anggota berikutnya.
- Simpan buku untuk dibaca nanti, dan beri ulasan setelah mengembalikan buku.
- Atur ulang kata sandi lewat email.

**Untuk petugas**

- **Meja layanan**: cari anggota, pindai atau ketik kode buku untuk meminjamkan, dan terima buku kembali di satu halaman.
- Setujui akun dan pengajuan pinjaman, serta catat pembayaran denda.
- Kelola buku, sampul, dan kategori. Impor CSV menyimpan semua baris atau tidak sama sekali.
- Grafik peminjaman per waktu, kategori, dan buku, ditambah daftar buku terlambat dan denda. Laporan bisa dicetak atau diunduh sebagai CSV.
- Email pengingat sehari sebelum jatuh tempo, lalu saat terlambat 1, 3, dan 7 hari.

Tampilannya ringkas, nyaman di HP, dan punya mode terang dan gelap.

![Meja layanan](docs/images/service-desk.png)

![Beranda admin dengan grafik peminjaman](docs/images/admin-dashboard.png)

![Laporan perpustakaan](docs/images/reports.png)

| Beranda anggota | Ulasan buku |
| --- | --- |
| ![Beranda anggota dengan tanggal kembali](docs/images/member-dashboard.png) | ![Formulir dan daftar ulasan](docs/images/reviews.png) |

## Aturan peminjaman

- Akun yang belum aktif tidak bisa masuk.
- Satu anggota maksimal 5 buku, termasuk yang masih diajukan.
- Judul yang sama tidak bisa dipinjam dua kali sekaligus.
- Buku yang stoknya habis tidak bisa dipinjam.
- Stok berkurang saat buku diserahkan dan bertambah saat dikembalikan.
- Terlambat kena denda Rp 1.000 per buku per hari.
- Anggota yang terlambat atau belum melunasi denda tidak bisa meminjam atau memperpanjang.
- Buku dan anggota yang punya riwayat peminjaman tidak bisa dihapus.

## Cara memasang

Yang dibutuhkan hanya Docker dengan Docker Compose.

```bash
git clone https://github.com/sulaksana23/school-library.git
cd school-library
cp .env.example .env
docker compose build
docker compose run --rm app composer install
docker compose run --rm app php artisan key:generate
docker compose up -d
docker run --rm -v "$PWD":/app -w /app node:22-alpine sh -c "npm ci && npm run build"
docker exec perpus-app php artisan migrate --force
docker exec perpus-app php artisan db:seed --force
docker exec perpus-app php artisan storage:link
```

Buka `http://localhost:8091`, lalu masuk dengan akun contoh. Kata sandi ketiganya `password123`.

| Peran | Email |
| --- | --- |
| Admin | `admin@perpus.test` |
| Anggota aktif | `user@perpus.test` |
| Anggota menunggu persetujuan | `pending@perpus.test` |

`db:seed` juga mengisi 20 buku dan riwayat pinjaman setahun supaya grafiknya ada isinya. Semua itu hanya untuk mencoba. Jangan jalankan `db:seed` di server yang dipakai sungguhan.

## Sampul buku

Buku tanpa gambar mendapat sampul bermotif, dengan warna sesuai kategorinya. Untuk mengambil sampul asli dari Open Library:

```bash
docker exec perpus-app php artisan library:covers
```

Perintah ini hanya mengisi sampul yang belum ada, dan hanya bila judul dan pengarangnya cocok. Periksa hasilnya, karena kadang yang didapat edisi bahasa lain. Hak cipta sampul milik penerbitnya, jadi gambarnya tersimpan di `storage` dan tidak ikut ke repositori. Sampul juga bisa diunggah sendiri di halaman ubah buku.

## Memperbarui

Setelah mengambil versi baru:

```bash
docker exec perpus-app php artisan migrate --force
docker run --rm -v "$PWD":/app -w /app node:22-alpine sh -c "npm ci && npm run build"
```

## Alur peminjaman

1. Anggota mendaftar, lalu petugas menyetujuinya di menu **Persetujuan akun**.
2. Anggota mengajukan buku dan mendapat kode pinjaman, misalnya `TRX-20270101-0001`.
3. Petugas menekan **Setujui**, lalu **Serahkan buku** saat anggota mengambilnya. Masa pinjam dihitung sejak saat itu.
4. Saat buku kembali, petugas menekan **Terima kembali**. Kalau terlambat, dendanya dihitung otomatis.
5. Setelah uang denda diterima, petugas menekan **Denda dibayar**.

Di **Meja layanan**, petugas bisa meminjamkan buku langsung tanpa langkah 2 dan 3.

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

## Pengaturan

Ubah di `.env`:

| Pengaturan | Bawaan | Arti |
| --- | --- | --- |
| `LIBRARY_LOAN_DAYS` | `7` | Lama pinjam (hari) |
| `LIBRARY_MAX_BOOKS` | `5` | Batas buku per anggota |
| `LIBRARY_RENEWAL_DAYS` | `7` | Tambahan hari saat diperpanjang |
| `LIBRARY_MAX_RENEWALS` | `1` | Batas perpanjangan per pinjaman |
| `LIBRARY_FINE_PER_DAY` | `1000` | Denda per buku per hari, `0` berarti tanpa denda |
| `LIBRARY_TIMEZONE` | `Asia/Jakarta` | Zona waktu jatuh tempo |

Email pengingat, antrean, dan atur ulang kata sandi baru terkirim setelah `MAIL_*` diisi. Container `scheduler` mengirim pengingat dan memajukan antrean setiap pukul 07.00. Tanpa Docker, jalankan `php artisan schedule:run` setiap menit lewat cron.

## Perintah yang sering dipakai

```bash
docker compose ps                                    # lihat container
docker logs -f perpus-app                            # lihat log
docker exec perpus-app php artisan test              # jalankan tes
docker exec perpus-app php artisan migrate:status    # cek migrasi
docker exec perpus-app php artisan optimize:clear    # bersihkan cache
```

## Kalau ada masalah

| Masalah | Yang dilakukan |
| --- | --- |
| Muncul `Vite manifest not found` | Bangun tampilannya dengan perintah `npm ci && npm run build` di atas. |
| Muncul `Unknown column` atau `Table doesn't exist` | Jalankan `docker exec perpus-app php artisan migrate --force`. |
| Sampul tidak tampil | Jalankan `docker exec perpus-app php artisan storage:link`. |
| Akun contoh tidak bisa masuk | Pastikan `db:seed` sudah dijalankan di komputer percobaan. |
| Tampilan belum berubah | Bangun ulang tampilannya, lalu tekan `Ctrl + F5`. |

## Memasang di Vercel

Pengaturan dasarnya ada di `vercel.json` dan `api/index.php`, tetapi versi terbaru belum dicoba di Vercel.

- Wajib diisi: `APP_KEY`, `APP_URL`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
- Disarankan: `LOG_CHANNEL=stderr`, `CACHE_STORE=array`, `SESSION_DRIVER=cookie`, `QUEUE_CONNECTION=sync`.
- Jalankan migrasi sendiri ke database produksi. Jangan taruh di proses build.
- Berkas unggahan tidak bertahan di Vercel, jadi sampul dan foto perlu penyimpanan seperti S3.
- Pengingat dan antrean butuh jadwal harian yang menjalankan `library:remind`.

## Teknologi

Laravel 12, PHP 8.2+, MySQL 8, Redis 7, Blade, Tailwind CSS 4, Docker Compose.

## Lisensi

[MIT](LICENSE)
