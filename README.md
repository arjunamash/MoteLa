<div align="center">

# 🏨 MoteLa

**Fondasi aplikasi pemesanan hotel berbasis Laravel, lengkap dengan autentikasi email dan Google.**

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=for-the-badge&logo=vite&logoColor=white)

![Status](https://img.shields.io/badge/status-dalam%20pengembangan-orange?style=flat-square)

[Fitur](#-fitur) •
[Instalasi](#-instalasi) •
[Konfigurasi](#%EF%B8%8F-konfigurasi) •
[Rute](#%EF%B8%8F-daftar-rute) •
[Rencana](#%EF%B8%8F-rencana-pengembangan)

</div>

<!-- Tambahkan screenshot di sini, contoh:
![Halaman login](docs/login.png)
![Halaman daftar](docs/register.png)
-->

---

## 📖 Tentang Proyek

**MoteLa** adalah aplikasi web pemesanan hotel yang sedang dibangun. Tahap saat ini berfokus pada **sistem akun yang aman**: pendaftaran, verifikasi email, login, dan login dengan Google. Struktur data saldo pengguna sudah disiapkan untuk fitur transaksi berikutnya.

## ✨ Fitur

| Fitur | Keterangan |
| --- | --- |
| 📝 **Registrasi** | Nama, email, kata sandi dengan konfirmasi, serta persetujuan syarat dan ketentuan |
| 📧 **Verifikasi email** | Dashboard hanya bisa diakses setelah email terverifikasi, tautan dapat dikirim ulang |
| 🔐 **Login** | Dilengkapi opsi *Ingat saya* dan regenerasi sesi |
| 🌐 **Login Google** | Via Laravel Socialite, otomatis tertaut ke akun dengan email yang sama |
| 🛡️ **Pembatasan percobaan** | 5 kali gagal login dari satu IP akan dijeda hingga 60 detik |
| 📱 **Tampilan responsif** | Halaman login dan daftar menyesuaikan ponsel maupun desktop |
| 💰 **Data saldo** | Tabel dan relasi saldo pengguna (belum ada tampilannya) |

## 🔄 Alur Autentikasi

```mermaid
flowchart LR
    A([Pengunjung]) --> B[Daftar]
    A --> C[Login]
    A --> D[Login Google]
    B --> E[Verifikasi email]
    C --> F{Sudah terverifikasi?}
    D --> F
    F -- Belum --> E
    F -- Sudah --> G([Dashboard])
    E --> G
```

## 🧰 Teknologi

- **Backend:** Laravel 13, PHP 8.3+, Laravel Socialite
- **Frontend:** Blade, Tailwind CSS 4, Vite 8
- **Database:** SQLite (bawaan `.env.example`) atau MySQL

## 🚀 Instalasi

### Prasyarat

- PHP **8.3** atau lebih baru
- [Composer](https://getcomposer.org/)
- Node.js **20.19+** atau **22.12+**
- SQLite atau MySQL

### Langkah-langkah

```bash
# 1. Clone repositori
git clone https://github.com/arjunamash/MoteLa.git
cd MoteLa

# 2. Pasang dependensi
composer install
npm install

# 3. Siapkan file environment
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

# 4. Buat tabel dan data awal (atur database di .env terlebih dahulu)
php artisan migrate --seed

# 5. Bangun aset dan jalankan
npm run build
composer run dev
```

Buka **http://localhost:8000** di browser. 🎉

> [!NOTE]
> Jika memakai SQLite dan file database belum ada, Laravel akan menawarkan untuk membuatnya saat migrasi. Jawab **yes**.

## ⚙️ Konfigurasi

### Database (MySQL)

Buat database kosong, lalu ubah `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=motela
DB_USERNAME=root
DB_PASSWORD=
```

### Login Google

1. Buka [Google Cloud Console](https://console.cloud.google.com/apis/credentials).
2. Buat **OAuth client ID** bertipe *Web application*.
3. Tambahkan *Authorized redirect URI*: `http://localhost:8000/auth/google/callback`
4. Tambahkan baris berikut ke `.env`:

```env
GOOGLE_CLIENT_ID=isi-client-id-anda
GOOGLE_CLIENT_SECRET=isi-client-secret-anda
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### Email Verifikasi

Secara bawaan `MAIL_MAILER=log`, sehingga tautan verifikasi tidak dikirim, melainkan ditulis ke `storage/logs/laravel.log`. Untuk mengirim email sungguhan lewat Gmail:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=emailanda@gmail.com
MAIL_PASSWORD=app-password-anda
MAIL_FROM_ADDRESS="emailanda@gmail.com"
```

> [!IMPORTANT]
> Simpan semua kredensial **hanya di file `.env`**. File tersebut tidak boleh di-commit.

## 👤 Akun Uji Coba

Dibuat oleh perintah `php artisan migrate --seed`:

| Peran | Email | Kata sandi | Saldo awal |
| --- | --- | --- | --- |
| Admin | `admin@gmail.com` | `Admin12345!` | - |
| User | `user@gmail.com` | `User12345!` | Rp100.000 |

> [!WARNING]
> Akun ini hanya untuk pengembangan lokal. Jangan dipakai di server produksi.

## 🗺️ Daftar Rute

| Metode | URL | Fungsi | Akses |
| --- | --- | --- | --- |
| GET | `/` | Halaman awal | Publik |
| GET, POST | `/register` | Pendaftaran akun | Tamu |
| GET, POST | `/login` | Masuk | Tamu |
| GET | `/auth/google` | Mulai login Google | Tamu |
| GET | `/auth/google/callback` | Balasan dari Google | Tamu |
| GET | `/email/verify` | Pemberitahuan verifikasi | Login |
| GET | `/email/verify/{id}/{hash}` | Proses verifikasi | Login, tautan bertanda tangan |
| POST | `/email/verification-notification` | Kirim ulang tautan | Login, maks. 6 kali per menit |
| GET | `/dashboard` | Dashboard | Login dan terverifikasi |
| POST | `/logout` | Keluar | Login |

## 📂 Struktur Penting

```text
MoteLa/
├── app/
│   ├── Http/Controllers/AuthController.php   # Logika autentikasi
│   └── Models/                               # User, Saldo
├── database/
│   ├── migrations/                           # Struktur tabel
│   └── seeders/DatabaseSeeder.php            # Akun uji coba
├── resources/views/
│   ├── auth/                                 # Login, daftar, verifikasi
│   └── dashboard.blade.php
└── routes/web.php                            # Daftar rute
```

## 🛣️ Rencana Pengembangan

- [x] Registrasi, login, dan logout
- [x] Verifikasi email
- [x] Login dengan Google
- [ ] Lupa kata sandi
- [ ] Tampilan saldo di dashboard
- [ ] Hak akses admin dan user
- [ ] Daftar hotel dan kamar
- [ ] Pemesanan kamar
- [ ] Pembayaran QRIS

## 🤝 Kontribusi

Saran dan perbaikan sangat diterima. *Fork* repositori ini, buat *branch* baru, lalu kirim *Pull Request*.

---

<div align="center">

Dibuat oleh [**arjunamash**](https://github.com/arjunamash)

</div>