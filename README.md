# SportBook — Marketplace Booking Lapangan Olahraga (Laravel 13)

**SportBook** adalah platform marketplace berbasis website yang menghubungkan pelanggan dengan banyak pemilik fasilitas olahraga. Pelanggan dapat mencari lapangan, melihat fasilitas dan harga, memeriksa jadwal yang tersedia, memesan, membayar, dan memberi ulasan. Pemilik mengelola tempat, lapangan, harga, dan reservasi. Administrator mengawasi seluruh platform.

Tampilan mengikuti sistem desain `DESIGN.md` (Nocturnal Dark UI, Emerald Glow, Liquid Glass) dan referensi `Tampilan_UI.html`.

## Tangkapan Layar

| Beranda | Login | Dashboard |
|---|---|---|
| [![Beranda SportBook](./docs/screenshots/homepage.png)](./docs/screenshots/homepage.png) | [![Login SportBook](./docs/screenshots/login.png)](./docs/screenshots/login.png) | [![Dashboard SportBook](./docs/screenshots/dashboard.png)](./docs/screenshots/dashboard.png) |

## Informasi Pengembang

Website SportBook dikembangkan oleh:

- **Nama:** Rehan
- **NIM:** 2403111283
- **Email:** [rehan1283@student.unri.ac.id](mailto:rehan1283@student.unri.ac.id)

Informasi ini ditampilkan sebagai atribusi kepemilikan proyek dan tidak boleh dihapus atau diubah tanpa izin pengembang.

## Teknologi

- Laravel 13 (monolith, Blade) dan PHP 8.3+
- MySQL
- Tailwind CSS (via CDN Play, tanpa proses build) dan JavaScript
- Chart.js (CDN) untuk grafik dashboard
- Laravel Authentication (session) dengan middleware role
- DomPDF (`dompdf/dompdf`) untuk laporan PDF
- Lucide Icons (CDN)

> Karena Tailwind, Chart.js, Lucide, dan Google Fonts dimuat dari CDN, komputer Anda perlu terhubung internet saat membuka aplikasi. Node.js/npm **tidak diperlukan**.

## Fitur

**Publik**: beranda sesuai desain, pencarian + filter lokasi/kategori/urutan, daftar lapangan, detail lapangan (fasilitas, daftar lapangan, ulasan), halaman Tentang dan Bantuan.

**Pelanggan**: registrasi/login, booking dengan slot jam real-time (cek bentrok), durasi 1–4 jam, pembayaran (simulasi: VA, e-wallet, QRIS, bayar di tempat), riwayat dan filter booking, pembatalan (minimal 2 jam sebelum main), ulasan setelah booking selesai, edit profil. Booking belum dibayar dibatalkan otomatis setelah 60 menit.

**Pemilik Lapangan**: dashboard statistik + grafik (Chart.js), CRUD tempat olahraga (upload foto), CRUD lapangan dan harga per jam, kelola reservasi (konfirmasi, selesai, batalkan, tandai lunas), laporan PDF per periode. Tempat baru berstatus *menunggu persetujuan* administrator.

**Administrator**: dashboard platform + grafik, manajemen pengguna (tambah, aktif/nonaktif, hapus), moderasi tempat (setujui/tangguhkan/hapus), CRUD kategori olahraga, semua reservasi, laporan PDF seluruh platform.

## Persyaratan Sistem

- PHP 8.3 atau lebih baru, dengan ekstensi: `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `gd` (atau `imagick`), `dom`
- Composer 2
- MySQL 8 / MariaDB 10.6+
- Koneksi internet (untuk CDN)

## Instalasi

```bash
# 1. Masuk ke folder project
cd sportbook

# 2. Pasang dependensi PHP
composer install

# 3. Salin file environment dan buat APP_KEY
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

### Konfigurasi `.env`

Sesuaikan koneksi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sportbook
DB_USERNAME=root
DB_PASSWORD=
```

### Membuat database MySQL

```sql
CREATE DATABASE sportbook CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Migration, seeder, dan storage

```bash
php artisan migrate --seed     # membuat tabel + data awal
php artisan storage:link       # agar foto upload dapat diakses
```

### Menjalankan aplikasi

```bash
php artisan serve
```

Buka <http://localhost:8000>. Untuk mengulang dari awal: `php artisan migrate:fresh --seed`.

## Akun Demo

Kata sandi semua akun: **`password`**

| Role | Email |
|------|-------|
| Administrator | `admin@sportbook.test` |
| Pemilik Lapangan | `owner@sportbook.test` (juga `owner2@…`, `owner3@…`) |
| Pelanggan | `customer@sportbook.test` (juga `dimas@…`, `nadia@…`, `fajar@…`) |

Halaman login menyediakan tombol pengisi otomatis untuk ketiga role.

## Struktur Singkat

```
app/Http/Controllers      Controller publik, pelanggan, Owner/, Admin/
app/Http/Middleware       RoleMiddleware (admin | owner | customer)
app/Models                User, Venue, Court, Category, Booking, Payment, Review
app/Support               Stats (data grafik), Pdf (DomPDF), Rupiah
database/migrations       Skema database
database/seeders         Data awal (akun, kategori, tempat, riwayat booking)
resources/views           Blade: layouts, partials, public, customer, owner, admin, pdf
public/css/sportbook.css  Sistem desain Liquid Glass dari referensi
routes/web.php            Seluruh rute
```

## Catatan

- Pembayaran bersifat **simulasi** (tidak ada gateway nyata); status pembayaran tersimpan di tabel `payments`.
- Foto contoh pada data seeder memakai URL eksternal; jika gagal dimuat, kartu menampilkan latar gradasi dan ikon olahraga.
- Konfigurasi lain memakai default framework Laravel 13; `config/app.php` hanya menimpa nama dan zona waktu (Asia/Jakarta).
