# Aplikasi Penduduk

Aplikasi manajemen data penduduk berbasis Laravel, Vue, Inertia.js, dan Tailwind CSS.

---

## Teknologi

- Laravel
- Vue 3
- Inertia.js
- Tailwind CSS
- MySQL

---

## Fitur

### Autentikasi

- Login
- Logout
- Verifikasi Email

### Manajemen User

- Tambah User
- Edit User
- Hapus User
- Role User
- Aktivasi User

### Manajemen Penduduk

- Tambah Data Penduduk
- Edit Data Penduduk
- Hapus Data Penduduk
- Pencarian Data
- Dashboard Statistik

### Hak Akses

#### super_admin

- Kelola User
- Kelola Data Penduduk
- Akses Penuh Sistem

#### admin

- Kelola Data Penduduk

#### user

- Dashboard
- Lihat Data

---

## Struktur Hak Akses

| Role        | Hak Akses            |
| ----------- | -------------------- |
| super_admin | Semua akses          |
| admin       | Kelola data penduduk |
| user        | Hanya melihat data   |

---

## Instalasi

Clone repository:

```bash
git clone <repository-url>
```

Masuk ke folder project:

```bash
cd app_veu1
```

Install dependency PHP:

```bash
composer install
```

Install dependency Node:

```bash
npm install
```

Salin file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Atur koneksi database pada file:

```env
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
```

Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

Jalankan Vite:

```bash
npm run dev
```

Jalankan Laravel:

```bash
php artisan serve
```

---

## Akun Default

Seeder akan membuat akun Super Admin otomatis.

```text
Email    : superadmin@gmail.com
Password : password
```

Seeder:

```text
database/seeders/SuperAdminSeeder.php
```

---

## Command Penting

Menjalankan aplikasi:

```bash
php artisan serve
```

Menjalankan Vite:

```bash
npm run dev
```

Build production:

```bash
npm run build
```

Membersihkan cache:

```bash
php artisan optimize:clear
```

Refresh database:

```bash
php artisan migrate:fresh --seed
```

Melihat route:

```bash
php artisan route:list
```

---

## Middleware

Role middleware:

```text
App\Http\Middleware\RoleMiddleware
```

Alias middleware:

```php
'role'
```

Contoh penggunaan:

```php
Route::middleware([
    'auth',
    'role:super_admin'
])->group(function () {

    // route khusus super admin

});
```

---

## Catatan Pengembang

Jika akun tidak bisa mengakses halaman:

- Periksa role pada tabel users.
- Periksa middleware role.
- Periksa route yang dibatasi middleware.
- Periksa menu sidebar yang menggunakan `v-if`.

Jika menu tidak muncul:

- Periksa role user yang sedang login.
- Periksa kondisi `v-if`.
- Periksa data auth yang dikirim ke Vue.

---

## Folder yang Tidak Diunggah ke Git

```text
/catatan/
```

Folder ini digunakan untuk:

- Catatan pribadi
- Dokumentasi pengembangan
- Backup sementara
- Ide fitur

---

## Status Proyek

✅ Login & Logout  
✅ Verifikasi Email  
✅ CRUD User  
✅ CRUD Penduduk  
✅ Role & Middleware  
✅ Dashboard  
⬜ Import Excel  
⬜ Laporan PDF  
⬜ Audit Log Aktivitas

---

## Pengingat untuk Diri Sendiri

Jika suatu hari membuka proyek ini kembali dan lupa semuanya:

1. Jalankan:

```bash
composer install
npm install
php artisan migrate --seed
npm run dev
php artisan serve
```

2. Login menggunakan akun Super Admin.

3. Jangan panik.

Biasanya masalah ada di:

- Route
- Middleware
- Role User
- Konfigurasi `.env`

Bukan karena proyeknya rusak.
