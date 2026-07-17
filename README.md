# GoFud - Aplikasi Delivery Kuliner (GoFood Clone)

Aplikasi pemesanan makanan berbasis web dengan 3 Peran Pengguna (Customer, Merchant, Driver) terintegrasi dengan Laravel Breeze.

## 🚀 Fitur Utama

1. **Customer**:
   - Memilih dan menjelajahi restoran terdekat.
   - Melihat menu makanan & minuman.
   - Fitur keranjang belanja interaktif (melakukan pemesanan dari satu restoran sekaligus).
   - Checkout pesanan dan input alamat pengantaran.
   - Memantau status pesanan secara *real-time* dengan visual stepper / timeline pengiriman.
2. **Merchant**:
   - Registrasi profil restoran secara instan.
   - Manajemen menu makanan (Tambah, Edit, Hapus, status ketersediaan menu).
   - Panel dashboard pesanan masuk (Menerima pesanan, Mulai memasak, Memberi notifikasi makanan siap diambil).
3. **Driver**:
   - Dashboard daftar pesanan siap antar.
   - Mengambil tugas pengantaran makanan.
   - Memperbarui status pengiriman hingga sampai ke tangan pelanggan.

---

## 🛠️ Persyaratan Sistem

- PHP >= 8.2
- Composer
- Laragon / XAMPP (MySQL Database)
- Node.js & NPM

---

## 💻 Cara Install & Menjalankan Project

1. **Clone & Masuk ke Direktori Project**:
   ```bash
   cd c:\laragon\www\webUAS2
   ```

2. **Install Dependensi PHP & Frontend**:
   ```bash
   composer install
   npm install
   ```

3. **Pengaturan Database (`.env`)**:
   Sesuaikan konfigurasi database Anda di file `.env`. Contoh:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=rrr1313
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan Migrasi & Seeder Database**:
   Ini akan mengosongkan tabel (opsional), membuat struktur tabel baru GoFud, dan mengisi data demo restoran & menu:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Hubungkan Storage Link**:
   Untuk mendukung upload banner restoran & gambar menu:
   ```bash
   php artisan storage:link
   ```

6. **Jalankan Server Lokal**:
   Jalankan server Laravel & asset compiler Vite:
   ```bash
   # Terminal 1 (Laravel Dev Server)
   php artisan serve
   
   # Terminal 2 (Vite Compiler)
   npm run dev
   ```

---

## 🔑 Akun Demo Pengujian

Semua akun pengujian di bawah ini memiliki password default: `password`.

| Peran (Role) | Email Pengujian | Deskripsi Kegunaan |
| :--- | :--- | :--- |
| **Customer** | `customer@example.com` | Memesan makanan, melacak pengantaran |
| **Merchant 1** | `merchant@example.com` | Mengelola "Nasi Padang Minang Saiyo" |
| **Merchant 2** | `icecream@example.com` | Mengelola "Kedai Eskrim & Gelato Sweet Joy" |
| **Driver** | `driver@example.com` | Mengambil pekerjaan & mengantar pesanan |
