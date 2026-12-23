# Project PHP (Docker)

Aplikasi PHP berbasis Docker Compose dengan arsitektur terpisah antara `app` (PHP-FPM), `web` (Nginx), dan `db` (MariaDB) agar lingkungan lokal mendekati *production*.

## Struktur Folder

```text
project-php/
├── docker/
│   ├── nginx/
│   │   └── default.conf
│   └── php/
│       └── Dockerfile
├── src/
│   └── public/
│       └── index.php
├── .env.example
├── .gitignore
├── compose.yaml
└── README.md
```

## Prasyarat

* Docker Engine + Docker Compose v2
* Git

## Menjalankan di Lokal

1. Salin file *environment* dan isi kredensial yang kuat:
   ```bash
   cp .env.example .env
   ```
2. Pastikan berkas awal ada (minimal `src/public/index.php`).
3. Bangun dan jalankan *container*:
   ```bash
   docker compose up -d --build
   ```
4. Verifikasi di browser atau terminal:
   * URL: `http://localhost:8080`
   * Cek status: `docker compose ps`
   * Cek log: `docker compose logs -f app web`

## Perintah Harian

* **Hentikan *container*:** `docker compose down`
* **Hentikan & hapus volume database (hati-hati, data hilang):** `docker compose down -v`
* **Masuk *shell* PHP:** `docker compose exec app sh`
* **Backup MariaDB lokal:**
  ```bash
  docker compose exec -T db mariadb-dump -u"$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" > backup.sql
  ```

## Catatan Keamanan & Production

* Jangan pernah meng-*commit* `.env` atau *dump* database (`.sql`) ke Git.
* Untuk *production*, hindari *bind-mount* `./src` langsung; gunakan *image* yang sudah di-*build* (termasuk Composer `--no-dev --optimize-autoloader`) dan aktifkan OPcache.
* Tempatkan *reverse proxy* dengan TLS/HTTPS (misalnya Caddy, Nginx *host*, atau Cloudflare) di depan layanan `web`.