# DineFlow

**Reservasi meja & pesan makanan untuk restoran** — tamu memesan meja dan makanan secara online; staf mengelola menu, denah reservasi, dan layar dapur. Restoran contohnya: *Dapur Lada* (fiktif).

![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=flat-square&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=flat-square&logo=sqlite&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/tests-15_passing-2ea44f?style=flat-square)

> Proyek portofolio. Restoran, menu, dan tamu adalah **data contoh fiktif**; pembayaran hanya **simulasi**.

![Landing page](docs/desktop-01-landing.png)
![Dashboard admin](docs/desktop-02-admin-dashboard.png)

## Fitur

| Peran | Fitur |
|---|---|
| **Publik** | Beranda restoran dan menu per kategori (label pedas/vegetarian/favorit, menu habis ditandai) |
| **User** (tamu) | Reservasi meja: pilih tanggal, jumlah orang, dan jam; jam penuh tidak bisa dipilih; sistem memilih **meja terkecil yang muat** dan mencegah double-booking |
| | Batalkan reservasi paling lambat 2 jam sebelumnya |
| | Keranjang (session) → checkout ambil sendiri / makan di tempat, biaya layanan 5%, pembayaran simulasi; harga selalu diambil ulang dari database |
| | Pantau status pesanan: diterima → dimasak → siap → selesai |
| **Admin** (staf) | Layar dapur: antrean pesanan per status, penanda pesanan yang menunggu ≥ 25 menit |
| | Denah reservasi per meja × jam untuk tanggal mana pun, ubah status (duduk, selesai, tidak datang) |
| | CRUD menu, tandai habis/tersedia, menu signature |
| | Dashboard: penjualan hari ini, tamu per jam, tamu berikutnya, menu terlaris 7 hari |

Keamanan dasar: password di-hash, CSRF di semua form, rate limit login, role dicek di server, tamu hanya bisa membuka pesanan dan reservasinya sendiri, validasi semua input.

## Instalasi

```bash
git clone https://github.com/rizkan-jpeg/dineflow.git && cd dineflow
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan serve
```

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin (staf) | `admin@demo.test` | `password` |
| User (tamu) | `user@demo.test` | `password` |

## Tes

```bash
php artisan test   # 15 tes: login, role, keranjang & harga, menu habis, alokasi meja, pembatalan, privasi pesanan, alur dapur, CRUD menu
```

## Struktur

Dibangun di atas starter kit Laravel milik saya sendiri (auth admin/user, middleware role, layout, komponen Blade). File khusus DineFlow: `app/Models/{MenuItem,DiningTable,Reservation,Order,OrderItem}.php`, `app/Http/Controllers/{MenuController,CartController,ReservationController,CustomerController,Admin/*}.php`, `routes/project.php`, `resources/views`, `resources/css/theme.css`.

## Kredit

Foto dari [Unsplash](https://unsplash.com) (lisensi Unsplash): Jason Leung, Albert, Shibupavizha George, Mufid Majnun, Fahrizal Saugi, Akharis Ahmad, Baiq Daling, VK bro, R Eris, Aldino Hartan Putra, abror alifiano. Font: Fraunces & Outfit (Bunny Fonts).

Dikembangkan dengan bantuan AI (Claude): saya menentukan scope, arah desain, dan meninjau serta menguji hasilnya.
