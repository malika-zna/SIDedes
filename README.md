# SIDedes

Portal administrasi dan persuratan berbasis **Laravel** (Blade) yang dijalankan di atas **Docker Compose** dengan pemisahan layanan `app` (PHP-FPM), `web` (Nginx), dan database. Mendukung autentikasi sesi, manajemen surat, ekspor PDF, log aktivitas, serta validasi surat publik (termasuk tautan token/QR).

## Fitur Utama

- **Autentikasi & Otorisasi Berbasis Peran:** Login sesi (`/login`), logout, dan middleware `AuthenticatedPortal` dengan peran `MAHASISWA`, `BAAK`, `HRD`, dan `ADMIN`.
- **Manajemen Surat:** Dashboard, daftar surat, pembuatan surat, detail/pembaruan, alur review, serta unduh PDF (`LetterController`).
- **Validasi Surat Publik:** Halaman cek manual (`/validate`) dan verifikasi token 48 karakter (`/validate/{token}`) dengan rate limiting.
- **Log Aktivitas:** Riwayat aktivitas portal (`/activity`).

## Struktur Folder

```text
SIDedes/
├── docker/
│   ├── nginx/
│   │   └── default.conf
│   └── php/
│       └── Dockerfile
├── src/
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/LetterController.php
│   │   │   └── Middleware/AuthenticatedPortal.php
│   │   └── Models/User.php
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/PortalUserSeeder.php
│   ├── public/
│   ├── resources/
│   │   └── views/
│   │       ├── auth/login.blade.php
│   │       ├── layouts/sidedes.blade.php
│   │       ├── partials/
│   │       └── sidedes/
│   └── routes/
│       ├── console.php
│       └── web.php
├── ABOUT.md
├── compose.yaml
├── .env.example
├── .gitignore
└── README.md
```

## Prasyarat

- Docker Engine + Docker Compose v2
- Git

## Menjalankan di Lokal

1. Salin berkas environment (cek juga apakah `src/.env` diperlukan sesuai konfigurasi compose Anda):   
    ```Bash
    cp .env.example .env
    ```
2. Bangun dan jalankan container:   
    ```Bash
    docker compose up -d --build
    ```
3. Jalankan migrasi database di dalam container app:
    ```Bash
    docker compose exec app php artisan migrate
    ```
4. Isi data pengguna awal menggunakan `PortalUserSeeder`:  
    - Jika autoloader di container sudah mengenali class seeder:
        ```Bash
        docker compose exec app php artisan db:seed --class=PortalUserSeeder
        ```
    - Jika container tidak memiliki `composer` dan `db:seed` gagal menemukan `Database\Seeders\PortalUserSeeder` (pastikan `User::$fillable` sudah mencakup kolom yang di-seed):   
        ```Bash
        docker compose exec -T app php -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);$kernel->bootstrap();
        require "database/seeders/PortalUserSeeder.php";
        (new Database\Seeders\PortalUserSeeder())->run();
        '
        ```
5. Akses aplikasi di `http://localhost:8080` (pengguna yang belum masuk akan diarahkan ke `/login`).   

## Live Edit (Development)

Mode standar menggunakan aset CSS hasil build. Untuk mengaktifkan Vite dan live reload saat mengubah Blade/CSS:

```bash
docker compose --profile dev up -d node
```

Buka ulang `http://localhost:8080`; Vite akan menyajikan CSS melalui `http://localhost:5173`. Setelah selesai mengembangkan, matikan Vite agar CPU tidak terus dipakai:

```bash
docker compose stop node
```

## Perintah Harian
- Cek status container: `docker compose ps`   
- Lihat log: `docker compose logs -f app web`   
- Bersihkan cache Laravel: `docker compose exec app php artisan optimize:clear`
- Masuk shell PHP: `docker compose exec app sh`   
- Hentikan container: `docker compose down`   
- Hentikan & hapus volume database (menghapus data): `docker compose down -v`   
- Backup database (sesuaikan variabel environment DB Anda):
    ```Bash
    docker compose exec -T db mariadb-dump -u"$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" > backup.sql
    ```

## Catatan Keamanan & Production
- Jangan commit `.env`, `src/.env`, atau dump `.sql` ke Git.
- Hindari bind-mount kode mentah langsung di production; gunakan image ter-build (dengan dependensi production dan OPcache aktif) serta reverse proxy ber-TLS/HTTPS di depan layanan `web`.   
- Perbarui kredensial bawaan seeder sebelum digunakan di luar lingkungan lokal.
### Catatan Singkat Sebelum Di-push
- Sesuaikan nama layanan DB (`db` / MariaDB) dan kredensial *seeder* bila berbeda dari konfigurasi `compose.yaml` Anda.
- Tambahkan bagian **Lisensi** jika repositori Anda memakai lisensi tertentu.