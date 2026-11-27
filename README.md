# FunTech.Ai — toko digital Laravel

Aplikasi Laravel 12 untuk katalog produk digital, keranjang, checkout, pembayaran transfer manual, verifikasi admin, stok bereservasi, pemenuhan pesanan, dan laporan Excel/PDF. Antarmuka berbahasa Indonesia; mata uang IDR dan zona waktu bisnis Asia/Jakarta. Logo asli ada di `public/images/logo.jpeg`. Gambar contoh etalase **bukan** produk yang otomatis dijual.

## Persyaratan

- PHP 8.2+ dan ekstensi umum Laravel: mbstring, openssl, PDO MySQL, fileinfo, tokenizer, XML, ctype, bcmath, GD, ZIP (untuk Excel dan gambar).
- Composer 2, Node.js 20+, npm, MySQL 8+ / MariaDB yang kompatibel.
- Akses jaringan untuk `composer install` dan `npm install` pada mesin tempat aplikasi dijalankan.

## Instalasi

```bash
cd funtech-ai
cp .env.example .env
# Buat database MySQL bernama funtech_ai; isi DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env.
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan store:create-admin
php artisan serve
```

Buka `http://localhost:8000`. **Jangan** publikasikan `.env`; atur `APP_DEBUG=false`, `APP_ENV=production`, `APP_URL`, HTTPS, backup MySQL, dan web root `public/` pada server produksi. Jalankan scheduler setiap menit:

```cron
* * * * * cd /path/to/funtech-ai && php artisan schedule:run >> /dev/null 2>&1
```

Selama pengembangan: `npm run dev` (terminal lain) atau `npm run build`. `store:create-admin` meminta email, nama, dan kata sandi minimal 12 karakter secara interaktif; tidak ada akun admin dengan kata sandi bawaan. Registrasi publik selalu membuat role `customer`.

## Pengaturan pembayaran dan produk

1. Masuk sebagai admin → **Pembayaran** → tambahkan transfer bank atau e-wallet, nama penerima, nomor tujuan, dan instruksi; aktifkan. Tanpa metode aktif, checkout tidak tersedia.
2. Admin → **Kategori** dan **Produk** untuk mengelola katalog. Produk baru berstok 0; tambahkan jumlah lewat **Stok** dengan alasan agar tercatat. Produk contoh hasil seeder berlabel `DEMO` dan bukan layanan/lisensi nyata.
3. Customer checkout dan mendapat nomor order, nominal, instruksi, serta batas waktu 24 jam. Stok langsung direservasi secara transaksional. Bukti disimpan di disk pribadi dan hanya admin dapat mengunduhnya.
4. Admin mengecek mutasi rekening, **nominal dan nomor pesanan**, kemudian menerima atau menolak bukti. Unggahan tidak pernah otomatis berstatus `paid`. Pesanan yang disetujui masuk `processing`; admin menandai `completed` setelah produk atau layanan benar-benar dipenuhi. Tidak ada kredensial produk yang dibuat otomatis.
5. Pesanan `waiting_payment` yang kedaluwarsa dikembalikan stoknya oleh `orders:expire` melalui scheduler (atau `php artisan orders:expire`). Bukti yang diunggah sebelum batas waktu menjadi `pending_verification` dan menunggu keputusan admin walaupun waktu bayar sudah lewat. Pembatalan atau penolakan mengembalikan stok sekali; pembayaran terverifikasi tidak bisa dibatalkan melalui UI karena belum ada alur refund.

## Laporan

Admin → **Laporan** memilih hari, minggu, bulan, tahun, atau rentang tanggal. Excel/PDF menggunakan **filter yang sama** dengan halaman dan memuat periode, zona waktu, jumlah transaksi, jumlah produk terjual, serta pendapatan. Pendapatan adalah jumlah `orders.total` dari order `paid` dalam periode `paid_at`, memakai harga snapshot saat checkout. Status gagal, kedaluwarsa, atau menunggu tidak dihitung. Grafik dashboard menggunakan tanggal bayar.

## Gateway (belum aktif)

`app/Services/PaymentGateway.php` adalah kontrak integrasi, `config/payment.php` secara eksplisit menonaktifkan gateway. Tidak ada callback publik yang dapat menandai pembayaran sebagai dibayar; tidak ada klaim pembayaran otomatis. Untuk mengaktifkan gateway kelak: pilih penyedia dan kontrak bisnisnya, siapkan kredensial pada `.env` server (jangan di frontend), implementasikan pembuatan transaksi serta verifikasi server-ke-server sesuai dokumentasi resmi penyedia, cocokkan ID/nomor order, IDR dan nominal, simpan ID peristiwa unik, proses callback dalam transaksi dengan lock order dan aturan transisi idempoten, lalu uji signature palsu, mismatch, duplikasi, dan urutan callback. Metode transfer manual tetap terpisah.

## Pengujian

Pada mesin yang memenuhi persyaratan (SQLite extension untuk pengujian):

```bash
composer install
php artisan test
```

Tes fitur meliputi pembatasan role admin, kepemilikan pesanan, reservasi/pelepasan stok, verifikasi bukti, penolakan, serta filter laporan dan ekspor. Untuk uji konkurensi stok secara realistis, gunakan MySQL dan dua proses checkout serentak; SQLite in-memory hanya memeriksa aturan sekuensial. Setelah instalasi, lakukan uji klik beranda → keranjang → login → checkout → bukti → admin review pada mesin Anda.

## Catatan keamanan dan batasan

- Model memakai snapshot harga, nama produk, dan instruksi rekening saat transaksi; perubahan katalog tidak menulis ulang riwayat.
- Bukti pembayaran berada di penyimpanan pribadi dan hanya tersedia lewat route admin. Gambar produk publik dibatasi format/ukuran; CSRF dan validasi form aktif.
- Refund, pengiriman lisensi otomatis, gateway otomatis, notifikasi WhatsApp/email dan bukti mutasi bank otomatis belum diimplementasikan; butuh penyedia, kredensial atau aturan bisnis. Jumlah stok adalah inventaris unit layanan/lisensi, bukan generator akun.
- Lingkungan penyusunan proyek ini tidak memiliki PHP/Composer dan tidak dapat mengakses registry paket, sehingga migrasi, build dependensi, dan tes Laravel belum dapat dieksekusi di sini. Jalankan langkah instalasi dan tes di lingkungan PHP yang tersedia.
