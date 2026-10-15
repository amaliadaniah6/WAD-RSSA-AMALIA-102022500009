# Sistem Pengelolaan Event & Workshop

Proyek PHP native + MySQL (kerangka dasar). Folder `modules/` hanya berisi modul
Individu C (Tiket & Kategori); modul lain diisi anggota kelompok masing-masing.

## Struktur
```
event-workshop/
├── api/         -> endpoint RESTful (JSON)
├── assets/      -> css, js
├── auth/        -> login, register, logout
├── config/      -> konfigurasi & koneksi database
├── dashboard/   -> halaman utama setelah login
├── database/    -> schema.sql
├── includes/    -> header, sidebar, footer, fungsi umum
└── modules/     -> tiket/ (Individu C); event, speaker, peserta belum diisi
```

## Cara Menjalankan
1. Letakkan folder di `htdocs` (XAMPP) lalu start Apache & MySQL.
2. Import `database/schema.sql` lewat phpMyAdmin.
3. Sesuaikan `BASE_URL` di `config/config.php` bila perlu.
4. Buka `http://localhost/event-workshop`
5. Login: `admin@example.com` / `admin123`

## Saran Struktur Modul
Tiap modul dibuat di folder sendiri, misalnya `modules/event/` berisi
`index.php` (tabel), `create.php`, `edit.php`, `delete.php`.
Untuk halaman modul, awali dengan:
```php
require_once __DIR__ . '/../../includes/auth_check.php';
```
