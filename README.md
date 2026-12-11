# Edukasi Etika Digital & Anti-Cyberbullying

Aplikasi pembelajaran interaktif untuk membantu remaja memahami etika digital,
keamanan online, dan pencegahan cyberbullying. Dibangun menggunakan Laravel.

## Fitur

- Halaman beranda dan materi edukasi.
- Kuis interaktif tentang etika digital dan cyberbullying.
- Papan ranking, statistik skor, dan distribusi hasil kuis.
- Penyimpanan hasil kuis menggunakan SQLite secara default.

## Teknologi

- PHP 8.3 atau lebih baru dan Laravel 13.
- SQLite dengan ekstensi PHP `pdo_sqlite`.
- Node.js dan npm untuk membangun CSS/JavaScript menggunakan Vite.

## Persiapan

Pastikan PHP, Composer, Node.js, dan npm sudah terpasang. Periksa file `php.ini`
aktif dengan perintah:

```powershell
php --ini
```

Pastikan ekstensi SQLite aktif di `php.ini`:

```ini
extension=pdo_sqlite
```

Jika baris tersebut diawali tanda `;`, hapus tanda itu lalu buka terminal baru.

## Instalasi

Jalankan perintah berikut dari folder proyek:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File -Path database/database.sqlite }
php artisan key:generate
php artisan migrate
npm install
npm run build
```

Jangan jalankan ulang `php artisan key:generate` pada aplikasi yang sudah
digunakan karena akan mengganti kunci enkripsi aplikasi.

## Menjalankan aplikasi

```powershell
php artisan serve
```

Buka [http://127.0.0.1:8000](http://127.0.0.1:8000).

Untuk pengembangan frontend dengan Vite, jalankan `npm run dev` di terminal
terpisah.

## Halaman

| URL | Halaman |
| --- | --- |
| `/` | Beranda |
| `/materi` | Materi pembelajaran |
| `/kuis` | Kuis |
| `/kuis/ranking` | Papan ranking |
| `/about` | Tentang aplikasi |

## Database

Konfigurasi bawaan memakai SQLite. File database berada di
`database/database.sqlite`; skema tabel dibuat melalui migrasi:

```powershell
php artisan migrate
```

Jika ingin memakai MySQL, ubah `DB_CONNECTION` dan pengaturan koneksi lainnya
di `.env`, pastikan server MySQL aktif, lalu jalankan migrasi.

## Pengujian

```powershell
php artisan test
```

Pastikan `pdo_sqlite` aktif agar pengujian database dan fitur ranking dapat
dijalankan.

## Pemecahan masalah

- **`could not find driver`**: aktifkan `extension=pdo_sqlite` pada `php.ini`
  yang ditampilkan oleh `php --ini`, lalu buka ulang terminal.
- **Koneksi MySQL ditolak**: pastikan server MySQL aktif atau gunakan konfigurasi
  SQLite bawaan.
- **Manifest Vite tidak ditemukan**: jalankan `npm install` dan `npm run build`.
- **Kunci aplikasi belum tersedia**: jalankan `php artisan key:generate` saat
  pertama menyiapkan aplikasi.
