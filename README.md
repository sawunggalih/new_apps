# new_apps

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Menjalankan dengan Docker

Persyaratan: Docker Engine, Docker Compose, Node.js, dan npm.

```bash
npm install
npm run build
docker compose up --build
```

Bangun ulang aset dengan `npm run build` setelah mengubah Tailwind atau JavaScript.

Buka aplikasi dari komputer host di [http://localhost:8080](http://localhost:8080). Port web dipublikasikan ke seluruh antarmuka host; dari perangkat lain dalam jaringan yang sama, gunakan `http://IP_HOST:8080` dan pastikan firewall mengizinkan port 8080.

Container membuat `.env` dan `APP_KEY` secara otomatis pada startup pertama. Database MySQL berjalan sebagai service `database`; jalankan migrasi saat diperlukan:

```bash
docker compose exec app php artisan migrate
```

Untuk menghubungkan Navicat dari komputer host, gunakan host `127.0.0.1` dan port `3310`. Pilih database, username, dan password yang tercantum di `.env`. Aplikasi Laravel tetap terhubung ke MySQL melalui `database:3306` di jaringan Docker.

Untuk menghentikan container, tekan `Ctrl+C` atau jalankan `docker compose down`. Data MySQL tetap tersimpan di volume Docker.

## Login dan reset kata sandi

- Pendaftaran akun: `/register`
- Halaman login: `/login`
- Lupa kata sandi: `/forgot-password`
- Setelah login, pengguna diarahkan ke `/dashboard`; gunakan tombol **Sign out** untuk keluar.

Pendaftaran menyimpan nama, email unik, dan password terenkripsi ke tabel `users`, lalu langsung memasukkan pengguna ke dashboard. Skema tabel pengguna dan password reset sudah disediakan oleh migrasi awal. Dalam konfigurasi lokal, email reset dicatat oleh mailer `log` di `storage/logs/laravel.log`. Untuk mengirim email di luar lingkungan lokal, konfigurasikan mailer di `.env`.

## Master barang

Menu **Master Barang** di dashboard menyediakan pencarian, pagination, dan CRUD melalui AJAX. Skema tabel `items` mencakup kode unik, nama, kategori, satuan, harga beli/jual, stok/minimum stok, status aktif, deskripsi, dan timestamp. Jalankan migrasi dengan `docker compose exec app php artisan migrate`. Endpoint JSON dan perubahan data hanya dapat diakses pengguna yang sudah login.

## Generator QR Code

Menu **Generator QR Code** menyediakan halaman `/qr-code` untuk membuat tulisan atau tautan menjadi PNG melalui AJAX. QR menggunakan library `endroid/qr-code`, error correction level H, dan logo PT JAKPRO dari [situs resminya](https://jakpro.co.id) di tengah kode. PHP GD dengan dukungan WebP/PNG dipasang di image Docker agar QR dan logo dapat dirender.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
