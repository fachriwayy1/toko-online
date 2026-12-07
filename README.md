# Wayyz Store: Toko Buku Online

Projek akhir mata kuliah **Pemrograman Web 2** (22TIF0433), S1 Teknik Informatika, Universitas Pamulang.

| | |
|---|---|
| Nama | Muhammad Fachri |
| NIM | 231011400885 |
| Kelas | 07TPLP021 |
| Dosen pengampu | Jaka Sutresna, S.Kom., M.Kom. |

## Deskripsi

Aplikasi toko buku online berbasis Laravel. Pelanggan dapat melihat katalog, memasukkan buku ke keranjang atau langsung membeli, mengisi alamat pengiriman, lalu membayar lewat **Midtrans Snap (mode sandbox)**. Admin mengelola kategori, produk, dan pesanan, serta melihat laporan penjualan yang dapat dicetak ke PDF.

## Fitur

**Pelanggan**
- Registrasi, login, dan pengaturan profil
- Katalog dengan pencarian dan filter kategori, serta halaman detail produk
- Keranjang (tambah, ubah jumlah, hapus) dan pembelian langsung tanpa keranjang
- Checkout dengan alamat pengiriman per kolom
- Pembayaran lewat Midtrans Snap, cek status pembayaran, dan riwayat pesanan

**Admin**
- Kelola kategori dan produk (termasuk unggah foto)
- Kelola pesanan: diproses, dikirim, selesai
- Laporan penjualan dengan filter tanggal dan cetak PDF

**Sistem**
- Webhook Midtrans dengan verifikasi signature dan nominal
- Stok dikunci saat checkout dan dikembalikan jika pesanan dibatalkan atau kedaluwarsa

## Teknologi

PHP 8.2+, Laravel 12, MySQL atau MariaDB, Blade dengan Tailwind CSS, Vite, Laravel Breeze, DomPDF, dan Midtrans PHP.

## Prasyarat

- PHP 8.2 atau lebih baru (ekstensi umum Laravel, termasuk `mbstring`, `pdo_mysql`, dan `gd`)
- Composer
- MySQL atau MariaDB (misalnya lewat XAMPP)
- Node.js LTS dan npm (tidak diperlukan jika folder `public/build` sudah tersedia di berkas yang diterima)
- Git

## Instalasi

```bash
# 1. Ambil kode dan masuk ke foldernya
git clone https://github.com/fachriwayy1/toko-online.git
cd toko-online

# 2. Pasang dependensi PHP
composer install

# 3. Salin file konfigurasi, lalu buat kunci aplikasi
copy .env.example .env        # di Linux atau macOS: cp .env.example .env
php artisan key:generate
```

4. Buat database kosong bernama `toko_online` (misalnya lewat phpMyAdmin), lalu cocokkan pengaturan `DB_USERNAME` dan `DB_PASSWORD` di file `.env`. Nilai bawaan sudah sesuai XAMPP (pengguna `root` tanpa kata sandi).

```bash
# 5. Buat tabel dan isi data contoh (akun, kategori, dan produk)
php artisan migrate --seed

# 6. Hubungkan folder penyimpanan agar foto produk tampil
php artisan storage:link

# 7. Pasang dan bangun aset tampilan (lewati bila folder public/build sudah ada)
npm install
npm run build

# 8. Jalankan aplikasi
php artisan serve
```

Buka **http://127.0.0.1:8000**.

Untuk pengembangan (tampilan berubah langsung), jalankan `npm run dev` di terminal terpisah sebagai pengganti `npm run build`.

Untuk mengulang database dari awal: `php artisan migrate:fresh --seed`.

## Akun contoh

| Role | Email | Kata sandi |
|---|---|---|
| Admin | `admin@toko.test` | `password` |
| Pelanggan | `pelanggan@toko.test` | `password` |

Kata sandi ini hanya untuk contoh. Akun baru yang mendaftar lewat halaman Daftar selalu berperan **pelanggan**.

## Pembayaran (Midtrans sandbox)

Fitur pembayaran memerlukan akun **Midtrans sandbox** (gratis, tanpa uang sungguhan). Tanpa kunci, seluruh fitur lain tetap berjalan, dan tombol bayar menampilkan pesan bahwa layanan pembayaran tidak dapat dihubungi.

1. Daftar di dashboard sandbox Midtrans, lalu buat **Server Key** di menu *Settings, Access Keys* (izin *Snap Checkout* = Write dan *Core API* = Read). Salin juga **Client Key** dan **Signature Secret Key**.
2. Isi di file `.env`:

```env
MIDTRANS_SERVER_KEY=...
MIDTRANS_CLIENT_KEY=...
MIDTRANS_SIGNATURE_KEY=...
MIDTRANS_IS_PRODUCTION=false
```

3. Jalankan `php artisan config:clear`.

**Uji pembayaran.** Buat pesanan, buka halamannya, klik *Bayar Sekarang*, lalu pakai kartu uji:

| Data | Nilai |
|---|---|
| Nomor kartu | `4811 1111 1111 1114` |
| Tanggal kedaluwarsa | bebas, asalkan di masa depan |
| CVV | `123` |
| Kode OTP | `112233` |

Setelah membayar, klik *Cek status pembayaran* agar status berubah menjadi "Sudah dibayar". Untuk virtual account dan QRIS, gunakan simulator di `simulator.sandbox.midtrans.com`. **Jangan membayar transaksi sandbox dengan pembayaran sungguhan.**

**Webhook (opsional).** Agar status berubah otomatis, Midtrans harus bisa menjangkau aplikasi. Jalankan terowongan, misalnya `ngrok http 8000`, lalu isi *Payment notification URL* di dashboard (*Settings, Payment*) dengan `https://alamat-ngrok-anda/midtrans/notification`.

## Struktur database

`users` (dengan kolom role), `categories`, `products`, `carts`, `cart_items`, `orders`, `order_items`, dan `payments`, ditambah tabel bawaan Laravel (`sessions`, `cache`, `jobs`). Seluruh tabel dibuat lewat migration.

## Keamanan

Validasi input di server, token CSRF, kata sandi ter-hash, pembatasan akses per role lewat middleware, pengecekan kepemilikan data (keranjang dan pesanan), pembatasan tipe dan ukuran unggahan, escape keluaran untuk mencegah XSS, perlindungan mass assignment, penguncian stok saat checkout, serta verifikasi signature dan nominal pada webhook. Kunci rahasia disimpan di `.env` dan tidak ikut Git.

Untuk demonstrasi, atur `APP_DEBUG=false` di `.env` agar pesan error teknis tidak tampil.

## Penggunaan AI dan referensi

AI (Claude, Anthropic) digunakan sebagai pemandu belajar untuk merancang struktur, menjelaskan kode, dan mencari penyebab error. Semua langkah dijalankan dan diuji sendiri. Referensi utama: dokumentasi resmi Laravel dan Midtrans. [tambahkan tutorial lain bila ada]

Sampul buku pada data contoh adalah ilustrasi tipografis buatan sendiri, bukan sampul asli. Harga dan stok adalah data contoh.

## Pengembangan lanjutan

Varian produk (misalnya format cetak dan e-book), ongkos kirim, ulasan produk, dan kupon diskon.