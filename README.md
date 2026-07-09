# Aplikasi Pencatat Keuangan

Aplikasi pencatat keuangan berbasis web menggunakan **CodeIgniter 4** dan **MySQL**.

## Persyaratan Sistem

- PHP 8.2 atau lebih baru
- Ekstensi PHP: `intl`, `mbstring`, `mysqlnd`, `json`, `libcurl`
- MySQL / MariaDB
- [Composer](https://getcomposer.org/)

## Cara Menjalankan (Langkah demi Langkah)

### 1. Clone repositori

```bash
git clone https://github.com/[username]/[nama-repo].git
cd [nama-repo]
```

### 2. Install dependensi PHP

```bash
composer install
```

### 3. Setup database

Buka **phpMyAdmin** atau terminal MySQL, lalu buat database baru:

```sql
CREATE DATABASE db_tubes_catat_uang;
```

Import file `db_tubes_catat_uang.sql` ke database tersebut:

```bash
# Via terminal (opsional)
mysql -u root -p db_tubes_catat_uang < db_tubes_catat_uang.sql
```

Atau import melalui phpMyAdmin (pilih database → Import → pilih file `db_tubes_catat_uang.sql`).

### 4. Konfigurasi environment

Salin file `.env.local` menjadi `.env`:

```bash
cp .env.local .env
```

Sesuaikan konfigurasi database di `.env` jika user/password MySQL berbeda:

```
database.default.hostname = localhost
database.default.database = db_tubes_catat_uang
database.default.username = root
database.default.password =
```

Sesuaikan juga `app.baseURL` jika menggunakan port/domain berbeda.

### 5. Jalankan server

**Opsi A — PHP built-in server (recommended):**

```bash
php spark serve --port=8200
```

Lalu buka di browser: http://localhost:8200

**Opsi B — XAMPP/Laragon:**

Arahkan virtual host ke folder `public/` di dalam project ini.

### 6. Login

| Role  | Username | Password |
| ----- | -------- | -------- |
| Admin | admin    | password |

> Password admin (`password`) berasal dari `UserSeeder.php`. Jika ingin menambahkan user baru, daftar melalui aplikasi di `/register`.

## Struktur Folder

```
├── app/          → Kode aplikasi (Controllers, Models, Views, dll)
├── public/       → Document root (entry point index.php)
├── vendor/       → Dependensi Composer (jangan di-commit)
├── writable/     → Folder writable (cache, logs, session, uploads)
├── db_tubes_catat_uang.sql → Backup database
├── composer.json
├── spark         → CLI tool CodeIgniter
└── .env.local    → Contoh konfigurasi environment
```

## Catatan

- Folder `vendor/` sudah di-gitignore — harus diinstall ulang via `composer install`.
- Folder `writable/` butuh permission write.
- File `.env` **tidak** di-commit (hanya `.env.local` sebagai contoh).
- Untuk production, set `CI_ENVIRONMENT = production` di `.env`.
