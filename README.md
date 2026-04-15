# Sistem Resep Obat

Aplikasi resep obat berbasis web menggunakan **Laravel 13** dan **Tailwind CSS**.
Aplikasi ini dibuat untuk dokter menulis pemeriksaan dan resep, serta apoteker memproses pembayaran dan mencetak resi.

## Ringkas
- Laravel versi: **13**
- PHP versi: **8.3+**
- Node.js: **18+**
- Database: **MySQL** (default) atau PostgreSQL
- Repository GitHub: `https://github.com/mlatifr/resep-obat`

## Cara Install
1. Clone repository:
   ```bash
   git clone <repository-url>
   cd resep-obat
   ```
2. Install PHP dependency:
   ```bash
   composer install
   ```
3. Install JavaScript dependency:
   ```bash
   npm install
   ```
4. Buat file environment:
   ```bash
   cp .env.example .env
   ```
5. Edit `.env` untuk konfigurasi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=resep_obat
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```
6. Generate application key:
   ```bash
   php artisan key:generate
   ```
7. Jalankan migrasi dan seeding:
   ```bash
   php artisan migrate --seed
   ```

## Cara Menjalankan
- Jalankan Laravel server:
  ```bash
  php artisan serve
  ```
- Jalankan Vite untuk auto-reload frontend:
  ```bash
  npm run dev
  ```

> `npm run dev` di project ini akan menjalankan Vite dan hot reload untuk frontend.

## Akun Login Default
- Dokter:
  - Email: `doctor@example.com`
  - Password: `password`
  - Dashboard: `/doctor/dashboard`
- Apoteker:
  - Email: `pharmacist@example.com`
  - Password: `password`
  - Dashboard: `/pharmacist/dashboard`

## Alur Penggunaan

### Untuk Dokter
1. Login sebagai dokter.
2. Tambah atau pilih pasien.
3. Buat pemeriksaan baru dengan:
   - tanggal/waktu pemeriksaan,
   - data tanda vital,
   - hasil pemeriksaan,
   - upload berkas (PDF/Gambar).
4. Buat resep dari pemeriksaan:
   - pilih obat,
   - input jumlah,
   - tulis instruksi pakai.
5. Dokter boleh mengedit resep selama belum dilayani apoteker.

### Untuk Apoteker
1. Login sebagai apoteker.
2. Buka daftar resep yang menunggu.
3. Pilih resep untuk dilayani.
4. Proses pembayaran dengan metode:
   - tunai,
   - kartu (kredit/debit),
   - transfer bank.
5. Cetak resi pembayaran dalam bentuk PDF.

## Fitur Utama
- Role-based access: dokter dan apoteker memiliki akses berbeda.
- Validasi backend untuk semua input.
- Upload file pemeriksaan (maks 5MB).
- Audit log untuk jejak perubahan data.
- Integrasi API eksternal obat dan harga.

## Perintah Penting
- Build assets production:
  ```bash
  npm run build
  ```
- Jalankan test:
  ```bash
  php artisan test
  ```

## Pengaturan API Eksternal
- Untuk mengambil daftar obat dan harga dari API eksternal, jalankan:
  ```bash
  php artisan medicine-api:auth mlatifraldi@gmail.com 081217240058
  ```
- Setelah login, pastikan menggunakan role yang sesuai agar menu dan halaman muncul benar.

---

Dokumen ini dibuat untuk membantu penguji memahami instalasi, login, dan alur penggunaan aplikasi dengan cepat.
