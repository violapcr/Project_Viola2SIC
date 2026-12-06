# Maison Jemta

Sistem informasi pemesanan produk bakery berbasis web, dikembangkan dengan Laravel.
Proyek akhir semester mata kuliah Framework, Politeknik Caltex Riau.

## Fitur

**Halaman pelanggan**
- Beranda, produk, kategori, detail produk, dan About us
- Pencarian, filter kategori, dan pagination
- Formulir pemesanan dengan validasi dan total otomatis
- Konfirmasi pesanan lewat WhatsApp

**Halaman admin**
- Login dan logout
- Dashboard ringkasan data
- Kelola kategori dan produk, termasuk upload foto
- Daftar pesanan: cari, filter status, detail, dan ubah status
  (Menunggu, Diproses, Selesai)

## Teknologi

Laravel 13, PHP 8.4, MySQL, Blade, HTML, CSS, Git dan GitHub

## Database

`users`, `categories`, `products`, `orders`, `order_details`

## Cara menjalankan

1. Clone repositori
   ```bash
   git clone https://github.com/violapcr/Project_Viola2SIC.git
   cd Project_Viola2SIC
   ```
2. Pasang dependensi
   ```bash
   composer install
   ```
3. Siapkan konfigurasi
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database `alzuvi_bakery` di MySQL, lalu sesuaikan bagian `DB_` di `.env`
5. Buat tabel dan data awal
   ```bash
   php artisan migrate --seed
   ```
6. Aktifkan penyimpanan foto dan jalankan aplikasi
   ```bash
   php artisan storage:link
   php artisan serve
   ```
7. Buka `http://127.0.0.1:8000`

## Akun admin (data seeder)

| Email | Kata sandi |
|---|---|
| `admin@alzuvi.test` | `password` |

Halaman login: `/login`. Akun ini hanya untuk percobaan lokal.

## Pembuat

Viola Dias Zahra, NIM 2557301127, Kelas 2 SI C
Dosen pengampu: Anggy Trisnadoli, S.S.T., M.T.