# Jajanku - Marketplace Digital UMKM UMC

Jajanku adalah aplikasi marketplace digital UMKM Universitas Muhammadiyah Cirebon berbasis **Laravel 8** dan **MySQL** yang dikembangkan oleh **Kelompok 5 TI23B** (Proyek PL / Capstone Project TIF-731).

## Aktor & Hak Akses
Aplikasi memiliki tiga aktor yang akses halamannya dijaga oleh `RoleMiddleware`:
- **Buyer (Pembeli)**: melihat katalog, mengelola keranjang, melakukan checkout, dan memantau pesanan.
- **Seller (Penjual)**: mengelola produk, memproses pesanan, menolak/menyetujui pembatalan pesanan.
- **Admin Kampus**: memverifikasi pendaftaran penjual dan mengatur biaya penanganan.

## Aturan Inti Aplikasi
1. Satu keranjang dan satu checkout hanya untuk **satu UMKM**.
2. Total pembayaran = `subtotal + biaya penanganan` (bawaan Rp 2.000 tetap, dapat diubah Admin).
3. Pembayaran dibagi otomatis ke UMKM dan platform (*split payment*) dengan tombol simulasi pembayaran.
4. Pesanan melewati tujuh status, dari **Menunggu Pembayaran** hingga **Selesai** setelah dikonfirmasi pembeli.

## Cara Menjalankan Proyek (Lokal)
1. Clone repositori:
   `git clone https://github.com/Nazwaall/jajan-umc-kel5.git`
   `cd jajan-umc-kel5`
2. Install dependensi PHP:
   `composer install`
3. Salin file environment dan buat application key:
   `cp .env.example .env`
   `php artisan key:generate`
4. Atur koneksi database MySQL di file `.env`, lalu jalankan migrasi dan seeder:
   `php artisan migrate --seed`
5. Jalankan server lokal:
   `php artisan serve`

## Akun Uji (`DatabaseSeeder`)
- **Admin**: `admin@umc.ac.id`
- **Seller**: `kantin.siti@umc.ac.id`, `kopi.mahasiswa@umc.ac.id`, `rina.craft@umc.ac.id`
- **Buyer**: `ahmad.fauzi@student.umc.ac.id`, `dewi.lestari@student.umc.ac.id`

## Tim Pengembang (Kelompok 5 TI23B)
- **Nazwa Alyssa Fauzia** — Developer 1
- **Siti Maefaulan** — Scrum Master
- **Camelia Nurazizah** — Product Owner
- **Muhammad Danil** — Developer 2
