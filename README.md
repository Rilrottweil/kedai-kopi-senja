# Kedai Kopi Senja ☕ — Sistem Informasi Kafe & Point of Sale (POS)

> **Uji Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak Tahun Ajaran 2026/2027**  
> **Institusi:** SMK Negeri 1 Katapang × PT Niaga Expert Teknologi  
> **Paket Soal:** Soal 3 Varian C (Sistem Kafe & Inventaris)  
> **Teknologi:** PHP 8.4, Laravel 13, MySQL 8.0, Tailwind CSS, REST API (Token Bearer)

---

## 📋 Tabel UAT: 14 Butir Wajib Penerimaan

Aplikasi ini telah melalui pengujian mandiri dan memenuhi seluruh **14 Butir Wajib Penerimaan** sesuai juknis penguji:

| No | Butir Wajib Penerimaan | Status | Bukti Implementasi & Lokasi Kode |
|:--:|:-----------------------|:------:|:----------------------------------|
| **1** | **Dua Peran Pengguna (Kasir & Manajer)** | ✅ LULUS | Model `User.php` (`isKasir()`, `isManajer()`, `isPelanggan()`), Route Prefix `kasir/` dan `manajer/` dengan middleware auth terpisah. |
| **2** | **Validasi Nomor Meja 1–10** | ✅ LULUS | Diuji di POS Kasir dan REST API Android. Nilai di luar 1–10 otomatis ditolak oleh `OrderService.php` (`table_number < 1 || table_number > 10`). |
| **3** | **Menu dengan Komposisi Resep** | ✅ LULUS | Setiap menu terhubung ke tabel `recipe_items` dan `ingredients`. Nilai HPP dihitung dinamis dari harga bahan baku. |
| **4** | **Agregasi Multi-item & Validasi Stok** | ✅ LULUS | `OrderService.php` menjumlahkan total kebutuhan bahan gabungan sebelum memotong stok. Jika stok kurang (contoh: Susu UHT 300 ml), transaksi dibatalkan dengan pesan detail bahan yang kurang. |
| **5** | **Dukungan Satuan Campuran (g, ml, pcs)** | ✅ LULUS | Tabel `ingredients` menyimpan unit `g`, `ml`, `pcs`. Takaran resep mendukung presisi desimal 3 digit. |
| **6** | **Alarm Bahan Menipis (Batas Minimum)** | ✅ LULUS | Kartu KPI di Dashboard Manajer menandai bahan dengan stok $\le$ batas minimum (`stock <= min_stock`). |
| **7** | **Kalkulasi Finansial 5% & 10%** | ✅ LULUS | Formula wajib UKK: Subtotal + Service 5% + Pajak 10% dari `(Subtotal + Service)` = Total. |
| **8** | **Cetak Struk Kasir Format Thermal** | ✅ LULUS | Template cetak struk siap cetak thermal 58mm/80mm di `/kasir/pesanan/{id}/struk`. |
| **9** | **Isolasi Hak Akses Peran** | ✅ LULUS | Kasir tidak dapat melihat HPP, resep, atau laporan keuangan. Manajer tidak dapat membuat pesanan kasir atau mengubah status operasional. |
| **10** | **Batalkan Pesanan (Stok Rollback)** | ✅ LULUS | Pembatalan hanya diizinkan untuk pesanan status `baru`. Stok bahan otomatis dikembalikan ke gudang secara atomik (`OrderService::cancelOrder`). |
| **11** | **Fallback Layanan Supplier API** | ✅ LULUS | `ManajerController::syncSupplier()` menangani kegagalan koneksi API dengan fallback ke harga tersimpan terakhir (08 November 2026) tanpa error crash. |
| **12** | **Registrasi Pelanggan No HP $\ge$ 10 Digit** | ✅ LULUS | `POST /api/customer/register` memvalidasi nomor telepon wajib unik, numerik, dan minimal 10 digit. |
| **13** | **Reset Password Sementara & Wajib Ubah Password** | ✅ LULUS | Kasir dapat mereset password sementara pelanggan di `/kasir/pelanggan`. Status `must_change_password` memblokir pemesanan sampai pelanggan mengubah password di `/api/customer/change-password`. |
| **14** | **Pemesanan Mandiri via REST API** | ✅ LULUS | Pelanggan APK dapat melihat menu aktif, mengecek ketersediaan stok, dan membuat pesanan meja 1–10 via `POST /api/customer/orders`. |

---

## 🔑 Akun Demo Pengujian

Tersedia akun bawaan dari seeder untuk mempermudah penilaian penguji:

| Peran | Nama | Username / No HP | Email | Password | URL Akses |
|:---|:---|:---|:---|:---|:---|
| **Kasir** | `kasir01` | `kasir01` | `kasir@senja.test` | `password123` | `http://127.0.0.1:8000/login` |
| **Manajer** | `Rani Manajer` | `rani.manajer` | `manajer@senja.test` | `password123` | `http://127.0.0.1:8000/login` |
| **Pelanggan APK** | `Pelanggan Demo` | `081234567890` | `081234567890@pelanggan.senja.test` | `password123` | `POST /api/customer/login` |

*(Halaman Login dilengkapi tombol **Quick-Fill** untuk mengisi otomatis akun Kasir dan Manajer hanya dalam 1 klik).*

---

## 🚀 Panduan Menjalankan Aplikasi

1. **Jalankan Laragon:**
   - Buka Laragon, klik tombol **"Start All"** (pastikan Apache/Nginx dan MySQL berjalan pada port 3306).
2. **Migrasi Database & Seeding:**
   ```bash
   php artisan migrate
   php artisan db:seed --class=DemoSeeder
   ```
3. **Jalankan Server Lokal Laravel:**
   ```bash
   php artisan serve
   ```
4. **Buka di Browser:**
   - Akses: `http://127.0.0.1:8000`

---

## 📡 Dokumentasi REST API Pelanggan (Android APK)

Base URL: `http://127.0.0.1:8000/api/customer`

### 1. Registrasi Akun Pelanggan (Butir 12)
- **Endpoint:** `POST /api/customer/register`
- **Request Body:**
  ```json
  {
    "name": "Budi Santoso",
    "phone_number": "081298765432",
    "password": "password123"
  }
  ```
- **Response (201 Created):**
  ```json
  {
    "status": "success",
    "message": "Registrasi akun pelanggan berhasil!",
    "data": {
      "user": {
        "id": 4,
        "name": "Budi Santoso",
        "phone": "081298765432",
        "role": "pelanggan",
        "must_change_password": false
      },
      "token": "senja_xxxxxxxxxxxxxx"
    }
  }
  ```

### 2. Login Pelanggan (Butir 13)
- **Endpoint:** `POST /api/customer/login`
- **Request Body:**
  ```json
  {
    "phone_number": "081234567890",
    "password": "password123"
  }
  ```

### 3. Ubah Password (Butir 13)
- **Endpoint:** `POST /api/customer/change-password`
- **Header:** `Authorization: Bearer <token>`
- **Request Body:**
  ```json
  {
    "old_password": "password123",
    "new_password": "newpassword456"
  }
  ```

### 4. Daftar Menu & Ketersediaan Stok
- **Endpoint:** `GET /api/customer/menus`

### 5. Buat Pesanan Mandiri Meja 1–10 (Butir 14)
- **Endpoint:** `POST /api/customer/orders`
- **Header:** `Authorization: Bearer <token>`
- **Request Body:**
  ```json
  {
    "table_number": 3,
    "payment_method": "qris",
    "items": [
      { "menu_id": 1, "quantity": 2 },
      { "menu_id": 5, "quantity": 1 }
    ]
  }
  ```

---

## 📁 Dokumentasi UML & ERD
- **Class Diagram UML:** [`docs/uml/class_diagram.md`](docs/uml/class_diagram.md)
- **Entity Relationship Diagram (ERD):** [`docs/erd/erd_diagram.md`](docs/erd/erd_diagram.md)
