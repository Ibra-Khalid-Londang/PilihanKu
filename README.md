# PilihanKu

PilihanKu adalah aplikasi web untuk mengelola tautan afiliasi dan membagikannya melalui satu katalog. Pengunjung dapat mencari produk, memilih kategori, lalu membuka penawaran di marketplace. Bagi afiliator, setiap klik menjadi bahan untuk menentukan produk mana yang layak dipromosikan berikutnya.

[**Coba PilihanKu langsung**](https://pilihanku-ibra-demo.vercel.app/) · [Dashboard afiliator](https://pilihanku-ibra-demo.vercel.app/dashboard)

## Coba tanpa instalasi

1. Buka katalog dan cari [jeans](https://pilihanku-ibra-demo.vercel.app/?search=jeans) atau pilih kategori.
2. Klik kartu produk. Demo mencatat klik dan membuka laporan simulasi tanpa mengarahkan kamu ke marketplace.
3. Buka dashboard untuk melihat tren klik dan produk terpopuler.

Demo publik memakai 24 produk dalam 6 kategori dan riwayat klik simulasi. Akses dashboard tidak memerlukan login. Perubahan bersifat sementara dan dapat hilang saat server berganti. Gunakan instalasi lokal untuk mengunggah foto, mengedit produk, dan mencoba tautan afiliasi sendiri.

![Katalog PilihanKu dengan foto produk, pencarian, dan filter kategori](portofolio/01-katalog.png)

## Fitur

- **Katalog publik.** Pengunjung dapat mencari produk berdasarkan nama atau kata kunci, memfilter kategori, dan membuka tautan marketplace tanpa login.
- **Manajemen katalog.** Afiliator dapat menambah, mengedit, dan menghapus produk serta kategori. Foto dan tautan afiliasi dimasukkan secara manual.
- **Analitik klik.** Dashboard menampilkan tren tujuh hari terakhir serta produk dan kategori dengan klik terbanyak pada bulan berjalan. Metrik ini mengukur kunjungan ke tautan produk.
- **Pengingat peninjauan.** Produk yang terakhir diperbarui lebih dari tujuh hari lalu masuk daftar pemeriksaan. Klik pengunjung tidak mengubah tanggal pembaruan produk.
- **Laporan PDF.** Afiliator dapat mengunduh ringkasan katalog, peringkat produk bulanan, dan rincian klik per produk.

## Pratinjau dashboard

![Dashboard afiliator dengan tren klik, peringkat produk, kontribusi kategori, dan daftar tautan yang perlu ditinjau](portofolio/02-dashboard.png)

Screenshot berasal dari katalog lokal berisi **51 produk dalam 6 kategori**. Instalasi baru dimulai dengan katalog kosong. [Lihat screenshot manajemen produk, laporan, dan tampilan mobile](portofolio/).

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Backend | PHP, Laravel 12, Eloquent ORM |
| Antarmuka | Blade, HTML, CSS, Tailwind CSS 3, JavaScript, Alpine.js |
| Database | MySQL pada demo lokal, SQLite untuk instalasi cepat dan pengujian |
| Grafik dan laporan | SVG untuk tren klik, Dompdf untuk ekspor PDF |
| Pengembangan | Composer, npm, Vite 7, Laragon pada Windows |
| Pengujian otomatis | PHPUnit |

## Menjalankan proyek

### Instalasi pertama dari GitHub

Panduan ini menggunakan **PowerShell**, PHP **8.3 atau 8.4** dengan ekstensi PDO SQLite, Composer 2, serta Node.js **22.12 atau lebih baru** dengan npm. SQLite mengikuti konfigurasi bawaan `.env.example`.

1. Clone repositori dan masuk ke folder proyek.

   ```powershell
   git clone https://github.com/Ibra-Khalid-Londang/PilihanKu.git
   cd PilihanKu
   ```

2. Siapkan konfigurasi dan dependensi pada folder hasil clone.

   ```powershell
   Copy-Item .env.example .env
   composer install
   npm ci
   php artisan key:generate
   ```

3. Siapkan database, akses foto produk, dan aset tampilan.

   ```powershell
   if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
   php artisan migrate
   php artisan storage:link
   npm run build
   php artisan serve
   ```

4. Buka [katalog lokal](http://127.0.0.1:8000). Untuk mengisi katalog baru, [buat akun lokal](http://127.0.0.1:8000/register), tambahkan kategori, lalu tambahkan produk beserta foto dan tautannya.

### Menjalankan kembali proyek yang sudah ada

Untuk proyek yang sudah memiliki `.env`, database, dan aset hasil build, buka terminal di folder proyek dan jalankan `php artisan serve`. Jika memakai MySQL di Laragon, nyalakan layanan MySQL terlebih dahulu. Untuk mengedit tampilan dengan pembaruan otomatis, jalankan `npm run dev` pada terminal kedua dan tetap buka aplikasi melalui alamat Laravel.

## Pengujian

Dari folder proyek, jalankan:

```shell
php vendor/bin/phpunit
```

Konfigurasi pengujian memakai SQLite dalam memori. Skenario yang dicakup meliputi autentikasi, profil, pengelolaan produk dan kategori, serta pencatatan klik tanpa mengubah umur tautan.
