# Maulana Absensi Guru

Sistem manajemen absensi guru berbasis web menggunakan Laravel 11 dengan fitur check-in/check-out berbasis lokasi.

## Requirement

1. Node.JS >= 18
2. Laravel 11
3. PHP 8.x

## How To Install

### Install Dependency

```bash
composer install
npm i
```

### Rename .env.example to .env

```bash
cp .env.example .env
```

### Generate key

```bash
php artisan key:generate
```

### Link storage

```bash
php artisan storage:link
```

### Migrate database

```bash
php artisan migrate
```

### Seed database (optional)

```bash
php artisan db:seed
```

## Screenshots

### Dashboard Admin
![Admin Dashboard](assets/Screenshot%202025-11-17%20at%2016.41.08.png)

### User Interface
![User Interface](assets/Screenshot%202025-11-17%20at%2016.50.59.png)

## Features

- ✅ Authentication & Authorization (Admin & User)
- ✅ Check-in/Check-out dengan GPS Location Tracking
- ✅ Manajemen Data Guru
- ✅ Manajemen Data Lokasi Absensi
- ✅ Permohonan Izin/Cuti
- ✅ History & Report Absensi
- ✅ Export Data Absensi ke Excel

## Database Schema

- **users**: Data pengguna (Admin & Guru)
- **locations**: Data lokasi check-in
- **izins**: Data permohonan izin/cuti
- **absensis**: Data absensi (check-in/check-out)

## License

MIT License
