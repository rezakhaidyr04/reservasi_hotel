# Grand Hotel - Website Reservasi Hotel

Website reservasi hotel lengkap dengan sistem manajemen kamar, reservasi, dan dashboard admin menggunakan Laravel.

## Fitur

### Publik
- **Homepage** - Hero banner, highlights keunggulan hotel, kamar unggulan, dan fasilitas
- **Halaman Kamar** - Daftar kamar dengan filter (harga, kapasitas), detail kamar
- **Halaman Fasilitas** - Galeri fasilitas hotel
- **Halaman Kontak** - Form kontak, peta lokasi, informasi kontak

### User (Terdaftar)
- **Registrasi & Login** - Autentikasi pengguna
- **Reservasi** - Membuat reservasi kamar dengan validasi tanggal
- **Riwayat Reservasi** - Melihat dan membatalkan reservasi

### Admin
- **Dashboard** - Statistik reservasi, pendapatan, dan kamar
- **CRUD Kamar** - Kelola data kamar hotel
- **CRUD Fasilitas** - Kelola fasilitas hotel
- **Kelola Reservasi** - Update status reservasi (pending/confirmed/cancelled/completed)
- **Kelola Pesan** - Lihat dan balas pesan dari form kontak

## Teknologi

- **Framework**: Laravel 10
- **Frontend**: Blade Template + Tailwind CSS (CDN)
- **Database**: MySQL
- **Icons**: Font Awesome

## Instalasi

### Prasyarat
- PHP >= 8.1
- Composer
- MySQL
- Node.js (opsional, untuk development)

### Langkah Instalasi

1. **Clone atau download proyek**
   ```bash
   cd reservasi_hotel
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Copy file environment**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi database di file `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=reservasi_hotel
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Buat database MySQL**
   ```sql
   CREATE DATABASE reservasi_hotel;
   ```

7. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```

8. **Buat symbolic link untuk storage**
   ```bash
   php artisan storage:link
   ```

9. **Jalankan server development**
   ```bash
   php artisan serve
   ```

10. **Akses website**
    - Website: http://localhost:8000
    - Admin: http://localhost:8000/admin

## Akun Default

### Admin
- Email: `admin@grandhotel.com`
- Password: `password`

### User
- Email: `user@example.com`
- Password: `password`

## Struktur Database

### Tabel `users`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| name | varchar | Nama user |
| email | varchar | Email (unique) |
| password | varchar | Password (hashed) |
| role | varchar | user/admin |
| phone | varchar | Nomor telepon |

### Tabel `rooms`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| name | varchar | Nama kamar |
| description | text | Deskripsi |
| price | decimal | Harga per malam |
| capacity | integer | Kapasitas tamu |
| image | varchar | Path gambar |
| facilities | json | Fasilitas kamar |
| is_available | boolean | Status ketersediaan |

### Tabel `reservations`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key ke users |
| room_id | bigint | Foreign key ke rooms |
| check_in | date | Tanggal check-in |
| check_out | date | Tanggal check-out |
| guests | integer | Jumlah tamu |
| phone | varchar | Nomor telepon |
| special_requests | text | Permintaan khusus |
| total_price | decimal | Total harga |
| status | enum | pending/confirmed/cancelled/completed |

### Tabel `facilities`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| name | varchar | Nama fasilitas |
| description | text | Deskripsi |
| image | varchar | Path gambar |
| icon | varchar | Icon Font Awesome |
| is_active | boolean | Status aktif |

### Tabel `contacts`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint | Primary key |
| name | varchar | Nama pengirim |
| email | varchar | Email pengirim |
| subject | varchar | Subjek pesan |
| message | text | Isi pesan |
| is_read | boolean | Status dibaca |

## Struktur Folder Utama

```
reservasi_hotel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/           # Controller admin
│   │   │   ├── Auth/            # Controller autentikasi
│   │   │   ├── HomeController.php
│   │   │   ├── RoomController.php
│   │   │   ├── ReservationController.php
│   │   │   ├── FacilityController.php
│   │   │   └── ContactController.php
│   │   └── Middleware/
│   │       └── IsAdmin.php      # Middleware admin
│   └── Models/
│       ├── User.php
│       ├── Room.php
│       ├── Reservation.php
│       ├── Facility.php
│       └── Contact.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php    # Layout utama
│       │   ├── admin.blade.php  # Layout admin
│       │   └── auth.blade.php   # Layout auth
│       ├── admin/               # View admin
│       ├── auth/                # View auth
│       ├── rooms/               # View kamar
│       ├── reservations/        # View reservasi
│       ├── facilities/          # View fasilitas
│       ├── home.blade.php       # Homepage
│       └── contact.blade.php    # Halaman kontak
└── routes/
    ├── web.php                  # Route web
    └── auth.php                 # Route autentikasi
```

## Cara Menjalankan Website

### A. Buka Website di Komputer (Localhost)

**Langkah-langkah:**

1. Buka aplikasi **CMD** (tekan tombol Windows, ketik "cmd", tekan Enter)

2. Ketik perintah ini, lalu tekan Enter:
   ```
   cd C:\reservasi_hotel
   ```

3. Ketik perintah ini, lalu tekan Enter:
   ```
   php artisan serve
   ```

4. Buka browser (Chrome/Firefox), ketik di address bar:
   ```
   http://localhost:8000
   ```

5. Website sudah terbuka! 🎉

---

### B. Buka Website di HP (Lewat Internet)

**Apa yang dibutuhkan:**
- 2 jendela CMD harus terbuka bersamaan
- Ngrok sudah terinstall (lihat bagian C di bawah)

**Langkah-langkah:**

1. **Buka CMD pertama** - Untuk menjalankan website:
   ```
   cd C:\reservasi_hotel
   php artisan serve
   ```
   ⚠️ Jangan ditutup! Biarkan jendela ini tetap terbuka.

2. **Buka CMD kedua** - Untuk membuat link internet:
   ```
   C:\laragon\bin\ngrok\ngrok.exe http 8000
   ```

3. Akan muncul tulisan seperti ini:
   ```
   Forwarding    https://abc123.ngrok-free.dev -> http://localhost:8000
   ```

4. **Copy link** yang ada tulisan `ngrok-free.dev` nya

5. **Buka link tersebut di HP** - Ketik di browser HP

6. Kalau muncul halaman ngrok, klik tombol **"Visit Site"**

7. Website sudah terbuka di HP! 📱

**⚠️ PENTING:**
- Jangan tutup kedua CMD! Kalau ditutup, website tidak bisa dibuka
- Link ngrok berubah setiap kali restart (karena gratis)

---

### C. Cara Install Ngrok (Hanya Sekali)

Kalau belum punya ngrok, ikuti langkah ini:

1. Buka website: https://ngrok.com/download
2. Download ngrok untuk Windows
3. Ekstrak file zip yang sudah didownload
4. Daftar akun gratis di: https://dashboard.ngrok.com/signup
5. Setelah login, copy kode authtoken dari dashboard
6. Buka CMD, ketik:
   ```
   C:\laragon\bin\ngrok\ngrok.exe config add-authtoken PASTE_KODE_AUTHTOKEN_DISINI
   ```

Selesai! Ngrok sudah siap dipakai.

---

### D. Akun untuk Login

| Siapa | Email | Password |
|-------|-------|----------|
| Admin | admin@grandhotel.com | password |
| User biasa | user@example.com | password |

---

### E. Kalau Ada Error

**Error: "php artisan serve tidak jalan"**
- Pastikan sudah masuk folder yang benar: `cd C:\reservasi_hotel`

**Error: "ngrok tidak ditemukan"**
- Pakai path lengkap: `C:\laragon\bin\ngrok\ngrok.exe http 8000`

**Error: "Website tidak bisa dibuka di HP"**
- Pastikan kedua CMD masih terbuka dan jalan
- Coba refresh browser di HP

## Lisensi

MIT License
