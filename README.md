# Personal Branding Website — AFL-2 Web Development

**Nama:** Jessy Rosinta  
**NIM:** 0706012424022

## Deskripsi

Proyek ini merupakan pengembangan website personal branding dari tugas AFL-1 menggunakan Laravel 12. Pada AFL-2, data portofolio dan blog yang sebelumnya berupa data contoh dikembangkan agar dapat dikelola menggunakan database MySQL.

Website memiliki halaman Beranda, Tentang, Portofolio, Blog, dan Kontak. Tersedia pula halaman admin untuk mengelola portofolio dan artikel.

## Fitur yang Diterapkan

- **Migration dan Model:** membuat struktur tabel MySQL dan mengelola data melalui Eloquent.
- **Relationship:** relasi portofolio dengan teknologi, blog dengan kategori, dan blog dengan komentar.
- **Factory dan Seeder:** membuat data awal sebanyak 15 portofolio, 25 artikel blog, kategori, teknologi, serta komentar dummy.
- **CRUD:** menambah, menampilkan, mengubah, dan menghapus data portofolio serta blog melalui halaman admin.
- **Search, Sort, dan Pagination:** mencari, mengurutkan, dan membagi daftar data ke beberapa halaman.
- **Upload gambar:** mengunggah gambar portofolio dan sampul artikel dengan validasi format dan ukuran maksimal 5 MB.
- **Blade dan Components:** menampilkan data dinamis dengan tampilan yang konsisten dan responsif.

Tabel utama yang digunakan: `technologies`, `portfolios`, `portfolio_technologies`, `categories`, `blogs`, dan `blog_comments`.

## Menjalankan Proyek

Persyaratan: PHP 8.2 atau lebih baru, Composer, dan MySQL.

1. Buat database kosong bernama `jessy_portfolio`.
2. Buka folder proyek di Terminal dan jalankan:

```
composer install
cp .env.example .env
php artisan key:generate
```

3. Sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`.
4. Jalankan:

```
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000` untuk melihat website. Halaman pengelolaan tersedia di `/admin` dalam lingkungan lokal.

Untuk menjalankan pengujian:

```
php artisan test
```

## Foto Profil

Foto pribadi dapat disimpan dengan nama `foto-jessy.jpg` di folder `public/assets/img/`. Format `.jpeg`, `.png`, dan `.webp` juga didukung dengan nama dasar yang sama. Foto akan ditampilkan pada Beranda, Tentang, dan navbar. Jika belum ada foto, website menggunakan ilustrasi/inisial bawaan.

## Penggunaan AI

AI digunakan sebagai alat bantu dalam penyusunan kode dan pembuatan konten dummy artikel blog & portfolio. Konten tersebut digunakan untuk mencoba fitur pengelolaan data pada website.