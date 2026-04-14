# Sistem Resep Obat - Medication Prescribing Web Application

Aplikasi peresepan obat berbasis web yang dibangun menggunakan **Laravel 13** dan **Tailwind CSS**. Aplikasi ini memfasilitasi interaksi antara dokter dan apoteker dalam proses penulisan, modifikasi, dan pembayaran resep obat.

## 🎯 Fitur Utama

### Untuk Dokter:
- ✅ **Mengelola data pasien** (CRUD dengan NIK validation)
- ✅ **Membuat catatan pemeriksaan lengkap** dengan:
  - Waktu pemeriksaan terstruktur (berguna untuk penetapan harga fluktatif)
  - Tanda-tanda vital komprehensif (tinggi, berat, tekanan darah sistole/diastole, detak jantung, laju pernapasan, suhu tubuh, tipe darah)
  - Hasil pemeriksaan dalam format teks bebas
  - Upload berkas pemeriksaan eksternal (PDF/Gambar hingga 5MB)
- ✅ **Membuat dan mengelola resep obat** dengan:
  - Interface drag-and-drop untuk pemilihan obat
  - Integrasi real-time dengan API eksternal untuk harga
  - Pencatatan jumlah dan instruksi penggunaan per obat
  - Harga otomatis berdasarkan tanggal pemeriksaan
- ✅ **Mengubah resep** selama belum dilayani apoteker
- ✅ **Validasi input komprehensif** di backend (PSR-12 compliant)

### Untuk Apoteker:
- ✅ **Dashboard real-time** dengan resep yang menunggu
- ✅ **Menampilkan dan melayani resep** dari dokter
- ✅ **Memproses pembayaran resep** dengan berbagai metode:
  - Uang tunai
  - Kartu kredit/debit
  - Transfer bank
- ✅ **Mencetak resi pembayaran PDF** dengan branding perusahaan
- ✅ **Melihat riwayat pembayaran** dan statistik
- ✅ **Pengelolaan status pembayaran** (pending/completed)

### Integrasi API Eksternal:
- ✅ **Autentikasi OAuth-style** dengan API eksternal (RS Delta Surya)
- ✅ **Caching otomatis** data obat dan harga (1 jam)
- ✅ **Pengambilan daftar obat real-time** dari API eksternal
- ✅ **Penetapan harga dinamis** berdasarkan periode tanggal
- ✅ **Error handling** komprehensif untuk koneksi API

### Fitur Keamanan & Audit:
- ✅ **Sistem audit log lengkap** untuk setiap perubahan data
- ✅ **Role-based access control (RBAC)** dengan middleware
- ✅ **CSRF protection** pada semua form
- ✅ **Backend input validation** dengan custom error messages
- ✅ **Password hashing** dengan Bcrypt
- ✅ **Soft deletes** untuk data preservation
- ✅ **IP logging** untuk audit trail

### Fitur UI/UX:
- ✅ **Responsive design** dengan Tailwind CSS v4
- ✅ **Navigasi intuitif** per role (dokter/apoteker)
- ✅ **Dashboard dengan statistik real-time**
- ✅ **Tabel interaktif** dengan pagination
- ✅ **Form validation feedback** yang jelas
- ✅ **Success/error notifications** untuk setiap action

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 8.3+ dengan Laravel 13
- **Database**: MySQL
- **Frontend**: Blade templating + Tailwind CSS
- **Testing**: Pest PHP
- **PDF Generation**: Barryvdh DomPDF
- **External API Integration**: HTTP Client

## 📋 Persyaratan Sistem

- PHP 8.3 atau lebih tinggi
- MySQL 5.7 atau PostgreSQL 10+
- Node.js 18+ (untuk front-end tooling)
- Composer
- Git

## 🚀 Instalasi dan Konfigurasi

### 1. Persyaratan Sistem
```
- PHP 8.3 atau lebih tinggi
- MySQL 5.7 atau PostgreSQL 10+
- Node.js 18+ (untuk asset building)
- Composer 2.x
- Git
- Minimal 512MB RAM
```

### 2. Clone Repository
```bash
git clone <repository-url>
cd resep-obat
```

### 3. Install Backend Dependencies
```bash
composer install
```

### 4. Install Frontend Dependencies
```bash
npm install
```

### 5. Setup Environment
```bash
# Copy environment template
cp .env.example .env

# Setup Database
vi .env  # Edit sesuai database Anda
```

Edit file `.env` dengan konfigurasi berikut:
```env
APP_NAME="Sistem Resep Obat"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=resep_obat
DB_USERNAME=root
DB_PASSWORD=your_password

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### 6. Generate Application Key
```bash
php artisan key:generate
```

### 7. Run Database Migrations
```bash
php artisan migrate --seed
```

Ini akan membuat semua tabel dan data seeder otomatis.

### 8. Build Frontend Assets
```bash
npm run build
```

Untuk development dengan auto-reload:
```bash
npm run dev
```

### 9. (Optional) Setup External API Authentication
Jika ingin menggunakan API eksternal untuk data obat, jalankan:
```bash
php artisan medicine-api:auth your-email@example.com 08xxxxxxxxx
```

Dimana:
- `your-email@example.com` = email Anda yang didaftar di RS Delta Surya
- `08xxxxxxxxx` = nomor telepon dari CV Anda

## 🏃 Menjalankan Aplikasi

### 🚀 Quick Start - Login Credentials

Setelah menjalankan `php artisan migrate --seed`, Anda dapat langsung login dengan akun test berikut:

#### 👨‍⚕️ **Akun Dokter:**
```
📧 Email: doctor@example.com
🔑 Password: password
🎭 Role: Dokter
📍 Dashboard: /doctor/dashboard
```

#### 👩‍💼 **Akun Apoteker:**
```
📧 Email: pharmacist@example.com
🔑 Password: password
🎭 Role: Apoteker
📍 Dashboard: /pharmacist/dashboard
```

**⚠️ Catatan:** Password default ini hanya untuk testing. Ganti password setelah login pertama.

### Development Server (Setup Lokal)

**Terminal 1 - Laravel Server:**
```bash
php artisan serve
```
Aplikasi akan berjalan di `http://localhost:8000`

**Terminal 2 - Frontend Watch:**
```bash
npm run dev
```

### Queue Worker (untuk background jobs - optional)
```bash
php artisan queue:listen
```

### Running Tests
```bash
# Unit tests
php artisan test

# Dengan coverage report
php artisan test --coverage

# Spesifik test file
php artisan test tests/Feature/DoctorControllerTest.php
```

### Docker Support (Optional)
Jika menggunakan Docker:
```bash
docker-compose up -d
docker-exec resep-obat php artisan migrate --seed
```

### Production Build
```bash
# Kompile frontend assets
npm run build

# Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Start server
php artisan serve --env=production
```

## 📝 Menggunakan Aplikasi

### 🔐 Login Sistem

Aplikasi ini menggunakan sistem autentikasi berbasis role dengan dua jenis pengguna utama: **Dokter** dan **Apoteker**.

#### **Cara Login:**

1. **Buka Browser** dan akses `http://localhost:8000`
2. **Masukkan Email dan Password** sesuai role Anda
3. **Klik "Login"** - sistem akan otomatis mengarahkan ke dashboard sesuai role

#### **Akun Test Default:**

##### 👨‍⚕️ **Akun Dokter:**
```
📧 Email: doctor@example.com
🔑 Password: password
🎭 Role: Dokter
📍 Dashboard: /doctor/dashboard
```

**Fitur yang dapat diakses:**
- ✅ Membuat dan mengelola data pasien
- ✅ Membuat catatan pemeriksaan medis
- ✅ Membuat dan mengedit resep obat
- ✅ Melihat riwayat pemeriksaan dan resep
- ✅ Upload berkas pemeriksaan (PDF/Gambar)

##### 👩‍💼 **Akun Apoteker:**
```
📧 Email: pharmacist@example.com
🔑 Password: password
🎭 Role: Apoteker
📍 Dashboard: /pharmacist/dashboard
```

**Fitur yang dapat diakses:**
- ✅ Melihat resep yang menunggu pelayanan
- ✅ Memproses pembayaran resep
- ✅ Mengunduh resi pembayaran PDF
- ✅ Melihat riwayat pembayaran
- ✅ Mengelola status pembayaran

#### **Catatan Penting:**
- ⚠️ **Password default hanya untuk testing** - ganti password setelah login pertama
- 🔒 **Sistem menggunakan role-based access control** - setiap role hanya dapat mengakses fitur sesuai hak akses
- 📱 **Interface responsive** - dapat digunakan di desktop, tablet, dan mobile
- 🚪 **Logout otomatis** setelah 2 jam tidak aktif untuk keamanan

### Workflow Lengkap Sistem

#### **1. Login**
- Buka `http://localhost:8000` di browser
- Masuk dengan email dan password sesuai role Anda
- Dashboard akan otomatis mengarahkan ke role-specific dashboard

#### **2. Dokter - Membuat Pemeriksaan Baru**
```
Dashboard → [+ Buat Pemeriksaan Baru]
├─ Pilih Pasien (dari dropdown)
├─ Masukkan Tanggal/Waktu Pemeriksaan
├─ Isi Tanda-Tanda Vital:
│  ├─ Tinggi Badan (cm)
│  ├─ Berat Badan (kg)
│  ├─ Tekanan Darah: Systole & Diastole (mmHg)
│  ├─ Detak Jantung (bpm)
│  ├─ Laju Pernapasan (breaths/min)
│  ├─ Suhu Tubuh (°C)
│  └─ Tipe Darah (A, B, AB, O)
├─ Tulis Hasil Pemeriksaan (text bebas)
├─ (Optional) Upload berkas pemeriksaan eksternal
└─ [Simpan Pemeriksaan]
```

#### **3. Dokter - Membuat Resep**
```
Dari Detail Pemeriksaan → [Buat Resep]
├─ Sistem menampilkan daftar obat dari API eksternal
├─ Pilih obat dan masukkan:
│  ├─ Jumlah/Quantity
│  ├─ Instruksi penggunaan (opsional)
│  └─ Harga akan otomatis sesuai tanggal pemeriksaan
├─ Tambah item obat (bisa multiple)
├─ Tambah catatan resep (opsional)
└─ [Simpan Resep]
```

#### **4. Dokter - Mengubah Resep (Sebelum Dilayani)**
```
Detail Resep → [Edit Resep]
├─ Ubah jumlah obat
├─ Ubah instruksi
├─ Tambah/hapus item obat
└─ [Simpan Perubahan]
```
*Catatan: Resep tidak bisa diubah setelah apoteker mulai melayani*

#### **5. Apoteker - Dashboard**
```
Dashboard Apoteker:
├─ Menampilkan jumlah resep yang menunggu
├─ Menampilkan jumlah pembayaran yang selesai
├─ Tabel resep terbaru yang perlu dilayani
└─ Quick actions untuk proses pembayaran
```

#### **6. Apoteker - Melayani Resep**
```
Dashboard / Lihat Semua Resep → [Lihat]
├─ Detail resep dengan daftar obat
├─ Total harga otomatis terhitung
└─ [Mulai Melayani] → Ubah status menjadi "serving"
```

#### **7. Apoteker - Proses Pembayaran**
```
Detail Resep → [Proses Pembayaran]
├─ Pilih Metode Pembayaran:
│  ├─ Uang Tunai
│  ├─ Kartu Kredit/Debit
│  └─ Transfer Bank
├─ Lihat Total Pembayaran (auto-calculated)
├─ (Optional) Tambah catatan pembayaran
└─ [Catat Pembayaran]
```

#### **8. Apoteker - Selesaikan Pembayaran & Unduh Resi**
```
Detail Pembayaran:
├─ Verifikasi nominal pembayaran
├─ [Selesaikan Pembayaran] → Ubah status menjadi "completed"
├─ Resep otomatis berubah status menjadi "completed"
└─ [Unduh Resi PDF] → Download receipt
```

#### **9. Audit & Riwayat**
- Setiap aksi dokter dan apoteker tercatat di audit log
- Admin dapat melihat perubahan data lengkap (siapa, kapan, apa yang diubah)

## 🔌 Integrasi API Eksternal

Sistem terintegrasi dengan API eksternal untuk mengambil data obat dan harga:

```
URL Autentikasi:
POST http://recruitment.rsdeltasurya.com/api/v1/auth

Body:
{
  "email": "your-email@example.com",
  "password": "08xxxxxxxxx"
}

Response:
{
  "token_type": "Bearer",
  "expires_in": 86400,
  "access_token": "your-token-here"
}
```

Daftar obat dan harga akan diambil secara otomatis ketika dokter membuat resep.

## 🧪 Testing

Jalankan unit tests:
```bash
php artisan test
```

Dengan coverage:
```bash
php artisan test --coverage
```

## 📊 Struktur Database

### Tabel Utama:
- `users` - Data pengguna (dokter & apoteker)
- `patients` - Data pasien
- `examinations` - Data pemeriksaan
- `vital_signs` - Tanda-tanda vital pasien
- `prescriptions` - Data resep
- `prescription_items` - Item/obat dalam resep
- `payments` - Data pembayaran
- `audit_logs` - Log perubahan data
- `medicine_cache` - Cache data obat dari API eksternal

## 🎨 Struktur File

```
resep-obat/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controllers untuk routes
│   │   ├── Middleware/      # Middleware (role-based access)
│   │   └── Requests/        # Form requests & validation
│   ├── Models/              # Eloquent models
│   ├── Services/            # Business logic & external API
│   ├── Policies/            # Authorization policies
│   └── Providers/           # Service providers
├── database/
│   ├── migrations/          # Database migrations
│   ├── factories/           # Model factories untuk testing
│   └── seeders/             # Database seeders
├── resources/
│   ├── views/               # Blade templates
│   │   ├── doctor/          # Doctor-specific views
│   │   ├── pharmacist/      # Pharmacist-specific views
│   │   └── layouts/         # Layout templates
│   ├── css/                 # Tailwind CSS
│   └── js/                  # JavaScript
├── routes/
│   ├── web.php              # Web application routes
│   └── auth.php             # Authentication routes
└── public/
    └── index.php            # Entry point
```

## 🔐 Keamanan & Best Practices

- ✅ CSRF Protection pada semua form
- ✅ Input validation di backend
- ✅ Role-based access control (RBAC)
- ✅ Soft deletes untuk data preservation
- ✅ Audit logging untuk accountability
- ✅ Password hashing dengan Bcrypt
- ✅ Prepared statements untuk SQL queries

## 🎯 Desain & Pola Arsitektur

### Pola yang Diimplementasikan:
1. **Repository Pattern**: Abstraksi data access melalui models
2. **Service Layer**: Business logic terpisah pada service classes
3. **Middleware Pattern**: Request processing dengan middleware
4. **Policy Pattern**: Authorization logic terpisah
5. **Factory Pattern**: Model factories untuk testing
6. **Dependency Injection**: Constructor injection di controllers dan services

### Kode Standards:
- Mengikuti PSR-12 coding style
- Naming conventions yang konsisten
- PHPDoc comments untuk dokumentasi
- Type hints untuk semua method parameters

## 📦 Deployment

### Persiapan Production:
```bash
# Update dependencies
composer install --optimize-autoloader --no-dev

# Build frontend assets
npm run build

# Clear dan cache config
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set environment ke production
APP_ENV=production
APP_DEBUG=false

# Generate key jika belum ada
php artisan key:generate
```

### Deployment ke Server:
1. Push ke git repository
2. SSH ke server
3. Clone repository
4. Jalankan `composer install` dan `npm install`
5. Setup `.env` dengan configuration production
6. Jalankan migrations: `php artisan migrate --force`
7. Setup web server (nginx/apache) untuk mengarahkan ke `public/` directory

## 🐛 Troubleshooting

### Migrations tidak berjalan:
```bash
php artisan migrate:refresh
```

### Cache issues:
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Permission issues:
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### API connection issues:
- Pastikan `.env` memiliki konfigurasi API yang benar
- Periksa koneksi internet ke server eksternal
- Verifikasi email dan password API di `.env`

## 📞 Support & Kontribusi

Untuk pertanyaan, issue, atau kontribusi:
1. Buat issue di Github
2. Jelaskan masalah secara detail
3. Sertakan environment details (PHP version, OS, etc.)

## 📄 Lisensi

Project ini dilisensikan di bawah MIT License. Lihat file `LICENSE` untuk detail.

## ✅ Checklist Deployment

- [ ] Database migrations berjalan
- [ ] API eksternal dapat diakses
- [ ] Frontend assets ter-build dengan sempurna
- [ ] Environment variables dikonfigurasi dengan benar
- [ ] Dapat login dengan user doctor dan pharmacist
- [ ] Pembuatan pemeriksaan berfungsi
- [ ] Pembuatan resep berfungsi
- [ ] PDF receipt dapat diunduh
- [ ] Audit logging tercatat dengan baik
- [ ] File upload berfungsi

---

Terima kasih telah menggunakan **Sistem Resep Obat**! 🎉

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
