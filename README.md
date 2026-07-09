# Gym Membership & Billing System

Technical Test - Software Engineer

## Deskripsi

Gym Membership & Billing System merupakan aplikasi berbasis Laravel yang digunakan untuk mengelola data membership gym, member, billing bulanan, invoice, dan pembayaran.

## Fitur

- Authentication menggunakan Laravel Breeze
- Login Admin
- CRUD Membership
- CRUD Member
- Generate Invoice Bulanan
- Perhitungan Pajak (Configurable)
- Invoice dengan Due Date
- Suspend Member Otomatis
- Pembayaran Invoice
- Perpanjangan Membership Otomatis Setelah Pembayaran

---

## Requirements

- PHP 8.3+
- Composer
- MySQL
- Node.js & NPM

---

## Instalasi

Clone repository

```bash
git clone <repository-url>
```

Masuk ke folder project

```bash
cd gym-membership
```

Install dependency PHP

```bash
composer install
```

Install dependency frontend

```bash
npm install
```

Copy file environment

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

---

## Konfigurasi Database

Edit file `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gym_test
DB_USERNAME=root
DB_PASSWORD=
```

---

## Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Seeder akan membuat:

- User Admin
- Data Membership

---

## Login

Gunakan akun berikut:

Email

```
admin@gym.test
```

Password

```
password
```

---

## Menjalankan Aplikasi

Jalankan Laravel

```bash
php artisan serve
```

Jalankan Vite

```bash
npm run dev
```

Buka browser

```
http://127.0.0.1:8000
```

---

## Generate Billing

Generate invoice bulanan secara manual

```bash
php artisan billing:generate
```

Invoice hanya akan dibuat satu kali setiap bulan untuk setiap member aktif.

---

## Scheduler

Generate billing dijadwalkan berjalan setiap awal bulan.

Untuk menjalankan scheduler secara lokal:

```bash
php artisan schedule:work
```

atau

```bash
php artisan schedule:run
```

---

## Struktur Modul

- Authentication
- Membership Management
- Member Management
- Invoice Management
- Payment Management

---

## Teknologi

- Laravel 12
- Laravel Breeze
- Blade
- Tailwind CSS
- MySQL

---

## Catatan

Project ini dibuat sebagai Technical Test Software Engineer pada PT COMTELINDO dengan fokus pada implementasi business logic, struktur data, dan proses billing membership.
